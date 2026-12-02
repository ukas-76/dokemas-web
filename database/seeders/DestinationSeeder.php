<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Review;

class DestinationSeeder extends Seeder
{
    /**
     * Sinkronisasi data murni 100% dari Backend API Ngrok DOKEMAS (Single Source of Truth).
     * Tanpa membuat data dummy sendiri.
     */
    public function run(): void
    {
        $apiBase = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
        if (!str_ends_with($apiBase, '/api')) {
            $apiBase .= '/api';
        }

        $categories = [];
        $destinations = [];

        // 1. Ambil data kategori & destinasi langsung dari API Ngrok Backend
        try {
            $catRes = Http::withoutVerifying()
                ->withHeaders([
                    'ngrok-skip-browser-warning' => '1',
                    'Accept' => 'application/json',
                    'User-Agent' => 'DOKEMAS-Web/1.0',
                ])
                ->timeout(10)
                ->get($apiBase . '/categories');

            if ($catRes->successful() && is_array($catRes->json())) {
                $categories = $catRes->json();
            }

            $destRes = Http::withoutVerifying()
                ->withHeaders([
                    'ngrok-skip-browser-warning' => '1',
                    'Accept' => 'application/json',
                    'User-Agent' => 'DOKEMAS-Web/1.0',
                ])
                ->timeout(15)
                ->get($apiBase . '/destinations?per_page=100');

            if ($destRes->successful()) {
                $destJson = $destRes->json();
                $destList = $destJson['data'] ?? $destJson;

                foreach ($destList as $item) {
                    $id = $item['id'];
                    try {
                        $detailRes = Http::withoutVerifying()
                            ->withHeaders([
                                'ngrok-skip-browser-warning' => '1',
                                'Accept' => 'application/json',
                                'User-Agent' => 'DOKEMAS-Web/1.0',
                            ])
                            ->timeout(8)
                            ->get($apiBase . "/destinations/{$id}");

                        if ($detailRes->successful()) {
                            $destinations[] = $detailRes->json();
                        } else {
                            $destinations[] = $item;
                        }
                    } catch (\Throwable $e) {
                        $destinations[] = $item;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Server ngrok sedang offline atau tidak terjangkau
        }

        // 2. Jika server ngrok tidak terjangkau (offline), muat snapshot autentik data ngrok (bukan data dummy)
        if (empty($categories) || empty($destinations)) {
            $snapshotFile = database_path('seeders/data/ngrok_snapshot.json');
            if (file_exists($snapshotFile)) {
                $snapshot = json_decode(file_get_contents($snapshotFile), true);
                if (empty($categories) && !empty($snapshot['categories'])) {
                    $categories = $snapshot['categories'];
                }
                if (empty($destinations) && !empty($snapshot['destinations'])) {
                    $destinations = $snapshot['destinations'];
                }
            }
        }

        // 3. Simpan Kategori Murni dari Ngrok
        if (!empty($categories)) {
            Schema::disableForeignKeyConstraints();
            Category::truncate();
            Schema::enableForeignKeyConstraints();

            foreach ($categories as $cat) {
                Category::updateOrCreate(
                    ['id' => $cat['id']],
                    [
                        'name' => $cat['name'],
                        'slug' => $cat['slug'],
                        'icon' => $cat['icon'] ?? 'grid',
                        'description' => $cat['description'] ?? null,
                    ]
                );
            }
        }

        // 4. Simpan Destinasi & Ulasan Pengunjung Murni dari Ngrok
        if (!empty($destinations)) {
            $validDestIds = [];

            foreach ($destinations as $item) {
                $destId = $item['id'];
                $validDestIds[] = $destId;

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

                // Pre-cache gambar storage backend lokal agar tidak diblokir halaman peringatan ngrok
                $allImgs = array_filter(array_merge([$image], $gallery));
                foreach ($allImgs as $imgUrl) {
                    if (is_string($imgUrl) && str_contains($imgUrl, '/storage/')) {
                        $parts = explode('/storage/', $imgUrl);
                        $cleanPath = ltrim(end($parts), '/');
                        $localCachePath = public_path('images/remote_cache/' . $cleanPath);
                        if (!file_exists($localCachePath)) {
                            try {
                                $imgRes = Http::withoutVerifying()
                                    ->withHeaders(['ngrok-skip-browser-warning' => '1', 'User-Agent' => 'DOKEMAS-Web/1.0'])
                                    ->timeout(8)
                                    ->get($imgUrl);
                                if ($imgRes->successful() && !str_contains((string)$imgRes->header('Content-Type'), 'text/html')) {
                                    if (!is_dir(dirname($localCachePath))) {
                                        mkdir(dirname($localCachePath), 0755, true);
                                    }
                                    file_put_contents($localCachePath, $imgRes->body());
                                }
                            } catch (\Throwable $e) {}
                        }
                    }
                }

                $lat = $item['latitude'] ?? null;
                $lng = $item['longitude'] ?? null;
                $mapsUrl = $item['maps_url'] ?? null;
                if (!empty($mapsUrl)) {
                    if ($resolvedCoords = Destination::extractCoordinatesFromUrl($mapsUrl, true)) {
                        $lat = $resolvedCoords['lat'];
                        $lng = $resolvedCoords['lng'];
                    }
                }

                $localDest = Destination::updateOrCreate(
                    ['id' => $destId],
                    [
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
                        'rating' => (float) ($item['rating_avg'] ?? 0),
                        'reviews_count' => (int) ($item['reviews_count'] ?? 0),
                        'image' => $image,
                        'gallery' => $gallery,
                        'facilities' => $facilities,
                        'highlights' => [],
                        'type' => ($item['category_id'] ?? null) == 6 ? 'hotel' : 'ticket',
                        'is_featured' => (bool) ($item['is_popular'] ?? false),
                        'status' => $item['status'] ?? 'published',
                        'open_hours' => $item['opening_hours'] ?? '08:00 - 17:00 WIB',
                        'is_24_hours' => (bool) ($item['is_24_hours'] ?? false),
                        'phone' => $item['phone'] ?? null,
                        'cs_phone' => $item['cs_phone'] ?? null,
                        'latitude' => $lat,
                        'longitude' => $lng,
                        'maps_url' => $mapsUrl,
                        'remote_destination_id' => $destId,
                    ]
                );

                // Sinkronkan ulasan autentik pengunjung dari Ngrok
                if (!empty($item['reviews']) && is_array($item['reviews'])) {
                    foreach ($item['reviews'] as $rev) {
                        Review::updateOrCreate(
                            [
                                'destination_id' => $localDest->id,
                                'comment' => $rev['comment'] ?? '',
                            ],
                            [
                                'user_id' => $rev['user_id'] ?? null,
                                'user_name' => $rev['user']['name'] ?? ($rev['user_name'] ?? 'Wisatawan'),
                                'user_avatar' => $rev['user']['avatar_url'] ?? null,
                                'user_badge' => 'Pengunjung Terverifikasi',
                                'rating' => (int) ($rev['rating'] ?? 5),
                                'status' => $rev['status'] ?? 'public',
                                'created_at' => $rev['created_at'] ?? now(),
                                'updated_at' => $rev['updated_at'] ?? now(),
                            ]
                        );
                    }
                }

                $localDest->recalculateRating();
            }

            // Hapus data lokal apapun yang tidak ada di Backend Ngrok
            Destination::whereNotIn('id', $validDestIds)->delete();
        }
    }
}
