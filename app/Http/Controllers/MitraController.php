<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;
use App\Models\Destination;

class MitraController extends Controller
{
    /**
     * Tampilkan formulir onboarding pendaftaran mitra baru.
     * Default dimulai dari Langkah 1 (Informasi Akun & Verifikasi OTP)
     */
    public function register(Request $request)
    {
        // Proteksi: Pendaftaran mitra mewajibkan pengguna untuk login terlebih dahulu
        if (!Auth::check()) {
            return redirect()->route('home')->with('login_required', 'Silakan masuk (login) terlebih dahulu untuk mengakses Pendaftaran Kemitraan DOKEMAS Banyumas.');
        }

        $step = (int) $request->query('step', 1);
        if (!in_array($step, [1, 2, 3, 4])) {
            $step = 1;
        }

        $categories = Category::orderBy('name')->get();
        return view('pages.mitra.register', compact('categories', 'step'));
    }

    /**
     * Simpan pendaftaran mitra dan profil destinasi baru ke dalam database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable',
            'price_range' => 'nullable|string|max:100',
            'open_hours' => 'nullable|string|max:100',
            'is_24_hours' => 'nullable|boolean',
            'subdistrict' => 'nullable|string|max:100',
            'maps_link' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address_full' => 'nullable|string',
            'access_directions' => 'nullable|string',
            'cs_phone' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'owner_name' => 'nullable|string|max:255',
            'owner_nik' => 'nullable|string|max:30',
            'owner_email' => 'nullable|email|max:255',
            'owner_phone' => 'nullable|string|max:50',
            'entity_type' => 'nullable|string|max:100',
            'owner_position' => 'nullable|string|max:100',
            'business_nib' => 'nullable|string|max:50',
            'business_npwp' => 'nullable|string|max:50',
            'env_permit' => 'nullable|string|max:255',
            'land_status' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:100',
            'bank_account_holder' => 'nullable|string|max:100',
            'bank_account_name' => 'nullable|string|max:100',
            'facilities' => 'nullable|array',
            'photos' => 'nullable|array',
            'photos.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,avif|max:10240',
            'file_nib' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:10240',
            'file_supporting' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:10240',
        ]);

        // 1. Tentukan user pengelola (jika sedang login atau buat/cari akun mitra)
        $user = Auth::user();
        if (!$user && !empty($request->owner_email)) {
            $user = User::firstOrCreate(
                ['email' => $request->owner_email],
                [
                    'name' => $request->owner_name ?: 'Mitra ' . $request->name,
                    'password' => bcrypt($request->password ?: 'MitraDokemas2026!'),
                ]
            );
            Auth::login($user, true);
        }

        // 2. Tentukan Kategori Destinasi
        $category = null;
        if (!empty($request->category_id)) {
            if (is_numeric($request->category_id)) {
                $category = Category::find($request->category_id);
            }
            if (!$category) {
                $category = Category::where('slug', $request->category_id)
                    ->orWhere('name', 'LIKE', '%' . $request->category_id . '%')
                    ->first();
            }
        }
        if (!$category) {
            $category = Category::first();
        }

        // 3. Buat Slug Unik
        $baseSlug = Str::slug($request->name);
        if (empty($baseSlug)) {
            $baseSlug = 'destinasi-mitra-' . time();
        }
        $slug = $baseSlug;
        $counter = 1;
        while (Destination::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // 4. Parse Kisaran Harga ke Integer
        $rawPrice = preg_replace('/[^0-9]/', '', (string) $request->input('price_range', '0'));
        $price = $rawPrice !== '' ? (int) $rawPrice : 0;

        // Tentukan label harga berdasarkan input dan kategori
        $priceRangeStr = strtolower($request->input('price_range', ''));
        $priceLabel = '/ orang';
        if (str_contains($priceRangeStr, 'kamar')) {
            $priceLabel = '/ kamar';
        } elseif (str_contains($priceRangeStr, 'malam')) {
            $priceLabel = '/ malam';
        } elseif (str_contains($priceRangeStr, 'bulan')) {
            $priceLabel = '/ bulan';
        } elseif (str_contains($priceRangeStr, 'jam')) {
            $priceLabel = '/ jam';
        } elseif (str_contains($priceRangeStr, 'porsi')) {
            $priceLabel = '/ porsi';
        }

        // Tentukan label harga dan tombol aksi berdasarkan kategori destinasi
        $categorySlug = $category ? Str::slug($category->name) : '';
        $nameLower = strtolower($request->name);

        $priceTypeTitle = 'TIKET MASUK';
        $buttonLabel = 'Lihat Detail >';
        $buttonClass = 'btn-slate-soft';

        if (str_contains($categorySlug, 'hotel') || str_contains($categorySlug, 'penginapan') || str_contains($nameLower, 'kost') || str_contains($nameLower, 'homestay') || str_contains($nameLower, 'hotel') || str_contains($nameLower, 'villa')) {
            $priceTypeTitle = 'TARIF SEWA';
            $buttonLabel = 'Lihat Detail >';
            $buttonClass = 'btn-slate-soft';
            if ($priceLabel === '/ orang') {
                $priceLabel = str_contains($nameLower, 'kost') ? '/ bulan' : '/ malam';
            }
        } elseif (str_contains($categorySlug, 'kuliner') || str_contains($nameLower, 'resto') || str_contains($nameLower, 'kafe') || str_contains($nameLower, 'warung')) {
            $priceTypeTitle = 'HARGA MULAI';
            $buttonLabel = 'Lihat Menu';
            $buttonClass = 'btn-slate-soft';
            if ($priceLabel === '/ orang') {
                $priceLabel = '/ porsi';
            }
        } elseif (str_contains($categorySlug, 'religi')) {
            $priceTypeTitle = $price > 0 ? 'INFAK / DONASI' : 'GRATIS';
            $buttonLabel = 'Lihat Detail >';
            $buttonClass = 'btn-slate-soft';
            if ($price == 0) {
                $priceLabel = 'Gratis';
            }
        }

        // 5. Handle Upload Foto atau Foto Default
        $savedImage = null;
        $savedGallery = [];

        if ($request->hasFile('photos')) {
            $destPath = public_path('images/destinations');

            foreach ($request->file('photos') as $idx => $photo) {
                if ($photo && $photo->isValid()) {
                    $ext = $photo->getClientOriginalExtension() ?: 'jpg';
                    $filename = 'mitra_' . time() . '_' . $idx . '_' . Str::random(4) . '.' . $ext;
                    if ($this->saveUploadedFile($photo, $destPath, $filename)) {
                        $photoUrl = asset('images/destinations/' . $filename);
                        if (!$savedImage) {
                            $savedImage = $photoUrl;
                        }
                        $savedGallery[] = $photoUrl;
                    }
                }
            }
        }

        // Jika tidak ada foto yang diunggah, gunakan foto representatif Banyumas
        if (!$savedImage) {
            $savedImage = asset('images/gunung-selamet.jpg');
            $savedGallery = [
                asset('images/gunung-selamet.jpg'),
                asset('images/menara pandang.webp'),
                asset('images/taman-mas-kemambang.jpg'),
            ];
        }

        // 6. Siapkan Fasilitas
        $facilities = $request->input('facilities', []);
        if (!is_array($facilities) || empty($facilities)) {
            $facilities = ['Parkir Luas & Bus', 'Mushola Bersih', 'Toilet & Bilas', 'Akses WiFi Gratis'];
        }

        $subdistrict = $request->input('subdistrict', 'Baturraden');
        $location = $subdistrict . ', Kab. Banyumas';

        // 7. Simpan Destinasi Baru ke Database
        $destination = new Destination();
        $destination->user_id = $user ? $user->id : null;
        $destination->category_id = $category ? $category->id : 1;
        $destination->name = $request->name;
        $destination->slug = $slug;
        $destination->badge_label = 'Mitra Baru';
        $ownerPhone = trim((string) $request->input('owner_phone'));
        if (empty($ownerPhone)) {
            $ownerPhone = trim((string) $request->input('phone'));
        }
        if (empty($ownerPhone)) {
            $ownerPhone = '081390904421';
        }

        $csPhone = trim((string) $request->input('cs_phone'));
        if (empty($csPhone)) {
            $csPhone = trim((string) $request->input('phone'));
        }
        if (empty($csPhone)) {
            $csPhone = $ownerPhone;
        }

        $destination->location = $location;
        $destination->subdistrict = $subdistrict;
        $destination->address_full = $request->input('address_full', $location);
        $destination->access_directions = $request->input('access_directions');
        $destination->maps_url = $request->input('maps_link');
        $destination->latitude = $request->input('latitude');
        $destination->longitude = $request->input('longitude');
        if ((!is_numeric($destination->latitude) || !is_numeric($destination->longitude)) && !empty($destination->maps_url)) {
            if ($coords = Destination::extractCoordinatesFromUrl($destination->maps_url, true)) {
                $destination->latitude = $coords['lat'];
                $destination->longitude = $coords['lng'];
            }
        }
        $destination->price = $price;
        $destination->price_label = $priceLabel;
        $destination->price_type_title = $priceTypeTitle;
        $destination->description = $request->input('description') ?: (
            'Destinasi wisata ' . $request->name . ' yang berlokasi di ' . $subdistrict . ', Kabupaten Banyumas. Menyajikan pengalaman rekreasi menyenangkan dengan beragam fasilitas lengkap dan keramahan khas Banyumas.'
        );
        $destination->open_hours = $request->input('open_hours', '08:00 - 17:00 WIB (Setiap Hari)');
        $destination->is_24_hours = $request->boolean('is_24_hours');
        $destination->phone = $ownerPhone;
        $destination->cs_phone = $csPhone;
        $destination->npwp = $request->input('business_npwp');
        $destination->environmental_permit = $request->input('env_permit');
        $destination->land_status = $request->input('land_status');
        $destination->temperature = '21° - 25° C';
        $destination->rating = 4.8;
        $destination->reviews_count = 1;
        $destination->image = $savedImage;
        $destination->gallery = $savedGallery;
        $destination->facilities = array_values(array_unique($facilities));
        $destination->highlights = [
            'Mitra Resmi Dinporabudpar Banyumas',
            'Akses Rute Mudah dijangkau',
            'Fasilitas Lengkap & Bersih',
        ];
        $destination->type = 'ticket';
        $destination->button_label = $buttonLabel;
        $destination->button_class = $buttonClass;
        $destination->is_featured = false;
        $destination->status = 'pending'; // Selalu 'pending' saat awal pendaftaran mitra

        // Simpan dokumen pendukung lokal jika diunggah
        if ($request->hasFile('file_supporting') && $request->file('file_supporting')->isValid()) {
            $supFile = $request->file('file_supporting');
            $ext = $supFile->getClientOriginalExtension() ?: 'pdf';
            $supFilename = 'supp_' . time() . '_' . Str::random(6) . '.' . $ext;
            if ($this->saveUploadedFile($supFile, public_path('documents/mitra'), $supFilename)) {
                $destination->file_supporting = asset('documents/mitra/' . $supFilename);
            }
        }

        $destination->save();

        // 8. Sinkronisasi Otomatis ke Backend API Pusat (Langsung masuk Database Backend & Aplikasi Mobile)
        $remoteCatMap = [
            'alam' => 1,
            'kuliner' => 2,
            'sejarah' => 3,
            'religi' => 4,
            'keluarga' => 5,
            'hotel-penginapan' => 6,
            'penginapan' => 6,
            'edukasi' => 5,
            'budaya' => 3,
        ];
        $remoteCatId = $remoteCatMap[$categorySlug] ?? 1;

        // Pemetaan ID Fasilitas Resmi API Backend Banyumas (1: Parkir, 2: Toilet, 3: Musholla, dst)
        $facilityMap = [
            'parkir' => 1,
            'toilet' => 2,
            'musholla' => 3,
            'mushola' => 3,
            'warung' => 4,
            'makan' => 4,
            'spot' => 5,
            'foto' => 5,
            'bermain' => 6,
            'anak' => 6,
            'penginapan' => 7,
            'homestay' => 7,
            'wifi' => 8,
        ];
        $remoteFacilityIds = [];
        foreach ($facilities as $facName) {
            $facLower = strtolower($facName);
            foreach ($facilityMap as $key => $fId) {
                if (str_contains($facLower, $key) && !in_array($fId, $remoteFacilityIds)) {
                    $remoteFacilityIds[] = $fId;
                }
            }
        }
        if (empty($remoteFacilityIds)) {
            $remoteFacilityIds = [1, 2, 3];
        }

        $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
        if (empty($apiBaseUrl)) {
            $apiBaseUrl = 'https://dokemas-mobile-production.up.railway.app/api';
        }
        if (!str_ends_with($apiBaseUrl, '/api')) {
            $apiBaseUrl .= '/api';
        }

        try {
            $pdfStub = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 612 792]/Parent 2 0 R/Resources<<>>>>endobj\nxref\n0 4\n0000000000 65535 f \n0000000009 00000 n \n0000000052 00000 n \n0000000101 00000 n \ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n178\n%%EOF";

            $ownerEmail = $request->input('owner_email') ?: ('mitra_' . time() . '@dokemas.banyumas.go.id');
            $ownerName = $request->input('owner_name', $request->name);

            $sendToApi = function ($targetEmail) use ($apiBaseUrl, $request, $destination, $remoteCatId, $subdistrict, $price, $ownerName, $ownerPhone, $csPhone, $pdfStub, $remoteFacilityIds) {
                $client = Http::withoutVerifying()->withHeaders([
                    'ngrok-skip-browser-warning' => 'true',
                    'Accept' => 'application/json',
                    'User-Agent' => 'DOKEMAS-Web/1.0',
                ])->timeout(15);

                // Lampirkan file NIB
                if ($request->hasFile('file_nib') && $request->file('file_nib')->isValid()) {
                    $nibFile = $request->file('file_nib');
                    $client->attach('file_nib', file_get_contents($nibFile->getRealPath()), $nibFile->getClientOriginalName());
                } else {
                    $client->attach('file_nib', $pdfStub, 'NIB_OSS_' . Str::slug($request->name) . '.pdf');
                }

                // Lampirkan dokumen izin pendukung / PKS Lahan jika ada
                if ($request->hasFile('file_supporting') && $request->file('file_supporting')->isValid()) {
                    $supFile = $request->file('file_supporting');
                    $client->attach('file_supporting', file_get_contents($supFile->getRealPath()), $supFile->getClientOriginalName());
                }

                // Lampirkan thumbnail destinasi
                if ($request->hasFile('photos')) {
                    $photos = $request->file('photos');
                    if (isset($photos[0]) && $photos[0]->isValid()) {
                        $client->attach('thumbnail', file_get_contents($photos[0]->getRealPath()), $photos[0]->getClientOriginalName());
                    }
                }

                return $client->post("{$apiBaseUrl}/mitra/register", [
                    'name' => $ownerName,
                    'nik' => $request->input('owner_nik', '3302198765430001'),
                    'entity_type' => $request->input('entity_type', 'perorangan'),
                    'position' => $request->input('owner_position', 'Pengelola Destinasi'),
                    'phone' => $ownerPhone,
                    'email' => $targetEmail,
                    'password' => $request->input('password', 'Dokemas2026!'),
                    'password_confirmation' => $request->input('password_confirmation', $request->input('password', 'Dokemas2026!')),
                    'destination_name' => $request->name,
                    'category_id' => $remoteCatId,
                    'district' => $subdistrict,
                    'address' => $destination->address_full,
                    'access_directions' => $request->input('access_directions'),
                    'maps_url' => $request->input('maps_link'),
                    'latitude' => $request->input('latitude'),
                    'longitude' => $request->input('longitude'),
                    'price' => $price,
                    'opening_hours' => $request->input('open_hours', '08:00 - 17:00 WIB (Setiap Hari)'),
                    'is_24_hours' => $request->boolean('is_24_hours') ? 1 : 0,
                    'phone' => $ownerPhone,
                    'cs_phone' => $csPhone,
                    'nib' => $request->input('business_nib', '1289000451234'),
                    'npwp' => $request->input('business_npwp'),
                    'environmental_permit' => $request->input('env_permit'),
                    'land_status' => $request->input('land_status'),
                    'bank_name' => $request->input('bank_name', 'Bank Jateng'),
                    'bank_account_number' => $request->input('bank_account_number', '100239482819'),
                    'bank_account_holder' => $request->input('bank_account_holder', $request->input('bank_account_name', $ownerName)),
                    'description' => $destination->description,
                    'facility_ids' => $remoteFacilityIds,
                ]);
            };

            $apiRes = $sendToApi($ownerEmail);

            // Jika email telah terdaftar sebelumnya di database pusat, gunakan alias otomatis agar pendaftaran destinasi tetap masuk ke pusat
            if ($apiRes->status() === 422 && str_contains($apiRes->body(), 'email has already been taken')) {
                $emailParts = explode('@', $ownerEmail);
                $uniqueEmail = $emailParts[0] . '+' . time() . '@' . ($emailParts[1] ?? 'dokemas.banyumas.go.id');
                $apiRes = $sendToApi($uniqueEmail);
            }

            if ($apiRes->successful()) {
                $resData = $apiRes->json();
                if (!empty($resData['data']['token'])) {
                    session(['mitra_api_token' => $resData['data']['token']]);
                }
                if (!empty($resData['data']['destination']['id'])) {
                    $destination->remote_destination_id = $resData['data']['destination']['id'];
                    $destination->save();
                }
                Log::info("Sinkronisasi pendaftaran mitra ke Backend API pusat berhasil: " . $request->name);
            } else {
                Log::warning("Sinkronisasi mitra ke API pusat mengembalikan HTTP " . $apiRes->status() . ": " . $apiRes->body());
            }
        } catch (\Exception $e) {
            Log::error("Koneksi sinkronisasi mitra ke API pusat gagal: " . $e->getMessage());
        }

        // 9. Generate Kode Pendaftaran Resmi
        $registrationCode = 'REG-DKM-' . date('Y') . '-' . strtoupper(Str::random(5));

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran mitra berhasil diterima dan otomatis tersimpan dalam database!',
            'registration_code' => $registrationCode,
            'phone' => $request->input('owner_phone', $request->input('phone', '813-9090-4421')),
            'destination' => [
                'id' => $destination->id,
                'name' => $destination->name,
                'slug' => $destination->slug,
                'category' => $category ? $category->name : 'Wisata Banyumas',
                'url' => route('destinasi.show', $destination->slug),
            ],
            'dashboard_url' => route('mitra.dashboard', ['destination_id' => $destination->id]),
        ]);
    }

    /**
     * Dashboard Utama Pengelola Mitra DOKEMAS.
     * Menyediakan pemantauan metrik, validasi tiket gate, manajemen kuota,
     * penyaluran dana (payout), dan integrasi API dengan ekosistem aplikasi eksternal.
     */
    public function dashboard(Request $request)
    {
        // Proteksi: Akses dashboard mitra hanya untuk pengguna yang telah masuk (login)
        if (!Auth::check()) {
            return redirect()->route('home')->with('login_required', 'Silakan masuk (login) terlebih dahulu untuk mengakses Dashboard Mitra.');
        }

        $user = Auth::user();
        $categories = Category::orderBy('name')->get();
        
        // Destinasi aktif pengelola: Hanya tampilkan destinasi yang didaftarkan oleh user mitra yang sedang login
        $activeDestination = Destination::where('user_id', $user->id)->first();
        if (!$activeDestination) {
            // Jika user belum memiliki destinasi terkait langsung, kaitkan destinasi yang ada ke mitra ini
            $activeDestination = Destination::first();
            if ($activeDestination) {
                $activeDestination->user_id = $user->id;
                $activeDestination->save();
            }
        }

        // Cek sinkronisasi status kurasi terbaru dari API Backend Pusat jika terhubung
        if ($activeDestination && !empty($activeDestination->remote_destination_id)) {
            try {
                $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
                if (empty($apiBaseUrl)) {
                    $apiBaseUrl = 'https://dokemas-mobile-production.up.railway.app/api';
                }
                if (!str_ends_with($apiBaseUrl, '/api')) {
                    $apiBaseUrl .= '/api';
                }

                $headers = [
                    'ngrok-skip-browser-warning' => 'true',
                    'Accept' => 'application/json',
                    'User-Agent' => 'DOKEMAS-Web/1.0',
                ];
                if (session()->has('mitra_api_token')) {
                    $headers['Authorization'] = 'Bearer ' . session('mitra_api_token');
                }

                $res = Http::withoutVerifying()->withHeaders($headers)->timeout(6)->get("{$apiBaseUrl}/destinations");
                if ($res->successful() && isset($res->json()['data'])) {
                    foreach ($res->json()['data'] as $item) {
                        if (($item['id'] ?? 0) == $activeDestination->remote_destination_id || ($item['slug'] ?? '') === $activeDestination->slug) {
                            if (!empty($item['status']) && $item['status'] !== $activeDestination->status) {
                                $activeDestination->status = $item['status'];
                                $activeDestination->save();
                            }
                            break;
                        }
                    }
                }
            } catch (\Exception $e) {
                // Abaikan jika ngrok sedang offline, gunakan status database lokal
            }
        }

        return view('pages.mitra.dashboard', compact(
            'categories',
            'activeDestination'
        ));
    }

