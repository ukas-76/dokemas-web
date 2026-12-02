<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Review;

class DestinationController extends Controller
{
    /**
     * Halaman Katalog Pencarian Destinasi Wisata (Data murni dari Database)
     */
    public function index(Request $request)
    {
        // 0. Sinkronisasi data otomatis dengan Backend Ngrok jika server online
        $this->syncDestinationsFromApi();

        // 1. Ambil Kategori dari Database beserta jumlah destinasi masing-masing
        $categories = Category::withCount('destinations')->get();

        // 2. Query Destinasi dengan relasi kategori
        $query = Destination::with('category');

        // Parameter input
        $q = trim((string) $request->query('q', ''));
        $selectedCategories = (array) $request->query('kategori', []);
        $selectedCategories = array_values(array_filter($selectedCategories));

        $minPrice = (int) $request->query('min_price', 0);
        $maxPrice = (int) $request->query('max_price', 1500000);

        $selectedRatings = (array) $request->query('rating', []);
        $selectedRatings = array_values(array_filter($selectedRatings));

        $selectedFacilities = (array) $request->query('fasilitas', []);
        $selectedFacilities = array_values(array_filter($selectedFacilities));

        $selectedArea = trim((string) $request->query('wilayah', ''));
        $sort = $request->query('sort', 'rating_desc');

        // A. Filter Pencarian Teks (q) Cerdas & Fleksibel
        if ($q !== '') {
            $rawTokens = preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY);
            $tokens = array_filter($rawTokens, fn($t) => mb_strlen($t) > 1);
            if (empty($tokens)) {
                $tokens = [$q];
            }

            $query->where(function ($sub) use ($tokens) {
                foreach ($tokens as $token) {
                    $variants = [$token];
                    // Normalisasi variasi ejaan umum Baturraden / Baturaden
                    if (stripos($token, 'baturaden') !== false) {
                        $variants[] = str_ireplace('baturaden', 'baturraden', $token);
                    } elseif (stripos($token, 'baturraden') !== false) {
                        $variants[] = str_ireplace('baturraden', 'baturaden', $token);
                    }

                    $sub->where(function ($tokenSub) use ($variants) {
                        foreach ($variants as $var) {
                            $tokenSub->orWhere('name', 'like', "%{$var}%")
                                     ->orWhere('description', 'like', "%{$var}%")
                                     ->orWhere('location', 'like', "%{$var}%")
                                     ->orWhere('subdistrict', 'like', "%{$var}%")
                                     ->orWhereHas('category', function ($catSub) use ($var) {
                                         $catSub->where('name', 'like', "%{$var}%")
                                                ->orWhere('slug', 'like', "%{$var}%");
                                     });
                        }
                    });
                }
            });
        }

        // B. Filter Kategori (Array atau Tunggal)
        if (!empty($selectedCategories)) {
            // Normalisasi kategori umum atau sinonim (contoh: 'wisata' -> 'alam')
            $mappedCats = [];
            $hasLodging = false;
            foreach ($selectedCategories as $catVal) {
                $mappedCats[] = $catVal;
                if ($catVal === 'wisata' || $catVal === 'wisata-alam') {
                    $mappedCats[] = 'alam';
                }
                if (in_array($catVal, ['hotel', 'villa', 'hotel-villa', 'penginapan', 'homestay'])) {
                    $hasLodging = true;
                }
            }
            $mappedCats = array_unique(array_filter($mappedCats));

            $query->where(function ($sub) use ($mappedCats, $hasLodging) {
                $sub->whereHas('category', function ($catSub) use ($mappedCats) {
                    $catSub->whereIn('slug', $mappedCats)
                        ->orWhereIn('id', $mappedCats)
                        ->orWhere(function ($s) use ($mappedCats) {
                            foreach ($mappedCats as $mc) {
                                $s->orWhere('name', 'like', "%{$mc}%")
                                  ->orWhere('slug', 'like', "%{$mc}%");
                            }
                        });
                });

                if ($hasLodging) {
                    $sub->orWhere('facilities', 'like', '%penginapan%')
                        ->orWhere('facilities', 'like', '%villa%')
                        ->orWhere('facilities', 'like', '%hotel%')
                        ->orWhere('name', 'like', '%hotel%')
                        ->orWhere('name', 'like', '%villa%')
                        ->orWhere('description', 'like', '%penginapan%')
                        ->orWhere('description', 'like', '%villa%');
                }
            });
        }

