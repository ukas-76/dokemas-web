@extends('layouts.app')

@section('content')
<div class="py-4" style="background-color: #f8fafc; min-height: 90vh;">
    <div class="container">

        <!-- BREADCRUMB -->
        <div class="mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-secondary text-decoration-none"><i class="bi bi-house-door"></i> Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('destinasi.index') }}" class="text-secondary text-decoration-none">Destinasi Wisata</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('destinasi.index', ['kategori' => $destination->category->slug ?? 'wisata-alam-curug']) }}" class="text-secondary text-decoration-none">{{ $destination->category->name ?? 'Wisata Alam & Air Terjun' }}</a></li>
                    <li class="breadcrumb-item active text-navy fw-bold" aria-current="page">{{ $destination->name }}</li>
                </ol>
            </nav>
        </div>

        <!-- TOP HEADER: BADGES, TITLE, LOCATION & METRICS -->
        <div class="mb-4">
            <!-- Badges Row -->
            <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                <span class="badge rounded-pill px-3 py-2 text-white fw-semibold small d-inline-flex align-items-center gap-1" style="background-color: #0d233a; font-size: 0.75rem;">
                    <i class="bi bi-compass text-info"></i> {{ $destination->category->name ?? 'Wisata Alam' }}
                </span>
            </div>

            <!-- Title -->
            <h1 class="display-6 fw-bold text-navy mb-2" style="font-weight: 800; letter-spacing: -0.5px;">
                {{ $destination->name }}
            </h1>

            <!-- Location Line -->
            <div class="d-flex align-items-center gap-1 text-muted small mb-2">
                <i class="bi bi-geo-alt-fill text-success"></i>
                <span>{{ $destination->address_full ?? $destination->location }}</span>
            </div>

            <!-- Metrics Line -->
            <div class="d-flex align-items-center gap-3 text-muted small flex-wrap">
                @if(($totalReviews ?? 0) > 0 && ($averageRating ?? 0) > 0)
                    <div class="d-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-warning"></i>
                        <span class="fw-bold text-navy">{{ number_format($averageRating, 1) }}</span>
                        <span>({{ $totalReviews }} Ulasan Terverifikasi)</span>
                    </div>
                @else
                    <div class="d-flex align-items-center gap-1 text-muted">
                        <i class="bi bi-star text-secondary opacity-50"></i>
                        <span class="text-secondary fw-semibold">Belum Ada Penilaian</span>
                    </div>
                @endif
                <span>•</span>
                <div class="d-flex align-items-center gap-1">
                    <span class="d-inline-block rounded-circle bg-success me-1" style="width: 8px; height: 8px;"></span>
                    <span class="text-success fw-semibold">
                        @if($destination->is_24_hours)
                            Buka 24 Jam Nonstop
                        @else
                            Buka Hari Ini: {{ $destination->open_hours ?? '07.30 - 17.00 WIB' }}
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- PHOTO GALLERY: ASYMMETRICAL MODERN 5-GRID -->
        <!-- PHOTO GALLERY: ASYMMETRICAL MODERN 5-GRID DENGAN LIGHTBOX POPUP -->
        @php
            $gallery = is_array($destination->gallery) ? $destination->gallery : [];
            $mainImg = $destination->image ?: ($gallery[0] ?? 'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=1200&q=80');
            $allImages = array_values(array_filter(array_unique(array_merge([$mainImg], $gallery))));
            if (empty($allImages)) {
                $allImages = [$mainImg];
            }
            $thumb1 = $allImages[1] ?? $allImages[0];
            $thumb2 = $allImages[2] ?? ($allImages[1] ?? $allImages[0]);
            $thumb3 = $allImages[3] ?? ($allImages[2] ?? $allImages[0]);
            $thumb4 = $allImages[4] ?? ($allImages[3] ?? $allImages[0]);
        @endphp

        <style>
            .gallery-preview-card {
                cursor: pointer;
                transition: transform 0.25s ease, box-shadow 0.25s ease;
            }
            .gallery-preview-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
            }
            .gallery-preview-card img {
                transition: transform 0.35s ease;
            }
            .gallery-preview-card:hover img {
                transform: scale(1.03);
            }
            .lightbox-arrow-btn {
                background: rgba(15, 23, 42, 0.75) !important;
                border: 2px solid rgba(255, 255, 255, 0.4) !important;
                color: #ffffff !important;
                backdrop-filter: blur(8px);
                transition: all 0.2s ease !important;
            }
            .lightbox-arrow-btn:hover {
                background-color: #1967d2 !important;
                border-color: #1967d2 !important;
                transform: translateY(-50%) scale(1.12) !important;
                box-shadow: 0 0 25px rgba(25, 103, 210, 0.6) !important;
            }
            .lightbox-close-btn {
                background: rgba(255, 255, 255, 0.15) !important;
                border: 2px solid rgba(255, 255, 255, 0.45) !important;
                color: #ffffff !important;
                backdrop-filter: blur(8px);
                transition: all 0.2s ease !important;
            }
            .lightbox-close-btn:hover {
                background-color: #dc3545 !important;
                border-color: #dc3545 !important;
                transform: scale(1.1) rotate(90deg) !important;
                box-shadow: 0 0 20px rgba(220, 53, 69, 0.6) !important;
            }
            /* Titik-titik indikator galeri lightbox */
            .lightbox-dot {
                cursor: pointer !important;
                outline: none !important;
                border: none !important;
            }
            .lightbox-dot:hover {
                background-color: rgba(255, 255, 255, 0.9) !important;
                transform: scale(1.3) !important;
            }

            /* Navigasi Tabs / Pills Dinamis */
            #tentang, #fasilitas, #rute, #penginapan, #ulasan, #faq {
                scroll-margin-top: 85px;
            }
            .dest-nav-pill {
                transition: all 0.2s ease-in-out;
                background-color: #ffffff;
                color: #64748b;
                border: 1px solid #e2e8f0;
                text-decoration: none;
            }
            .dest-nav-pill:hover {
                color: #0f172a;
                border-color: #cbd5e1;
                background-color: #f1f5f9;
            }
            .dest-nav-pill.active {
                background-color: #0f172a !important;
                color: #ffffff !important;
                border-color: #0f172a !important;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.2) !important;
                font-weight: 700 !important;
            }
        </style>

        <div class="row g-2 g-md-3 mb-4">
            <!-- Left Large Main Photo -->
            <div class="col-lg-7">
                <div class="rounded-4 overflow-hidden position-relative shadow-sm h-100 gallery-preview-card" style="min-height: 420px; background-color: #0b1b2a;" onclick="openLightbox(0)" title="Klik untuk memperbesar foto">
                    <img src="{{ $mainImg }}" alt="{{ $destination->name }}" class="w-100 h-100 object-fit-cover" id="mainGalleryImg" onerror="this.onerror=null; this.src='{{ asset('images/gunung-selamet.jpg') }}';">
                    
                    <!-- Dark Gradient Overlay with Text -->
                    <div class="position-absolute bottom-0 start-0 w-100 p-3 p-md-4 text-white d-flex justify-content-between align-items-end" style="background: linear-gradient(180deg, transparent 0%, rgba(11,27,42,0.88) 100%);">
                        <div>
                            <small class="text-uppercase tracking-wider fw-bold text-success d-block mb-1" style="font-size: 0.68rem; letter-spacing: 1px;">
                                {{ $destination->badge_label ?? 'PESONA ALAM BANYUMAS' }}
                            </small>
                            <h4 class="h5 fw-bold mb-0 text-white">{{ $destination->name }}</h4>
                        </div>
                        <span class="badge bg-white bg-opacity-25 backdrop-blur px-3 py-2 rounded-pill small">
                            <i class="bi bi-arrows-fullscreen me-1"></i> Klik untuk Memperbesar
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right 4 Small Photos (2x2 Grid) -->
            <div class="col-lg-5">
                <div class="row g-2 g-md-3 h-100">
                    <!-- Top Left Thumb -->
                    <div class="col-6">
                        <div class="rounded-4 overflow-hidden position-relative shadow-sm gallery-preview-card" style="height: 200px;" onclick="openLightbox(1)" title="Klik untuk melihat foto">
                            <img src="{{ $thumb1 }}" alt="{{ $destination->name }} 1" class="w-100 h-100 object-fit-cover" onerror="this.onerror=null; this.src='{{ asset('images/gunung-selamet.jpg') }}';">
                            <span class="badge bg-dark bg-opacity-70 text-white position-absolute top-0 start-0 m-2 px-2 py-1 rounded-pill" style="font-size: 0.65rem;">{{ $destination->subdistrict ?? 'Banyumas' }}</span>
                            <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 start-0 m-2 px-2 py-1 rounded-3 text-truncate" style="font-size: 0.68rem; max-width: 90%;">Spot Panorama</span>
                        </div>
                    </div>

                    <!-- Top Right Thumb -->
                    <div class="col-6">
                        <div class="rounded-4 overflow-hidden position-relative shadow-sm gallery-preview-card" style="height: 200px;" onclick="openLightbox(2)" title="Klik untuk melihat foto">
                            <img src="{{ $thumb2 }}" alt="{{ $destination->name }} 2" class="w-100 h-100 object-fit-cover" onerror="this.onerror=null; this.src='{{ asset('images/gunung-selamet.jpg') }}';">
                            <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 start-0 m-2 px-2 py-1 rounded-3 text-truncate" style="font-size: 0.68rem; max-width: 90%;">Suasana Alami</span>
                        </div>
                    </div>

                    <!-- Bottom Left Thumb -->
                    <div class="col-6">
                        <div class="rounded-4 overflow-hidden position-relative shadow-sm gallery-preview-card" style="height: 200px;" onclick="openLightbox(3)" title="Klik untuk melihat foto">
                            <img src="{{ $thumb3 }}" alt="{{ $destination->name }} 3" class="w-100 h-100 object-fit-cover" onerror="this.onerror=null; this.src='{{ asset('images/gunung-selamet.jpg') }}';">
                            <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 start-0 m-2 px-2 py-1 rounded-3 text-truncate" style="font-size: 0.68rem; max-width: 90%;">Spot Fotogenik</span>
                        </div>
                    </div>

                    <!-- Bottom Right Thumb -->
                    <div class="col-6">
                        <div class="rounded-4 overflow-hidden position-relative shadow-sm gallery-preview-card" style="height: 200px;" onclick="openLightbox(0)" title="Lihat semua foto destinasi">
                            <img src="{{ $thumb4 }}" alt="{{ $destination->name }} 4" class="w-100 h-100 object-fit-cover" onerror="this.onerror=null; this.src='{{ asset('images/gunung-selamet.jpg') }}';">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-60 d-flex flex-column align-items-center justify-content-center text-white text-center p-2">
                                <i class="bi bi-grid-3x3-gap fs-4 mb-1"></i>
                                <span class="fw-bold small" style="font-size: 0.82rem;">Lihat Semua Foto ({{ count($allImages) }}) ↗</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NAVIGATION TABS BAR -->
        <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mb-4 scrollbar-none" id="destinationNavTabs" style="white-space: nowrap;">
            <a href="#tentang" class="btn dest-nav-pill active rounded-pill px-4 py-2 small fw-bold">Tentang Destinasi</a>
            <a href="#fasilitas" class="btn dest-nav-pill rounded-pill px-4 py-2 small fw-semibold">Fasilitas & Layanan</a>
            <a href="#rute" class="btn dest-nav-pill rounded-pill px-4 py-2 small fw-semibold">Rute & Lokasi</a>
            @if(!empty($nearbyAccommodations) && count($nearbyAccommodations) > 0)
                <a href="#penginapan" class="btn dest-nav-pill rounded-pill px-4 py-2 small fw-semibold">
                    <i class="bi bi-building me-1 text-primary"></i> Penginapan Terdekat ({{ count($nearbyAccommodations) }})
                </a>
            @endif
            <a href="#ulasan" class="btn dest-nav-pill rounded-pill px-4 py-2 small fw-semibold">Ulasan Wisatawan ({{ $totalReviews ?? $destination->reviews_count }})</a>
            <a href="#faq" class="btn dest-nav-pill rounded-pill px-4 py-2 small fw-semibold">FAQ / Info Penting</a>
        </div>

        <!-- MAIN TWO-COLUMN SECTION -->
        <div class="row g-4">
            
            <!-- LEFT COLUMN: CONTENT CARDS -->
            <div class="col-lg-8">
                
                <!-- CARD 1: PESONA DESTINASI -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" id="tentang">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold text-navy mb-0" style="font-weight: 800;">
                            Pesona {{ $destination->name }}
                        </h2>
                        <span class="text-success fw-bold small text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                            {{ $destination->badge_label ?? 'BANYUMAS INDAH' }}
                        </span>
                    </div>

                    <p class="text-secondary small leading-relaxed mb-3" style="line-height: 1.8; font-size: 0.92rem;">
                        {{ $destination->description }}
                    </p>

                    @if(!empty($destination->highlights) && is_array($destination->highlights))
                        <div class="row g-2 my-3">
                            @foreach($destination->highlights as $hl)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start gap-2 p-2 rounded-3 bg-light border border-slate-100 h-100">
                                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                        <span class="small text-secondary">{{ $hl }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Feature Badges List -->
                    <div class="d-flex flex-wrap gap-2 pt-2">
                        <span class="badge rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="background-color: #f0fdf4; color: #166534; font-size: 0.75rem;">
                            <i class="bi bi-people-fill text-success"></i> Cocok untuk Keluarga & Wisatawan
                        </span>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="background-color: #f0fdf4; color: #166534; font-size: 0.75rem;">
                            <i class="bi bi-camera-fill text-success"></i> Spot Foto Instagramable
                        </span>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="background-color: #f0fdf4; color: #166534; font-size: 0.75rem;">
                            <i class="bi bi-geo-alt-fill text-success"></i> Akses Jalan Mudah
                        </span>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="background-color: #f0fdf4; color: #166534; font-size: 0.75rem;">
                            <i class="bi bi-droplet-fill text-success"></i> Udara Sejuk Pegunungan
                        </span>
                    </div>
                </div>

                <!-- CARD 2: FASILITAS & SARANA PENGUNJUNG -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" id="fasilitas">
                    <h3 class="h5 fw-bold text-navy mb-1" style="font-weight: 800;">
                        Fasilitas & Sarana Pengunjung
                    </h3>
                    <p class="text-muted small mb-4">Tersertifikasi standar Sapta Pesona Pariwisata untuk kenyamanan kunjungan Anda.</p>

                    @php
                        $facList = is_array($destination->facilities) ? $destination->facilities : ['Air Alami', 'Parkir Luas', 'Gazebo Teduh', 'Mushola Bersih'];
                        $iconHelper = [
                            'parkir' => ['icon' => 'P', 'is_p' => true, 'desc' => 'Kapasitas kendaraan roda dua, mobil pribadi, hingga bus pariwisata.'],
                            'mushola' => ['icon' => 'bi-moon-stars', 'is_p' => false, 'desc' => 'Tersedia tempat ibadah dan tempat wudhu bersih mengalir.'],
                            'toilet' => ['icon' => 'bi-droplet', 'is_p' => false, 'desc' => 'Bilik toilet dan kamar ganti bilas terawat dan higienis.'],
                            'kamar' => ['icon' => 'bi-door-closed', 'is_p' => false, 'desc' => 'Kamar tidur nyaman dengan fasilitas lengkap.'],
                            'gazebo' => ['icon' => 'bi-house', 'is_p' => false, 'desc' => 'Pondok teduh santai untuk beristirahat bersama keluarga.'],
                            'kolam' => ['icon' => 'bi-water', 'is_p' => false, 'desc' => 'Area kolam alami jernih menyegarkan untuk bermain air.'],
                            'pool' => ['icon' => 'bi-water', 'is_p' => false, 'desc' => 'Kolam renang air bersih yang terawat setiap hari.'],
                            'wifi' => ['icon' => 'bi-wifi', 'is_p' => false, 'desc' => 'Akses internet nirkabel berkecepatan tinggi.'],
                            'anak' => ['icon' => 'bi-people', 'is_p' => false, 'desc' => 'Wahana rekreasi aman dan ramah untuk anak-anak.'],
                            'warung' => ['icon' => 'bi-cup-hot', 'is_p' => false, 'desc' => 'Warung kuliner khas mendoan hangat dan aneka minuman.'],
                            'resto' => ['icon' => 'bi-cup-hot', 'is_p' => false, 'desc' => 'Restoran menyajikan hidangan lezat khas lokal dan nusantara.'],
                            'dapur' => ['icon' => 'bi-fire', 'is_p' => false, 'desc' => 'Dapur bersih dengan peralatan memasak lengkap.'],
                        ];
                    @endphp

                    <div class="row g-3">
                        @foreach($facList as $facilityItem)
                            @php
                                $lower = strtolower($facilityItem);
                                $matched = null;
                                foreach ($iconHelper as $key => $conf) {
                                    if (str_contains($lower, $key)) {
                                        $matched = $conf;
                                        break;
                                    }
                                }
                                if (!$matched) {
                                    $matched = ['icon' => 'bi-check2-circle', 'is_p' => false, 'desc' => 'Fasilitas terawat berstandar demi kenyamanan pengunjung.'];
                                }
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <div class="p-3 rounded-4 bg-light h-100 border border-slate-100">
                                    <div class="rounded-3 bg-navy-main text-white d-flex align-items-center justify-content-center mb-2" style="width: 36px; height: 36px; background-color: #0f172a;">
                                        @if(!empty($matched['is_p']))
                                            <span class="fw-bold">P</span>
                                        @else
                                            <i class="bi {{ $matched['icon'] }}"></i>
                                        @endif
                                    </div>
                                    <h6 class="fw-bold text-navy mb-1">{{ $facilityItem }}</h6>
                                    <p class="text-muted small mb-0" style="font-size: 0.75rem; line-height: 1.5;">
                                        {{ $matched['desc'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- CARD 3: RUTE & PANDUAN AKSES LOKASI -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" id="rute">
                    @php
                        $resolvedCoords = !empty($destination->maps_url)
                            ? \App\Models\Destination::extractCoordinatesFromUrl($destination->maps_url, false)
                            : null;
                        $mapLat = $resolvedCoords['lat'] ?? (is_numeric($destination->latitude) ? $destination->latitude : null);
                        $mapLng = $resolvedCoords['lng'] ?? (is_numeric($destination->longitude) ? $destination->longitude : null);
                        $hasCoords = $mapLat !== null && $mapLng !== null;

                        $mapQuery = $hasCoords
                            ? $mapLat . ',' . $mapLng
                            : urlencode($destination->name . ', ' . ($destination->address_full ?? $destination->location) . ', Banyumas');
                        $mapOpenUrl = !empty($destination->maps_url)
                            ? $destination->maps_url
                            : 'https://maps.google.com/?q=' . $mapQuery;
                        $mapDirectionsUrl = 'https://maps.google.com/maps/dir/?api=1&destination=' . $mapQuery;
                    @endphp

                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                        <div>
                            <h3 class="h5 fw-bold text-navy mb-0" style="font-weight: 800;">
                                Rute & Panduan Akses Lokasi
                            </h3>
                            <p class="text-muted small mb-0 mt-1">Berlokasi di kawasan strategis {{ $destination->location }}, Kabupaten Banyumas.</p>
                        </div>
                        <a href="{{ $mapOpenUrl }}" target="_blank" class="btn btn-sm btn-green text-white rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-xs text-nowrap align-self-start align-self-sm-center" title="Buka aplikasi Google Maps untuk navigasi GPS">
                            <i class="bi bi-geo-alt-fill"></i> Buka di Google Maps ↗
                        </a>
                    </div>

                    <!-- Interactive Google Maps Frame (API Maps Embed) -->
                    <div class="rounded-4 overflow-hidden position-relative mb-3 shadow-xs border border-light-subtle bg-light" style="height: 380px;">
                        <iframe 
                            class="w-100 h-100 border-0" 
                            style="border: 0; min-height: 380px;" 
                            loading="lazy" 
                            allowfullscreen 
                            referrerpolicy="no-referrer-when-downgrade" 
                            src="https://maps.google.com/maps?q={{ $mapQuery }}&t=&z=16&ie=UTF8&iwloc=&output=embed"
                            title="Peta Lokasi Google Maps {{ $destination->name }}">
                        </iframe>
                    </div>

                    <!-- Detail Alamat & Tombol Petunjuk Arah Langsung -->
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between p-3 rounded-4 bg-light border border-slate-100 mb-3 gap-2">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt-fill text-danger fs-5 flex-shrink-0 mt-n1"></i>
                            <div>
                                <strong class="text-navy d-block small">{{ $destination->name }}</strong>
                                <span class="text-secondary" style="font-size: 0.78rem;">{{ $destination->address_full ?? ($destination->location . ', Kabupaten Banyumas, Jawa Tengah') }}</span>
                            </div>
                        </div>
                        <a href="{{ $mapDirectionsUrl }}" target="_blank" class="btn btn-sm btn-white bg-white border border-slate-200 text-primary rounded-pill px-3 py-1-5 fw-bold text-nowrap d-inline-flex align-items-center gap-1 shadow-2xs hover-green align-self-start align-self-sm-center">
                            <i class="bi bi-sign-turn-right-fill text-primary"></i> Petunjuk Arah Navigasi
                        </a>
                    </div>

                    <!-- 2 Transport Cards -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 bg-light border border-slate-100 h-100">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-car-front-fill text-navy fs-5"></i>
                                    <h6 class="fw-bold text-navy mb-0">Kendaraan Pribadi & Rute Jalan</h6>
                                </div>
                                <p class="text-muted small mb-0" style="line-height: 1.6; font-size: 0.8rem;">
                                    {{ $destination->access_directions ?: 'Akses jalan aspal mulus dan tertata. Tersedia penunjuk arah resmi di setiap simpang utama Banyumas.' }}
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 rounded-4 bg-light border border-slate-100 h-100">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-bus-front-fill text-navy fs-5"></i>
                                    <h6 class="fw-bold text-navy mb-0">Transportasi Umum</h6>
                                </div>
                                <p class="text-muted small mb-0" style="line-height: 1.6; font-size: 0.8rem;">
                                    Dapat diakses menggunakan Trans Banyumas koridor terdekat atau angkutan wisata dari terminal Purwokerto.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD: REKOMENDASI PENGINAPAN & HOTEL TERDEKAT (RADIUS <= 2 KM SESUAI SPESIFIKASI BACKEND) -->
                @if(!empty($nearbyAccommodations) && count($nearbyAccommodations) > 0)
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" id="penginapan">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h3 class="h5 fw-bold text-navy mb-0 d-inline-flex align-items-center gap-2" style="font-weight: 800;">
                                        <i class="bi bi-building text-primary"></i> Penginapan Terdekat
                                    </h3>
                                    <span class="badge bg-primary-subtle text-primary fw-bold rounded-pill px-2.5 py-1 small">
                                        <i class="bi bi-geo-alt-fill me-1 text-danger"></i>Radius ≤ 2 km
                                    </span>
                                </div>
                                <p class="text-muted small mb-0">Rekomendasi hotel & penginapan resmi terdekat dalam radius 2 km dari {{ $destination->name }}.</p>
                            </div>
                            <a href="{{ route('destinasi.index', ['kategori' => ['hotel-penginapan']]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5">
                                Lihat Semua Penginapan <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <!-- Lodgings Grid -->
                        <div class="row g-3">
                            @foreach($nearbyAccommodations as $hotel)
                                @php
                                    $hotelThumbnail = $hotel['thumbnail_url'] ?? '';
                                    if (!empty($hotelThumbnail)) {
                                        if (str_contains($hotelThumbnail, '/storage/')) {
                                            $storagePath = substr($hotelThumbnail, strpos($hotelThumbnail, '/storage/') + strlen('/storage/'));
                                            $hotelThumbnail = url('/backend-storage/' . ltrim($storagePath, '/'));
                                        }
                                    } else {
                                        $hotelThumbnail = asset('images/gunung-selamet.jpg');
                                    }
                                    $hotelSlug = $hotel['slug'] ?? $hotel['id'];
                                    $hotelPrice = (float)($hotel['price'] ?? 0);
                                    $hotelRating = (float)($hotel['rating_avg'] ?? 0);
                                    $hotelRatingCount = (int)($hotel['rating_count'] ?? 0);
                                    $distanceText = $hotel['distance_text'] ?? ($hotel['distance_km'] ? $hotel['distance_km'] . ' km' : '< 2 km');
                                    $districtName = $hotel['district'] ?? ($hotel['address'] ?? 'Banyumas');
                                @endphp
                                <div class="col-md-6">
                                    <div class="card h-100 border border-slate-100 rounded-4 overflow-hidden bg-light shadow-2xs hover-card transition-all">
                                        <a href="{{ route('destinasi.show', $hotelSlug) }}" class="position-relative text-decoration-none d-block" style="height: 165px; overflow: hidden;">
                                            <img src="{{ $hotelThumbnail }}" alt="{{ $hotel['name'] }}" class="w-100 h-100 object-fit-cover" onerror="this.onerror=null; this.src='{{ asset('images/gunung-selamet.jpg') }}';">
                                            <!-- Badge Jarak Top-Left -->
                                            <span class="badge position-absolute top-0 start-0 m-2.5 bg-black bg-opacity-75 text-white rounded-pill px-2.5 py-1 fw-bold small backdrop-blur" style="backdrop-filter: blur(4px); font-size: 0.72rem;">
                                                📍 {{ $distanceText }}
                                            </span>
                                            <!-- Badge Rating Top-Right -->
                                            @if($hotelRatingCount > 0 && $hotelRating > 0)
                                                <span class="badge position-absolute top-0 end-0 m-2.5 bg-white text-navy rounded-pill px-2.5 py-1 fw-bold small shadow-sm" style="font-size: 0.72rem;">
                                                    ⭐ {{ number_format($hotelRating, 1) }} <span class="text-muted fw-normal" style="font-size: 0.68rem;">({{ $hotelRatingCount }})</span>
                                                </span>
                                            @else
                                                <span class="badge position-absolute top-0 end-0 m-2.5 bg-white text-secondary rounded-pill px-2.5 py-1 fw-semibold small shadow-sm" style="font-size: 0.7rem;">
                                                    Belum Ada Ulasan
                                                </span>
                                            @endif
                                            </span>
                                        </a>
                                        <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                                            <div>
                                                <h6 class="fw-bold text-navy mb-1 text-truncate" style="font-size: 0.95rem;" title="{{ $hotel['name'] }}">
                                                    <a href="{{ route('destinasi.show', $hotelSlug) }}" class="text-navy text-decoration-none hover-primary">
                                                        {{ $hotel['name'] }}
                                                    </a>
                                                </h6>
                                                <p class="text-muted small mb-2 text-truncate" style="font-size: 0.78rem;">
                                                    <i class="bi bi-geo-alt text-primary me-1"></i> {{ $districtName }}
                                                </p>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center pt-2.5 border-top border-slate-200">
                                                <div>
                                                    <small class="text-muted d-block" style="font-size: 0.68rem; line-height: 1;">Tarif Menginap</small>
                                                    <strong class="text-success" style="font-size: 0.95rem;">
                                                        @if($hotelPrice > 0)
                                                            Rp {{ number_format($hotelPrice, 0, ',', '.') }}
                                                            <small class="text-muted fw-normal" style="font-size: 0.7rem;">/ malam</small>
                                                        @else
                                                            <span class="text-secondary small fw-normal">Tarif Belum Diatur</span>
                                                        @endif
                                                    </strong>
                                                </div>
                                                <a href="{{ route('destinasi.show', $hotelSlug) }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-semibold shadow-2xs d-inline-flex align-items-center gap-1" style="font-size: 0.8rem;">
                                                    Lihat Detail <i class="bi bi-arrow-right-short fs-6"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- CARD 4: ULASAN & PENILAIAN PENGUNJUNG (DATA REAL DARI DATABASE) -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" id="ulasan">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                        <div>
                            <h3 class="h5 fw-bold text-navy mb-0" style="font-weight: 800;">
                                Ulasan & Penilaian Pengunjung
                            </h3>
                            <p class="text-muted small mb-0">Pengalaman autentik wisatawan yang telah berkunjung.</p>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-1.5 rounded-pill small">
                            <i class="bi bi-chat-left-heart-fill me-1"></i> Ulasan Wisatawan
                        </span>
                    </div>

                    @if($totalReviews > 0)
                        <!-- Score Header Block -->
                        <div class="row g-3 align-items-center p-3 rounded-4 bg-light border border-slate-100 my-3">
                            <div class="col-sm-4 text-center border-end-sm">
                                <div class="display-4 fw-bold text-navy lh-1 mb-1" style="font-weight: 800;">
                                    {{ number_format($averageRating, 1) }}
                                </div>
                                <div class="text-warning small mb-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($averageRating >= $i)
                                            <i class="bi bi-star-fill"></i>
                                        @elseif($averageRating >= $i - 0.5)
                                            <i class="bi bi-star-half"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <small class="text-muted d-block fw-semibold" style="font-size: 0.75rem;">
                                    Berdasarkan {{ $totalReviews }} Ulasan
                                </small>
                            </div>

                            <div class="col-sm-8">
                                @foreach([5, 4, 3, 2, 1] as $star)
                                    @php
                                        $pct = $starPercentages[$star] ?? 0;
                                        $barColor = $star >= 4 ? 'bg-success' : ($star == 3 ? 'bg-warning' : 'bg-danger');
                                    @endphp
                                    <div class="d-flex align-items-center gap-2 small {{ $loop->last ? '' : 'mb-1' }}">
                                        <span class="text-muted" style="width: 55px; font-size: 0.72rem;">{{ $star }} Bintang</span>
                                        <div class="progress flex-grow-1" style="height: 6px; background-color: #e2e8f0;">
                                            <div class="progress-bar {{ $barColor }}" role="progressbar" style="width: {{ $pct }}%" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <span class="text-muted fw-semibold text-end" style="width: 36px; font-size: 0.72rem;">{{ $pct }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Verified Reviews List (Database) -->
                    <div class="d-flex flex-column gap-3">
                        @forelse($reviews as $rev)
                            <div class="p-3 rounded-4 bg-light border border-slate-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        @if(!empty($rev->user_avatar))
                                            <img src="{{ $rev->user_avatar }}" alt="{{ $rev->author_name }}" class="rounded-circle object-fit-cover" style="width: 36px; height: 36px;">
                                        @else
                                            <div class="rounded-circle bg-navy-main text-white d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; background-color: #0f172a; font-size: 0.85rem;">
                                                {{ $rev->initials }}
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="fw-bold text-navy mb-0" style="font-size: 0.85rem;">{{ $rev->author_name }}</h6>
                                            <small class="text-muted" style="font-size: 0.7rem;">
                                                <span class="badge bg-secondary-subtle text-secondary fw-normal me-1">{{ $rev->user_badge ?: 'Wisatawan' }}</span>
                                                • {{ $rev->time_ago }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="text-warning small">
                                        @for($s = 1; $s <= 5; $s++)
                                            @if($rev->rating >= $s)
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star text-muted opacity-25"></i>
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-secondary small mb-0" style="line-height: 1.6;">
                                    "{{ $rev->comment }}"
                                </p>
                            </div>
                        @empty
                            <div class="text-center py-5 px-3 bg-light rounded-4 border border-slate-100 my-2">
                                <i class="bi bi-chat-square-heart text-muted display-6 d-block mb-2"></i>
                                <h6 class="fw-bold text-navy mb-1">Belum Ada Ulasan & Penilaian</h6>
                                <p class="text-muted small mb-0">Destinasi ini belum memiliki ulasan dari wisatawan. Rating dan ulasan akan otomatis menyesuaikan setelah ada wisatawan yang memberikan penilaian melalui aplikasi mobile.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- CARD 5: FAQ & INFORMASI PENTING -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" id="faq">
                    <h3 class="h5 fw-bold text-navy mb-1" style="font-weight: 800;">
                        FAQ & Pertanyaan Sering Diajukan
                    </h3>
                    <p class="text-muted small mb-4">Informasi penting seputar tiket masuk di loket, jam operasional, dan aturan kunjungan.</p>

                    <div class="d-flex flex-column gap-3">
                        <div class="p-3 rounded-4 bg-light border border-slate-100">
                            <h6 class="fw-bold text-navy mb-2" style="font-size: 0.9rem;">
                                Bagaimana cara membeli tiket masuk {{ $destination->name }}?
                            </h6>
                            <p class="text-muted small mb-0" style="line-height: 1.6;">
                                Tiket masuk dibeli langsung di pintu loket resmi destinasi saat kedatangan (On The Spot / OTS). Pembayaran dapat dilakukan dengan uang tunai maupun scan QRIS resmi pengelola.
                            </p>
                        </div>

                        <div class="p-3 rounded-4 bg-light border border-slate-100">
                            <h6 class="fw-bold text-navy mb-2" style="font-size: 0.9rem;">
                                Apakah perlu melakukan pemesanan / reservasi tiket sebelumnya?
                            </h6>
                            <p class="text-muted small mb-0" style="line-height: 1.6;">
                                Untuk kunjungan wisata harian reguler tidak memerlukan pemesanan di awal. Pengunjung bisa langsung datang sesuai jam operasional. Untuk rombongan besar atau reservasi penginapan/villa, silakan hubungi kontak pengelola via WhatsApp.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: SIDEBAR (INFORMASI KUNJUNGAN & DESTINASI SEKITAR) -->
            <div class="col-lg-4">
                
                <!-- 1. INFORMASI TIKET & KUNJUNGAN LOKET RESMI -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" style="border: 1px solid #e2e8f0 !important;">
                    
                    <!-- Top Alert Badge -->
                    <div class="p-2 rounded-3 bg-light text-secondary small d-flex align-items-center gap-2 mb-3" style="font-size: 0.72rem; border: 1px solid #e2e8f0;">
                        <i class="bi bi-info-circle-fill text-primary fs-6"></i>
                        <span>Informasi Tarif Resmi di Loket Masuk Banyumas</span>
                    </div>

                    <!-- Price Header -->
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div>
                            <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                                {{ $destination->price_type_title ?? 'HARGA TIKET MASUK' }}
                            </small>
                            <div class="d-flex align-items-baseline gap-1">
                                <span class="display-6 fw-bold text-navy" style="font-weight: 800;">
                                    @if(($destination->price ?? 0) > 0)
                                        Rp {{ number_format($destination->price, 0, ',', '.') }}
                                    @else
                                        Gratis
                                    @endif
                                </span>
                                @if(($destination->price ?? 0) > 0)
                                    <small class="text-muted">{{ $destination->price_label ?? '/ orang' }}</small>
                                @endif
                            </div>
                        </div>
                        <span class="badge rounded-pill fw-semibold px-3 py-2" style="background-color: #e8f0fe; color: #1967d2; font-size: 0.72rem;">
                            <i class="bi bi-ticket-perforated me-1"></i> Beli di Loket (OTS)
                        </span>
                    </div>

                    <!-- Ringkasan Info Operasional & Loket -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="p-3 bg-light rounded-3 border border-slate-100 small">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted"><i class="bi bi-clock-history me-1 text-primary"></i> Jam Operasional:</span>
                                <strong class="text-navy">{{ $destination->open_hours ?? '08:00 - 17:00 WIB' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted"><i class="bi bi-shop me-1 text-primary"></i> Pembelian Tiket:</span>
                                <strong class="text-navy">Loket Resmi di Lokasi</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="bi bi-cash-stack me-1 text-primary"></i> Metode Bayar Lokasi:</span>
                                <span class="fw-semibold text-success">Tunai & QRIS</span>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 border border-slate-100 bg-white" style="font-size: 0.78rem; line-height: 1.5;">
                            <div class="d-flex gap-2 text-secondary">
                                <i class="bi bi-info-circle-fill text-primary fs-6 flex-shrink-0"></i>
                                <span>Tiket masuk dibeli secara langsung di gerbang masuk tempat wisata saat kedatangan (On The Spot). Tidak ada transaksi pembelian tiket via website.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ $mapDirectionsUrl ?? ('https://maps.google.com/?q=' . urlencode($destination->name . ' ' . $destination->location . ' Banyumas')) }}" target="_blank" class="btn btn-green w-100 rounded-3 py-3 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm text-decoration-none">
                            <i class="bi bi-geo-alt-fill"></i> Petunjuk Arah Google Maps
                        </a>

                        <a href="https://wa.me/6281234567890?text={{ urlencode('Halo pengelola ' . $destination->name . ', saya ingin bertanya mengenai info kunjungan dan jam buka.') }}" target="_blank" class="btn btn-white bg-white border border-slate-200 text-secondary w-100 rounded-3 py-2 fw-semibold small d-flex align-items-center justify-content-center gap-2 hover-green text-decoration-none">
                            <i class="bi bi-whatsapp text-success"></i> Hubungi Pengelola via WhatsApp
                        </a>
                    </div>

                    <!-- Info Catatan Kunjungan -->
                    <div class="mt-4 pt-3 border-top d-flex flex-column gap-2 text-muted" style="font-size: 0.72rem;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2 text-success"></i>
                            <span>Informasi lokasi & jam buka diperbarui berkala</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2 text-success"></i>
                            <span>Dukung pariwisata lokal Banyumas dengan membeli tiket resmi</span>
                        </div>
                    </div>

                </div>

                <!-- 2. DESTINASI TERDEKAT (DARI DATABASE) -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="h6 fw-bold text-navy mb-0" style="font-size: 0.95rem;">Destinasi Terdekat</h4>
                        <a href="{{ route('destinasi.index') }}" class="text-success text-decoration-none small fw-bold" style="font-size: 0.75rem;">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($related as $rel)
                            <a href="{{ route('destinasi.show', $rel->slug) }}" class="text-decoration-none">
                                <div class="p-2 rounded-3 bg-light d-flex align-items-center justify-content-between card-hover border border-slate-100">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $rel->image }}" alt="{{ $rel->name }}" class="rounded-2 object-fit-cover" style="width: 44px; height: 44px;" onerror="this.onerror=null; this.src='{{ asset('images/gunung-selamet.jpg') }}';">
                                        <div>
                                            <h6 class="fw-bold text-navy mb-0 text-truncate" style="font-size: 0.82rem; max-width: 170px;">{{ $rel->name }}</h6>
                                            <small class="text-muted" style="font-size: 0.68rem;">{{ $rel->location }} • {{ $rel->category_name ?? 'Wisata' }}</small>
                                        </div>
                                    </div>
                                    <i class="bi bi-chevron-right text-muted small"></i>
                                </div>
                            </a>
                        @empty
                            <p class="text-muted small mb-0">Belum ada destinasi terkait lainnya.</p>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>



<!-- ============================================================== -->
<!-- LIGHTBOX MODAL POPUP GALERI FOTO DESTINASI                    -->
<!-- ============================================================== -->
<div class="modal fade" id="modalGalleryLightbox" tabindex="-1" aria-labelledby="modalGalleryLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen p-0 m-0">
        <div class="modal-content border-0 text-white position-relative" style="background-color: rgba(6, 13, 22, 0.98); backdrop-filter: blur(14px);">
            
            <!-- Top Header Bar -->
            <div class="position-absolute top-0 start-0 w-100 px-3 px-md-4 py-3 d-flex justify-content-between align-items-center" style="z-index: 1090; background: linear-gradient(180deg, rgba(0,0,0,0.85) 0%, transparent 100%);">
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-success bg-opacity-25 text-success border border-success-subtle px-3 py-2 rounded-pill fw-semibold small">
                        <i class="bi bi-images me-1"></i> Galeri Foto
                    </span>
                    <div>
                        <h5 class="fw-bold text-white mb-0 text-truncate" style="max-width: 450px;">{{ $destination->name }}</h5>
                        <small class="text-white-50" id="lightboxCounter">Foto 1 dari {{ count($allImages) }}</small>
                    </div>
                </div>
                
                <!-- Close Button (Pojok Kanan Atas) -->
                <button type="button" class="btn lightbox-close-btn rounded-circle d-flex align-items-center justify-content-center p-0" onclick="closeLightbox(event)" aria-label="Tutup Galeri" title="Tutup Galeri (Esc)" style="width: 48px; height: 48px; z-index: 1099; cursor: pointer;">
                    <i class="bi bi-x-lg fs-4 text-white" style="pointer-events: none;"></i>
                </button>
            </div>

            <!-- Center Image Container with Left & Right Navigation Arrows (Row Kiri-Kanan) -->
            <div class="modal-body p-0 d-flex align-items-center justify-content-center position-relative w-100 h-100" style="overflow: hidden;" onclick="if(event.target === this) closeLightbox(event);">
                
                <!-- Left Navigation Arrow (Row Panah Kiri) -->
                <button type="button" class="btn lightbox-arrow-btn rounded-circle shadow-lg d-flex align-items-center justify-content-center position-absolute start-0 top-50 translate-middle-y ms-2 ms-md-4" style="width: 60px; height: 60px; z-index: 1080; cursor: pointer;" onclick="event.stopPropagation(); prevLightboxImage()" title="Foto Sebelumnya (Panah Kiri)">
                    <i class="bi bi-chevron-left fs-2 text-white" style="pointer-events: none;"></i>
                </button>

                <!-- Current Active Image (Large & Responsive) -->
                <div class="d-flex flex-column align-items-center justify-content-center w-100 h-100" style="padding-top: 60px; padding-bottom: 75px; padding-left: 20px; padding-right: 20px;" onclick="if(event.target === this) closeLightbox(event);">
                    <div class="d-flex flex-column align-items-center justify-content-center position-relative w-100 h-100" style="max-width: 1400px; max-height: 82vh;">
                        <img id="lightboxActiveImage" src="{{ $allImages[0] ?? '' }}" alt="{{ $destination->name }}" class="rounded-4" style="width: 100%; height: 100%; max-height: 76vh; object-fit: contain; filter: drop-shadow(0 25px 50px rgba(0,0,0,0.9)); transition: opacity 0.2s ease-in-out;">
                        <div class="mt-3 text-white-50 text-center" id="lightboxCaption" style="font-size: 0.92rem; text-shadow: 0 2px 8px rgba(0,0,0,0.95); font-weight: 500;">
                            {{ $destination->name }} &bull; {{ $destination->address_full ?? ($destination->location ?? 'Kabupaten Banyumas') }}
                        </div>
                    </div>
                </div>

                <!-- Right Navigation Arrow (Row Panah Kanan) -->
                <button type="button" class="btn lightbox-arrow-btn rounded-circle shadow-lg d-flex align-items-center justify-content-center position-absolute end-0 top-50 translate-middle-y me-2 me-md-4" style="width: 60px; height: 60px; z-index: 1080; cursor: pointer;" onclick="event.stopPropagation(); nextLightboxImage()" title="Foto Selanjutnya (Panah Kanan)">
                    <i class="bi bi-chevron-right fs-2 text-white" style="pointer-events: none;"></i>
                </button>

            </div>

            <!-- Bottom Indicator Dots (Titik-Titik Navigasi) -->
            <div class="position-absolute bottom-0 start-0 w-100 pb-3 pt-2 text-center" style="z-index: 1060; background: linear-gradient(0deg, rgba(6,13,22,0.9) 0%, transparent 100%); pointer-events: none;">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill bg-black bg-opacity-40 border-0" style="pointer-events: auto; backdrop-filter: blur(4px);">
                    @foreach($allImages as $idx => $img)
                        <button type="button" 
                                class="lightbox-dot p-0 border-0 rounded-circle" 
                                id="lightboxThumb{{ $idx }}" 
                                onclick="event.stopPropagation(); setLightboxIndex({{ $idx }})" 
                                title="Foto {{ $idx + 1 }}" 
                                aria-label="Lihat Foto {{ $idx + 1 }}"
                                style="width: 8px; height: 8px; background-color: {{ $idx == 0 ? '#ffffff' : 'rgba(255, 255, 255, 0.35)' }}; transition: all 0.25s ease; cursor: pointer; border: none; {{ $idx == 0 ? 'transform: scale(1.35); box-shadow: 0 0 8px rgba(255,255,255,0.9);' : '' }}">
                        </button>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Galeri Foto & Lightbox Modal
    const galleryImages = @json($allImages);
    let currentLightboxIndex = 0;
    let lightboxModalInstance = null;

    function openLightbox(index) {
        if (!galleryImages || galleryImages.length === 0) return;
        
        currentLightboxIndex = (index >= 0 && index < galleryImages.length) ? index : 0;
        updateLightboxContent();

        const modalEl = document.getElementById('modalGalleryLightbox');
        if (!modalEl) return;

        if (window.bootstrap && window.bootstrap.Modal) {
            try {
                lightboxModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
                lightboxModalInstance.show();
            } catch(e) {
                modalEl.classList.add('show');
                modalEl.style.display = 'block';
            }
        } else {
            modalEl.classList.add('show');
            modalEl.style.display = 'block';
        }
    }

    function closeLightbox(e) {
        if (e) {
            if (e.preventDefault) e.preventDefault();
            if (e.stopPropagation) e.stopPropagation();
        }

        const modalEl = document.getElementById('modalGalleryLightbox');
        if (!modalEl) return;

        // Tutup via Bootstrap instance jika ada
        if (window.bootstrap && window.bootstrap.Modal) {
            try {
                const inst = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
                if (inst) {
                    inst.hide();
                }
            } catch (err) {
                console.warn('Bootstrap close error:', err);
            }
        }

        // Fallback langsung hapus style dan class show
        modalEl.classList.remove('show');
        modalEl.style.display = 'none';
        modalEl.setAttribute('aria-hidden', 'true');
        modalEl.removeAttribute('aria-modal');

        // Kembalikan overflow scroll pada body
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');

        // Hapus backdrop jika tertinggal di DOM
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(b => b.remove());
    }

    function updateLightboxContent() {
        const imgEl = document.getElementById('lightboxActiveImage');
        const counterEl = document.getElementById('lightboxCounter');
        
        if (imgEl && galleryImages[currentLightboxIndex]) {
            imgEl.style.opacity = '0.3';
            setTimeout(() => {
                imgEl.src = galleryImages[currentLightboxIndex];
                imgEl.style.opacity = '1';
            }, 100);
        }

        if (counterEl) {
            counterEl.innerText = `Foto ${currentLightboxIndex + 1} dari ${galleryImages.length}`;
        }

        // Sinkronisasi indikator titik-titik (dots) di bagian bawah modal
        galleryImages.forEach((_, idx) => {
            const dot = document.getElementById(`lightboxThumb${idx}`);
            if (dot) {
                if (idx === currentLightboxIndex) {
                    dot.style.backgroundColor = '#ffffff';
                    dot.style.boxShadow = '0 0 8px rgba(255, 255, 255, 0.9)';
                    dot.style.transform = 'scale(1.35)';
                    dot.style.opacity = '1';
                } else {
                    dot.style.backgroundColor = 'rgba(255, 255, 255, 0.35)';
                    dot.style.boxShadow = 'none';
                    dot.style.transform = 'scale(1)';
                    dot.style.opacity = '0.7';
                }
            }
        });
    }

    function nextLightboxImage() {
        if (!galleryImages || galleryImages.length <= 1) return;
        currentLightboxIndex = (currentLightboxIndex + 1) % galleryImages.length;
        updateLightboxContent();
    }

    function prevLightboxImage() {
        if (!galleryImages || galleryImages.length <= 1) return;
        currentLightboxIndex = (currentLightboxIndex - 1 + galleryImages.length) % galleryImages.length;
        updateLightboxContent();
    }

    function setLightboxIndex(idx) {
        if (idx >= 0 && idx < galleryImages.length) {
            currentLightboxIndex = idx;
            updateLightboxContent();
        }
    }

    // Navigasi Keyboard (Tombol Panah Kiri, Kanan, & Tombol Escape untuk Menutup)
    document.addEventListener('keydown', function(e) {
        const modalEl = document.getElementById('modalGalleryLightbox');
        if (modalEl && (modalEl.classList.contains('show') || modalEl.style.display === 'block')) {
            if (e.key === 'ArrowRight') {
                nextLightboxImage();
            } else if (e.key === 'ArrowLeft') {
                prevLightboxImage();
            } else if (e.key === 'Escape') {
                closeLightbox(e);
            }
        }
    });

    function changeMainImg(src) {
        document.getElementById('mainGalleryImg').src = src;
    }

    // Navigasi Tabs Dinamis (Active State saat Diklik & Scrollspy saat Halaman Digulir)
    document.addEventListener('DOMContentLoaded', function() {
        const navPills = document.querySelectorAll('.dest-nav-pill');
        const sections = ['tentang', 'fasilitas', 'rute', 'penginapan', 'ulasan', 'faq'];

        // Handler saat tombol tab diklik langsung
        navPills.forEach(pill => {
            pill.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId && targetId.startsWith('#')) {
                    const targetEl = document.querySelector(targetId);
                    if (targetEl) {
                        e.preventDefault();
                        navPills.forEach(p => p.classList.remove('active'));
                        this.classList.add('active');
                        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        if (history.replaceState) {
                            history.replaceState(null, null, targetId);
                        }
                    }
                }
            });
        });

        // Scrollspy otomatis mendeteksi kartu section yang sedang dibaca pengguna
        let isTicking = false;
        function updateActiveNavOnScroll() {
            const scrollPos = window.scrollY + 130;
            let current = '';

            for (let i = 0; i < sections.length; i++) {
                const secEl = document.getElementById(sections[i]);
                if (secEl) {
                    const top = secEl.offsetTop;
                    const height = secEl.offsetHeight;
                    if (scrollPos >= top && scrollPos < top + height) {
                        current = sections[i];
                        break;
                    }
                }
            }

            // Jika di posisi sangat atas, default ke 'tentang'
            if (!current && window.scrollY < 350) {
                current = 'tentang';
            }

            if (current) {
                navPills.forEach(pill => {
                    if (pill.getAttribute('href') === '#' + current) {
                        if (!pill.classList.contains('active')) {
                            navPills.forEach(p => p.classList.remove('active'));
                            pill.classList.add('active');
                        }
                    }
                });
            }
        }

        window.addEventListener('scroll', function() {
            if (!isTicking) {
                window.requestAnimationFrame(function() {
                    updateActiveNavOnScroll();
                    isTicking = false;
                });
                isTicking = true;
            }
        }, { passive: true });
    });
</script>
@endsection