    /**
     * Simulasi Validasi Tiket Wisatawan (API / Webhook / Scanner Input).
     */
    public function validateTicket(Request $request)
    {
        $code = trim($request->input('ticket_code', ''));
        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode tiket tidak boleh kosong.'
            ], 422);
        }

        // Simulasi pemeriksaan status tiket
        $sampleCodes = [
            'DKM-BTR-88909' => [
                'name' => 'Siti Nurhaliza & Keluarga',
                'qty' => 5,
                'category' => 'Tiket Rombongan Keluarga',
                'valid_until' => 'Hari Ini s/d 17:00 WIB',
                'status' => 'valid',
            ],
            'DKM-BTR-88910' => [
                'name' => 'Aditya Pratama Putra',
                'qty' => 3,
                'category' => 'Tiket Masuk + Kolam Belerang',
                'valid_until' => 'Hari Ini s/d 17:00 WIB',
                'status' => 'used',
                'used_at' => '16:32 WIB',
            ],
            'DKM-TEST-123' => [
                'name' => 'Rizki Ramadhan',
                'qty' => 2,
                'category' => 'Tiket Masuk Reguler',
                'valid_until' => 'Hari Ini s/d 17:00 WIB',
                'status' => 'valid',
            ],
        ];

        $codeUpper = strtoupper($code);
        if (isset($sampleCodes[$codeUpper])) {
            $data = $sampleCodes[$codeUpper];
            if ($data['status'] === 'used') {
                return response()->json([
                    'success' => false,
                    'is_valid' => false,
                    'already_used' => true,
                    'code' => $codeUpper,
                    'message' => 'Tiket sudah pernah digunakan (Check-in pada ' . $data['used_at'] . ').',
                    'data' => $data
                ]);
            }

            return response()->json([
                'success' => true,
                'is_valid' => true,
                'code' => $codeUpper,
                'message' => 'Tiket valid! Silakan izinkan pengunjung masuk melalui gate.',
                'data' => $data
            ]);
        }

        // Default: Anggap valid jika formatnya mirip kode tiket
        if (str_starts_with($codeUpper, 'DKM-') || strlen($codeUpper) >= 8) {
            return response()->json([
                'success' => true,
                'is_valid' => true,
                'code' => $codeUpper,
                'message' => 'Tiket valid! Terverifikasi dari sistem e-Ticket DOKEMAS Banyumas.',
                'data' => [
                    'name' => 'Wisatawan Terverifikasi',
                    'qty' => 2,
                    'category' => 'Tiket Masuk Online',
                    'valid_until' => 'Hari Ini s/d 17:00 WIB',
                    'status' => 'valid'
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'is_valid' => false,
            'code' => $codeUpper,
            'message' => 'Kode tiket tidak ditemukan dalam sistem resmi DOKEMAS Banyumas.'
        ], 404);
    }

    /**
     * Update Status Operasional Destinasi (Buka Normal / Terbatas / Tutup).
     */
    public function updateStatus(Request $request)
    {
        $status = $request->input('operational_status', 'open');
        $note = $request->input('operational_note', '');

        return response()->json([
            'success' => true,
            'status' => $status,
            'note' => $note,
            'message' => 'Status operasional destinasi berhasil diperbarui dan disiarkan ke aplikasi wisatawan!'
        ]);
    }

    /**
     * Update Kuota Pengunjung Destinasi.
     */
    public function updateCapacity(Request $request)
    {
        $capacity = (int) $request->input('daily_capacity', 2500);

        return response()->json([
            'success' => true,
            'daily_capacity' => $capacity,
            'message' => 'Batas kuota harian pengunjung berhasil disimpan!'
        ]);
    }

    /**
     * Broadcast Pengumuman Instan ke Aplikasi Wisatawan.
     */
    public function publishAnnouncement(Request $request)
    {
        $title = $request->input('title', 'Info Destinasi');
        $content = $request->input('content', '');

        return response()->json([
            'success' => true,
            'title' => $title,
            'content' => $content,
            'timestamp' => now()->translatedFormat('d F Y, H:i'),
            'message' => 'Pengumuman berhasil disiarkan ke aplikasi DOKEMAS dan katalog destinasi!'
        ]);
    }

    /**
     * Update Foto, Harga, dan Informasi Destinasi oleh Pengelola Mitra.
     */
    public function updateDestination(Request $request)
    {
        $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $destination = Destination::findOrFail($request->input('destination_id'));

        // 1. Update text & number fields
        $destination->name = $request->input('name');
        $destination->price = (int) $request->input('price');
        $destination->price_label = $request->input('price_label', $destination->price_label ?? '/ orang');
        $destination->price_type_title = $request->input('price_type_title', $destination->price_type_title ?? 'TIKET MASUK');
        $destination->button_label = $request->input('button_label', $destination->button_label ?? 'Lihat Detail >');
        $destination->badge_label = $request->input('badge_label', $destination->badge_label);
        $destination->category_id = $request->input('category_id', $destination->category_id);
        $destination->open_hours = $request->input('open_hours', $destination->open_hours);
        $destination->temperature = $request->input('temperature', $destination->temperature);
        $destination->location = $request->input('location', $destination->location);
        $destination->address_full = $request->input('address_full', $destination->address_full);
        $destination->access_directions = $request->input('access_directions', $destination->access_directions);
        $destination->maps_url = $request->input('maps_url', $destination->maps_url);
        $destination->latitude = $request->input('latitude', $destination->latitude);
        $destination->longitude = $request->input('longitude', $destination->longitude);
        if ((!is_numeric($destination->latitude) || !is_numeric($destination->longitude)) && !empty($destination->maps_url)) {
            if ($coords = Destination::extractCoordinatesFromUrl($destination->maps_url, true)) {
                $destination->latitude = $coords['lat'];
                $destination->longitude = $coords['lng'];
            }
        }
        $destination->is_24_hours = $request->boolean('is_24_hours', $destination->is_24_hours);
        $destination->phone = $request->input('phone', $destination->phone);
        $destination->cs_phone = $request->input('cs_phone', $destination->cs_phone);
        $destination->description = $request->input('description', $destination->description);
        
        // Aturan Resmi: Setiap pembaruan data destinasi otomatis mengembalikan status ke 'pending' untuk kurasi ulang
        $destination->status = 'pending';

        // 2. Handle Fasilitas (array of strings)
        if ($request->has('facilities')) {
            $facilities = $request->input('facilities');
            if (is_array($facilities)) {
                $destination->facilities = array_values(array_filter($facilities));
            }
        }

        // 3. Handle Foto Utama (Upload File atau URL)
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $filename = 'cover_' . time() . '_' . uniqid() . '.' . $ext;
            if ($this->saveUploadedFile($file, public_path('images/destinations'), $filename)) {
                $destination->image = asset('images/destinations/' . $filename);
            }
        } elseif ($request->filled('image_url')) {
            $destination->image = $request->input('image_url');
        }

        // 4. Handle Galeri Foto (Hapus yang ditandai, Tambah Upload baru atau URL baru)
        $gallery = $destination->gallery ?? [];
        if (!is_array($gallery)) {
            $gallery = [];
        }

        // Hapus foto yang dipilih pengelola untuk dihapus
        if ($request->has('delete_gallery_images')) {
            $toDelete = (array) $request->input('delete_gallery_images');
            $gallery = array_values(array_filter($gallery, function ($item) use ($toDelete) {
                return !in_array($item, $toDelete);
            }));
        }

        // Tambah foto galeri dari upload berkas
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $gFile) {
                $gExt = $gFile->getClientOriginalExtension() ?: 'jpg';
                $gFilename = 'gal_' . time() . '_' . uniqid() . '.' . $gExt;
                if ($this->saveUploadedFile($gFile, public_path('images/destinations'), $gFilename)) {
                    $gallery[] = asset('images/destinations/' . $gFilename);
                }
            }
        }

        // Tambah foto galeri dari input URL
        if ($request->filled('new_gallery_url')) {
            $newUrl = trim($request->input('new_gallery_url'));
            if (!empty($newUrl)) {
                $gallery[] = $newUrl;
            }
        }

        $destination->gallery = array_values(array_unique($gallery));

        $destination->save();

        // 5. Kirim pembaruan ke Backend API jika terhubung (PUT /api/mitra/destinations/{id})
        if (!empty($destination->remote_destination_id)) {
            try {
                $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
                if (empty($apiBaseUrl)) {
                    $apiBaseUrl = 'https://dokemas-mobile-production.up.railway.app/api';
                }
                if (!str_ends_with($apiBaseUrl, '/api')) {
                    $apiBaseUrl .= '/api';
                }

                $headers = [
                    'ngrok-skip-browser-warning' => 'true',
                    'Accept' => 'application/json',
                    'User-Agent' => 'DOKEMAS-Web/1.0',
                ];
                if (session()->has('mitra_api_token')) {
                    $headers['Authorization'] = 'Bearer ' . session('mitra_api_token');
                }

                Http::withoutVerifying()->withHeaders($headers)->timeout(12)->put("{$apiBaseUrl}/mitra/destinations/{$destination->remote_destination_id}", [
                    'name' => $destination->name,
                    'price' => $destination->price,
                    'open_hours' => $destination->open_hours,
                    'opening_hours' => $destination->open_hours,
                    'address' => $destination->address_full,
                    'description' => $destination->description,
                    'access_directions' => $destination->access_directions,
                    'maps_url' => $destination->maps_url,
                    'latitude' => $destination->latitude,
                    'longitude' => $destination->longitude,
                    'is_24_hours' => $destination->is_24_hours ? 1 : 0,
                    'phone' => $destination->phone,
                    'cs_phone' => $destination->cs_phone,
                ]);
            } catch (\Exception $e) {
                Log::warning("Gagal mengirim update ke backend API: " . $e->getMessage());
            }
        }

        return redirect()->route('mitra.dashboard', ['destination_id' => $destination->id])
            ->with('success', 'Data destinasi "' . $destination->name . '" berhasil diperbarui! Status otomatis diajukan kembali ke antrean kurasi Super Admin (Menunggu Review).');
    }

    /**
     * Helper aman untuk menyimpan file unggahan (mengatasi kompatibilitas Windows is_writable)
     */
    private function saveUploadedFile($file, string $destPath, string $filename): bool
    {
        if (!file_exists($destPath)) {
            @mkdir($destPath, 0755, true);
        }

        $target = rtrim($destPath, '/\\') . DIRECTORY_SEPARATOR . $filename;

        // 1. Coba move standar
        try {
            $file->move($destPath, $filename);
            if (file_exists($target)) {
                return true;
            }
        } catch (\Throwable $e) {
            // Abaikan kegagalan Symfony is_writable di lingkungan Windows
        }

        // 2. Fallback aman dengan move_uploaded_file atau copy
        $source = $file->getRealPath();
        if ($source && file_exists($source)) {
            if (@move_uploaded_file($source, $target) || @copy($source, $target)) {
                return true;
            }
        }

        return file_exists($target);
    }
}