        // C. Filter Rentang Harga
        if ($maxPrice > 0 && $maxPrice < 1500000) {
            $query->where('price', '<=', $maxPrice);
        }
        if ($minPrice > 0) {
            $query->where('price', '>=', $minPrice);
        }

        // D. Filter Rating Pengunjung
        if (!empty($selectedRatings)) {
            $query->where(function ($sub) use ($selectedRatings) {
                foreach ($selectedRatings as $r) {
                    $val = (float) $r;
                    if ($val >= 4.9 || $val == 5) {
                        $sub->orWhere('rating', '>=', 4.9);
                    } elseif ($val >= 4.0 || $val == 4) {
                        $sub->orWhere('rating', '>=', 4.0);
                    } elseif ($val >= 3.0 || $val == 3) {
                        $sub->orWhere('rating', '>=', 3.0);
                    }
                }
            });
        }

        // E. Filter Fasilitas Pendukung (AND antar jenis fasilitas)
        if (!empty($selectedFacilities)) {
            foreach ($selectedFacilities as $fac) {
                $keywords = match ($fac) {
                    'parkir' => ['parkir', 'garasi'],
                    'mushola', 'musholla' => ['mushol', 'masjid'],
                    'toilet' => ['toilet', 'bilas'],
                    'wifi' => ['wifi', 'wi-fi', 'internet'],
                    'anak', 'ramah_anak', 'ramah-anak' => ['anak', 'keluarga', 'playground'],
                    'warung' => ['warung', 'makan', 'kuliner', 'soto', 'bakso', 'mendoan'],
                    'penginapan' => ['penginapan', 'hotel', 'villa', 'resort'],
                    'spot_foto', 'spot-foto' => ['spot foto', 'foto'],
                    'kolam' => ['kolam', 'pool', 'renang', 'air alami', 'air terjun'],
                    'gazebo' => ['gazebo', 'pondok', 'bale'],
                    default => [$fac]
                };

                $query->where(function ($facSub) use ($keywords) {
                    foreach ($keywords as $kw) {
                        $facSub->orWhere('facilities', 'like', "%{$kw}%");
                    }
                });
            }
        }

        // F. Filter Wilayah / Kawasan
        if ($selectedArea !== '') {
            $query->where(function ($sub) use ($selectedArea) {
                $sub->where('subdistrict', 'like', "%{$selectedArea}%")
                    ->orWhere('location', 'like', "%{$selectedArea}%");
            });
        }

        // G. Pengurutan Data (Sorting)
        if ($sort === 'price_asc' || $sort === 'termurah') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc' || $sort === 'termahal') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'popular' || $sort === 'populer') {
            $query->orderByDesc('reviews_count')->orderByDesc('rating');
        } elseif ($sort === 'terbaru') {
            $query->orderByDesc('id');
        } else {
            // Default: rating tertinggi
            $query->orderByDesc('rating')->orderByDesc('reviews_count');
        }

        // H. Menghitung Total & Paginasi
        $totalRegistered = Destination::count();

        $perPage = (int) $request->query('per_page', 6);
        if (!in_array($perPage, [6, 9, 12, 24])) {
            $perPage = 6;
        }

        $viewMode = $request->query('view', 'grid');
        if (!in_array($viewMode, ['grid', 'list'])) {
            $viewMode = 'grid';
        }

        $destinations = $query->paginate($perPage)->withQueryString();
        $totalFound = $destinations->total();
        $currentPage = $destinations->currentPage();
        $totalPages = $destinations->lastPage();

        return view('pages.destinasi.index', compact(
            'destinations',
            'categories',
            'totalRegistered',
            'totalFound',
            'currentPage',
            'totalPages',
            'perPage',
            'viewMode',
            'minPrice',
            'maxPrice',
            'selectedCategories',
            'selectedRatings',
            'selectedFacilities',
            'selectedArea',
            'sort',
            'q'
        ));
    }

    /**
     * Halaman Detail Destinasi Wisata (Data murni dari Database)
     */
    public function show($slug)
    {
        // 1. Ambil data destinasi dari database berdasarkan slug atau id beserta relasi ulasan
        $destination = Destination::with([
            'category',
            'reviews' => function ($q) {
                $q->where('status', 'public')->latest();
            },
            'reviews.user'
        ])
            ->where('slug', $slug)
            ->orWhere('id', is_numeric($slug) ? (int)$slug : 0)
            ->first();

        // Fallback jika tidak ditemukan sama sekali: ambil destinasi pertama di database
        if (!$destination) {
            $destination = Destination::with([
                'category',
                'reviews' => function ($q) {
                    $q->where('status', 'public')->latest();
                },
                'reviews.user'
            ])->firstOrFail();
        }

        // Coba sinkronisasi ulasan terbaru langsung dari API jika server aktif dan bukan di hosting yang memblokir cURL
        if (!$this->isCurlRestrictedHost()) {
            try {
                $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
                if (!empty($apiBaseUrl) && !str_ends_with($apiBaseUrl, '/api')) {
                    $apiBaseUrl .= '/api';
                }
                if (!empty($apiBaseUrl)) {
                    $remoteId = $destination->remote_destination_id ?: $destination->id;
                    $apiRes = \Illuminate\Support\Facades\Http::withoutVerifying()
                        ->withHeaders(['Accept' => 'application/json', 'User-Agent' => 'DOKEMAS-Web/1.0'])
                        ->connectTimeout(3)
                        ->timeout(7)
                        ->get("{$apiBaseUrl}/destinations/{$remoteId}");

                    if ($apiRes->successful() && isset($apiRes->json()['reviews']) && is_array($apiRes->json()['reviews']) && count($apiRes->json()['reviews']) > 0) {
                        foreach ($apiRes->json()['reviews'] as $rData) {
                            Review::updateOrCreate(
                                [
                                    'destination_id' => $destination->id,
                                    'comment' => $rData['comment'] ?? '',
                                ],
                                [
                                    'user_id' => $rData['user_id'] ?? null,
                                    'user_name' => $rData['user']['name'] ?? ($rData['user_name'] ?? 'Wisatawan'),
                                    'user_avatar' => $rData['user']['avatar_url'] ?? ($rData['user_avatar'] ?? null),
                                    'user_badge' => $rData['user_badge'] ?? 'Wisatawan Terverifikasi',
                                    'rating' => $rData['rating'] ?? 5,
                                    'status' => $rData['status'] ?? 'public',
                                ]
                            );
                        }
                        $destination->load(['reviews' => function ($q) {
                            $q->where('status', 'public')->latest();
                        }, 'reviews.user']);
                        $destination->recalculateRating();
                    }
                }
            } catch (\Throwable $e) {
                // Backend sedang offline / timeout, gunakan data database lokal
            }
        }

        // Sinkronisasi koordinat akurat dari maps_url jika tersedia
        if (!empty($destination->maps_url)) {
            $resolvedCoords = Destination::extractCoordinatesFromUrl($destination->maps_url, !$this->isCurlRestrictedHost());
            if ($resolvedCoords) {
                $needsCoordUpdate = empty($destination->latitude)
                    || empty($destination->longitude)
                    || abs((float) $destination->latitude - $resolvedCoords['lat']) > 0.002
                    || abs((float) $destination->longitude - $resolvedCoords['lng']) > 0.002;
                if ($needsCoordUpdate) {
                    $destination->latitude = $resolvedCoords['lat'];
                    $destination->longitude = $resolvedCoords['lng'];
                    $destination->save();
                }
            }
        }

        // 2. Ambil ulasan dari database dan hitung statistik rating dinamis
        $reviews = $destination->reviews;
        $totalReviews = $reviews->count();

        $starCounts = [
            5 => $reviews->where('rating', 5)->count(),
            4 => $reviews->where('rating', 4)->count(),
            3 => $reviews->where('rating', 3)->count(),
            2 => $reviews->where('rating', 2)->count(),
            1 => $reviews->where('rating', 1)->count(),
        ];

        $starPercentages = [];
        foreach ($starCounts as $star => $count) {
            $starPercentages[$star] = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
        }

        $averageRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0.0;

        // 3. Ambil destinasi terkait di kategori yang sama atau lokasi terdekat dari database
        $related = Destination::with('category')
            ->where('id', '!=', $destination->id)
            ->where('category_id', $destination->category_id)
            ->limit(3)
            ->get();

        // Jika di kategori yang sama kurang dari 3, lengkapi dengan destinasi populer lainnya dari database
        if ($related->count() < 3) {
            $needed = 3 - $related->count();
            $existingIds = $related->pluck('id')->push($destination->id)->all();
            $others = Destination::with('category')
                ->whereNotIn('id', $existingIds)
                ->orderByDesc('rating')
                ->limit($needed)
                ->get();

            $related = $related->concat($others);
        }

        // 4. Ambil Rekomendasi Penginapan & Hotel Terdekat (Radius <= 2.0 km dari Backend API Resmi)
        $remoteId = $destination->remote_destination_id ?: $destination->id;
        $nearbyAccommodations = [];
        $apiSucceeded = false;

        if (!$this->isCurlRestrictedHost()) {
            try {
                $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
                if (!str_ends_with($apiBaseUrl, '/api')) {
                    $apiBaseUrl .= '/api';
                }

                $nearbyRes = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'User-Agent' => 'DOKEMAS-Web/1.0',
                    ])
                    ->connectTimeout(1)
                    ->timeout(2)
                    ->get("{$apiBaseUrl}/destinations/{$remoteId}/nearby-accommodations", [
                        'radius' => 2.0,
                    ]);

                if ($nearbyRes->successful() && isset($nearbyRes->json()['data']) && is_array($nearbyRes->json()['data'])) {
                    $nearbyAccommodations = $nearbyRes->json()['data'];
                    $apiSucceeded = true;
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Gagal fetch nearby accommodations dari API: " . $e->getMessage());
            }
        }

        // Fallback lokal (Haversine formula <= 2.0 km) jika API backend offline/error
        if (!$apiSucceeded && empty($nearbyAccommodations) && $destination->latitude && $destination->longitude) {
            $lat1 = (float) $destination->latitude;
            $lon1 = (float) $destination->longitude;

            $localLodgings = Destination::where('id', '!=', $destination->id)
                ->where(function ($q) {
                    $q->where('category_id', 6)
                      ->orWhere('type', 'hotel')
                      ->orWhere('name', 'like', '%Hotel%')
                      ->orWhere('name', 'like', '%Resort%')
                      ->orWhere('name', 'like', '%Homestay%')
                      ->orWhere('name', 'like', '%Villa%');
                })
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get();

            $fallbackList = [];
            foreach ($localLodgings as $lod) {
                $dLat = deg2rad((float)$lod->latitude - $lat1);
                $dLon = deg2rad((float)$lod->longitude - $lon1);
                $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad((float)$lod->latitude)) * sin($dLon/2) * sin($dLon/2);
                $c = 2 * atan2(sqrt($a), sqrt(1-$a));
                $distKm = round(6371 * $c, 2);

                if ($distKm <= 2.0) {
                    $fallbackList[] = [
                        'id' => $lod->id,
                        'name' => $lod->name,
                        'slug' => $lod->slug,
                        'thumbnail_url' => $lod->image,
                        'price' => $lod->price,
                        'rating_avg' => $lod->rating,
                        'rating_count' => $lod->reviews_count,
                        'district' => $lod->subdistrict ?? 'Banyumas',
                        'address' => $lod->address_full ?? $lod->location,
                        'distance_km' => $distKm,
                        'distance_text' => $distKm < 1 ? round($distKm * 1000) . ' m' : $distKm . ' km',
                    ];
                }
            }
            usort($fallbackList, fn($a, $b) => $a['distance_km'] <=> $b['distance_km']);
            $nearbyAccommodations = $fallbackList;
        }

        $nearestLodgings = collect($nearbyAccommodations);

        return view('pages.destinasi.show', compact(
            'destination',
            'related',
            'reviews',
            'totalReviews',
            'starCounts',
            'starPercentages',
            'averageRating',
            'nearbyAccommodations',
            'nearestLodgings'
        ));
    }

    /**
     * Ulasan hanya diambil langsung dari Database (Fitur tulis ulasan dari web dinonaktifkan).
     */
    public function storeReview(Request $request, $slug)
    {
        return redirect()->route('destinasi.show', $slug);
    }

    /**
     * Sinkronisasi data destinasi terbaru secara otomatis dari Backend API Railway.
     * Termasuk menambah data baru, memperbarui perubahan, dan menghapus data yang telah dihapus di backend.
     */
    public function syncDestinationsFromApi(): void
    {
        // Di InfinityFree / hosting yang memblokir outbound cURL, jangan jalankan auto-sync kecuali diminta khusus (?sync=1)
        if ($this->isCurlRestrictedHost() && !request()->has('sync')) {
            return;
        }

        // Bypass cooldown jika pengguna melakukan hard refresh atau setelah 10 detik
        if (Cache::has('auto_sync_destinations_cooldown') && !request()->has('refresh')) {
            return;
        }

        try {
            $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
            if (!str_ends_with($apiBaseUrl, '/api')) {
                $apiBaseUrl .= '/api';
            }

            $res = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->withHeaders([
                    'Accept' => 'application/json',
                    'User-Agent' => 'DOKEMAS-Web/1.0',
                ])
                ->connectTimeout(1)
                ->timeout(2)
                ->get("{$apiBaseUrl}/destinations?per_page=100");

            if ($res->successful()) {
                $json = $res->json();
                $items = $json['data'] ?? $json;

                if (is_array($items) && count($items) > 0) {
                    $validRemoteIds = [];

                    foreach ($items as $item) {
                        if (empty($item['id'])) continue;
                        $destId = (int) $item['id'];
                        $validRemoteIds[] = $destId;

                        // Sinkron kategori terkait jika ada
                        if (!empty($item['category']) && is_array($item['category'])) {
                            Category::updateOrCreate(
                                ['id' => $item['category']['id']],
                                [
                                    'name' => $item['category']['name'],
                                    'slug' => $item['category']['slug'] ?? Str::slug($item['category']['name']),
                                    'icon' => $item['category']['icon'] ?? 'geo-alt',
                                ]
                            );
                        }

                        // Ekstrak fasilitas
                        $facilities = [];
                        if (!empty($item['facilities']) && is_array($item['facilities'])) {
                            foreach ($item['facilities'] as $fac) {
                                if (is_array($fac) && !empty($fac['name'])) {
                                    $facilities[] = $fac['name'];
                                } elseif (is_string($fac)) {
                                    $facilities[] = $fac;
                                }
                            }
                        }

                        // Ekstrak galeri gambar
                        $gallery = [];
                        if (!empty($item['images']) && is_array($item['images'])) {
                            foreach ($item['images'] as $img) {
                                $url = $img['image_url'] ?? ($img['url'] ?? ($img['image_path'] ?? null));
                                if ($url) {
                                    $gallery[] = $url;
                                }
                            }
                        }

                        $image = $item['thumbnail_url'] ?? ($item['cover_image'] ?? ($item['image'] ?? ($gallery[0] ?? null)));

                        $dest = Destination::where('remote_destination_id', $destId)
                            ->orWhere('id', $destId)
                            ->first();

                        if (!$dest) {
                            $dest = new Destination();
                            $dest->id = $destId;
                        }

                        $revCount = (int) ($item['reviews_count'] ?? 0);
                        $ratingVal = $revCount > 0 ? (float) ($item['rating_avg'] ?? 0) : 0.0;

                        $dest->fill([
                            'category_id' => $item['category_id'] ?? null,
                            'name' => $item['name'] ?? 'Destinasi Banyumas',
                            'slug' => $item['slug'] ?? ('destinasi-' . $destId),
                            'badge_label' => $item['category']['name'] ?? 'Wisata Banyumas',
                            'description' => $item['description'] ?? '',
                            'location' => $item['address'] ?? ($item['district'] ?? 'Banyumas'),
                            'subdistrict' => $item['district'] ?? ($item['address'] ?? 'Banyumas'),
                            'address_full' => $item['address'] ?? null,
                            'price' => (int) ($item['price'] ?? 0),
                            'price_label' => ((int)($item['price'] ?? 0) > 0) ? '/ orang' : '',
                            'price_type_title' => 'TIKET MASUK',
                            'rating' => $ratingVal,
                            'reviews_count' => $revCount,
                            'image' => $image,
                            'gallery' => $gallery,
                            'facilities' => $facilities,
                            'type' => ($item['category_id'] ?? null) == 6 ? 'hotel' : 'ticket',
                            'is_featured' => (bool) ($item['is_popular'] ?? false),
                            'status' => $item['status'] ?? 'published',
                            'open_hours' => $item['opening_hours'] ?? '08:00 - 17:00 WIB',
                            'is_24_hours' => (bool) ($item['is_24_hours'] ?? false),
                            'phone' => $item['phone'] ?? null,
                            'cs_phone' => $item['cs_phone'] ?? null,
                            'latitude' => $item['latitude'] ?? null,
                            'longitude' => $item['longitude'] ?? null,
                            'maps_url' => $item['maps_url'] ?? null,
                            'remote_destination_id' => $destId,
                        ]);
                        $dest->save();
                    }

                    // Hapus destinasi di database lokal yang telah dihapus di backend API remote
                    if (!empty($validRemoteIds)) {
                        $deletedDests = Destination::whereNotIn('remote_destination_id', $validRemoteIds)
                            ->whereNotIn('id', $validRemoteIds)
                            ->get();

                        foreach ($deletedDests as $del) {
                            Review::where('destination_id', $del->id)->delete();
                            $del->delete();
                        }
                    }
                }
                Cache::put('auto_sync_destinations_cooldown', true, now()->addSeconds(10));
            } else {
                Cache::put('auto_sync_destinations_cooldown', true, now()->addSeconds(15));
            }
        } catch (\Throwable $e) {
            Cache::put('auto_sync_destinations_cooldown', true, now()->addSeconds(15));
        }
    }

    /**
     * Cek apakah aplikasi berjalan di hosting yang memblokir outbound cURL (seperti InfinityFree rf.gd)
     */
    private function isCurlRestrictedHost(): bool
    {
        $host = request()->getHost();
        $serverHost = $_SERVER['HTTP_HOST'] ?? '';

        return str_contains($host, 'rf.gd')
            || str_contains($host, 'infinityfree')
            || str_contains($host, 'epizy')
            || str_contains($serverHost, 'rf.gd')
            || env('IS_OFFLINE_HOSTING', false);
    }
}
