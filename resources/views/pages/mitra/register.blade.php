@extends('layouts.app')

@section('title', 'DOKEMAS Mitra - Formulir Pendaftaran & Onboarding Pengelola')

@section('content')
<style>
    /* Styling Teks Panduan Transparan (Placeholder Guide) */
    .form-control::placeholder,
    .form-select::placeholder,
    textarea::placeholder {
        color: #94a3b8 !important;
        opacity: 0.65 !important;
        font-style: italic !important;
        font-size: 0.85rem !important;
    }
    .form-control:-ms-input-placeholder,
    textarea:-ms-input-placeholder {
        color: #94a3b8 !important;
        opacity: 0.65 !important;
        font-style: italic !important;
    }
    .form-control::-ms-input-placeholder,
    textarea::-ms-input-placeholder {
        color: #94a3b8 !important;
        opacity: 0.65 !important;
        font-style: italic !important;
    }
</style>
<div class="container py-4 py-lg-5">

    <!-- 1. HEADER STEPPER CARD -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
        <!-- Top Row Meta Info -->
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between pb-3 mb-4 border-bottom border-light-subtle gap-2">
            <div>
                <h5 class="fw-bold text-navy mb-1" style="font-size: 1.15rem; letter-spacing: -0.3px;">Pendaftaran Kemitraan DOKEMAS</h5>
                <p class="text-muted small mb-0">Portal resmi onboarding pengelola destinasi wisata & penginapan Kabupaten Banyumas</p>
            </div>
            <div>
                <span class="badge bg-success bg-opacity-10 text-success fw-semibold border border-success-subtle rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2" id="stepperProgressBadge" style="font-size: 0.82rem;">
                    <span class="rounded-circle bg-success d-inline-block" style="width: 7px; height: 7px;"></span>
                    <span id="stepperProgressText">
                        @if(($step ?? 1) == 1)
                            Langkah 1 dari 4: 25% Selesai
                        @elseif(($step ?? 1) == 2)
                            Langkah 2 dari 4: 50% Selesai
                        @elseif(($step ?? 1) == 3)
                            Langkah 3 dari 4: 75% Selesai
                        @else
                            Langkah 4 dari 4: 100% Siap Dikirim
                        @endif
                    </span>
                </span>
            </div>
        </div>

        <!-- Stepper Progress Bar -->
        <div class="row g-3 align-items-center" id="stepperNavRow">
            <!-- Step 1 -->
            <div class="col-6 col-lg-3" onclick="goToStep(1)" style="cursor: pointer;" title="Klik untuk ke Langkah 1">
                <div class="d-flex align-items-center gap-3">
                    <div class="step-circle {{ ($step ?? 1) == 1 ? 'active' : 'completed' }} flex-shrink-0" id="stepIndicatorCircle1">
                        @if(($step ?? 1) == 1)
                            1
                        @else
                            <i class="bi bi-check-lg fs-5"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1 min-w-0" id="stepIndicatorLabel1">
                        <span class="text-success fw-semibold d-block" style="font-size: 0.72rem;">Langkah 1</span>
                        <strong class="d-block text-navy text-truncate" style="font-size: 0.88rem;">Informasi Akun</strong>
                        <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">Data kontak & PIC</small>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="col-6 col-lg-3" onclick="goToStep(2)" style="cursor: pointer;" title="Klik untuk ke Langkah 2">
                <div class="d-flex align-items-center gap-3">
                    <div class="step-circle {{ ($step ?? 1) == 2 ? 'active' : (($step ?? 1) > 2 ? 'completed' : 'inactive') }} flex-shrink-0" id="stepIndicatorCircle2">
                        @if(($step ?? 1) > 2)
                            <i class="bi bi-check-lg fs-5"></i>
                        @else
                            2
                        @endif
                    </div>
                    <div class="flex-grow-1 min-w-0" id="stepIndicatorLabel2">
                        <span class="{{ ($step ?? 1) >= 2 ? 'text-success fw-semibold' : 'text-muted' }} d-block" style="font-size: 0.72rem;">Langkah 2</span>
                        <strong class="d-block text-navy text-truncate" style="font-size: 0.88rem;">Profil Destinasi</strong>
                        <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">Lokasi & fasilitas</small>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="col-6 col-lg-3" onclick="goToStep(3)" style="cursor: pointer;" title="Klik untuk ke Langkah 3">
                <div class="d-flex align-items-center gap-3">
                    <div class="step-circle {{ ($step ?? 1) == 3 ? 'active' : (($step ?? 1) > 3 ? 'completed' : 'inactive') }} flex-shrink-0" id="stepIndicatorCircle3">
                        @if(($step ?? 1) > 3)
                            <i class="bi bi-check-lg fs-5"></i>
                        @else
                            3
                        @endif
                    </div>
                    <div class="flex-grow-1 min-w-0" id="stepIndicatorLabel3">
                        <span class="{{ ($step ?? 1) >= 3 ? 'text-success fw-semibold' : 'text-muted' }} d-block" style="font-size: 0.72rem;">Langkah 3</span>
                        <strong class="d-block text-navy text-truncate" style="font-size: 0.88rem;">Dokumen Legalitas</strong>
                        <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">NIB OSS & izin</small>
                    </div>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="col-6 col-lg-3" onclick="goToStep(4)" style="cursor: pointer;" title="Klik untuk ke Langkah 4">
                <div class="d-flex align-items-center gap-3">
                    <div class="step-circle {{ ($step ?? 1) == 4 ? 'active' : 'inactive' }} flex-shrink-0" id="stepIndicatorCircle4">
                        4
                    </div>
                    <div class="flex-grow-1 min-w-0" id="stepIndicatorLabel4">
                        <span class="{{ ($step ?? 1) == 4 ? 'text-success fw-semibold' : 'text-muted' }} d-block" style="font-size: 0.72rem;">Langkah 4</span>
                        <strong class="d-block text-navy text-truncate" style="font-size: 0.88rem;">Review & Kirim</strong>
                        <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">Konfirmasi akhir</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MAIN CONTENT (2 COLUMNS) -->
    <div class="row g-4">

        <!-- LEFT SIDEBAR -->
        <div class="col-lg-4 col-xl-4">
            
            <!-- Banner & Info Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                <!-- Image Header with Overlay -->
                <div class="position-relative" style="height: 190px;">
                    <img src="{{ asset('images/gunung-selamet.jpg') }}" alt="Gunung Slamet Banyumas" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-between p-3" style="background: linear-gradient(180deg, rgba(13,35,58,0.3) 0%, rgba(11,27,42,0.85) 100%);">
                        <div>
                            <span class="badge bg-black bg-opacity-60 text-white text-uppercase px-2 py-1 fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                BANYUMAS HOSPITALITY
                            </span>
                        </div>
                        <div>
                            <h5 class="text-white fw-bold mb-0 lh-sm" style="font-size: 1.18rem;">
                                Terhubung ke 120.000+ Wisatawan Aktif
                            </h5>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-4">
                    <p class="text-secondary small mb-3" style="line-height: 1.6;">
                        Pendaftaran tempat Anda langsung masuk ke direktori resmi portal pariwisata terpadu <strong class="text-navy">DOKEMAS</strong> dan kalender event tahunan Kabupaten Banyumas.
                    </p>

                    <!-- Info Box 1: Jaminan Verifikasi Resmi -->
                    <div class="p-3 rounded-3 mb-3 border border-light-subtle bg-light">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-shield-check text-navy fs-5 mt-n1"></i>
                            <div>
                                <strong class="text-navy d-block small mb-1">Jaminan Verifikasi Resmi</strong>
                                <p class="text-muted mb-0" style="font-size: 0.75rem; line-height: 1.45;">
                                    Tim kurasi Dinporabudpar memastikan kelayakan fasilitas dan membantu pembuatan QR Statis resmi destinasi.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Info Box 2: Tips Dinamis Berdasarkan Langkah -->
                    <div class="p-3 rounded-3 border border-success-subtle bg-success bg-opacity-10" id="sidebarTipsContainer">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-lightbulb text-success fs-5 mt-n1"></i>
                            <div id="sidebarTipsContent">
                                @if(($step ?? 1) == 1)
                                    <strong class="text-success d-block small mb-1">Tips Langkah 1:</strong>
                                    <p class="text-secondary mb-0" style="font-size: 0.75rem; line-height: 1.45;">
                                        Pastikan data penanggung jawab sesuai KTP dan nomor WhatsApp aktif untuk koordinasi kemitraan resmi.
                                    </p>
                                @elseif(($step ?? 1) == 2)
                                    <strong class="text-success d-block small mb-1">Tips Pengisian:</strong>
                                    <p class="text-secondary mb-0" style="font-size: 0.75rem; line-height: 1.45;">
                                        Unggah foto berformat horizontal (landscape) agar tampil proporsional pada katalog kartu aplikasi wisatawan.
                                    </p>
                                @elseif(($step ?? 1) == 3)
                                    <strong class="text-success d-block small mb-1">Tips Legalitas & Dokumen:</strong>
                                    <p class="text-secondary mb-0" style="font-size: 0.75rem; line-height: 1.45;">
                                        Pastikan berkas scan NIB OSS, KTP, dan surat rekomendasi/izin terbaca jelas untuk mempermudah validasi kurator Dinporabudpar.
                                    </p>
                                @else
                                    <strong class="text-success d-block small mb-1">Tips Review & Kirim:</strong>
                                    <p class="text-secondary mb-0" style="font-size: 0.75rem; line-height: 1.45;">
                                        Periksa kembali seluruh informasi formulir sebelum dikirim. Tim Dinporabudpar akan memverifikasi berkas dalam 1x24 jam kerja.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Operator WhatsApp CTA Card -->
            <div class="p-3 rounded-4 shadow-sm bg-navy-main text-white d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="bi bi-headset fs-5 text-white"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-white small">Butuh Bantuan Operator?</div>
                        <small class="text-white-50 d-block" style="font-size: 0.72rem;">WhatsApp Respon Cepat (08:00 - 16:00)</small>
                    </div>
                </div>
                <a href="https://wa.me/6281390904421" target="_blank" class="btn btn-green rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 36px; height: 36px;">
                    <i class="bi bi-arrow-right text-white"></i>
                </a>
            </div>

        </div>

        <!-- RIGHT MAIN FORM -->
        <div class="col-lg-8 col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <form action="{{ route('mitra.store') }}" method="POST" enctype="multipart/form-data" id="formOnboardingMitra" autocomplete="off">
                    @csrf

                    <!-- ============================================================== -->
                    <!-- KONTEN LANGKAH 1: INFORMASI AKUN & KONTAK RESMI PENGELOLA -->
                    <!-- ============================================================== -->
                    <div id="step1Container" style="{{ ($step ?? 1) == 1 ? 'display: block;' : 'display: none;' }}">
                        
                        <!-- Header Seksi 01 -->
                        <div class="mb-4 pb-2 border-bottom">
                            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-person-badge text-success"></i> Data Penanggung Jawab
                            </h5>
                            <p class="text-muted small mb-0">Informasi identitas pengelola resmi destinasi untuk keperluan administrasi kemitraan.</p>
                        </div>

                        <!-- Nama Lengkap & NIK KTP -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold text-navy small mb-0">Nama Lengkap Penanggung Jawab <span class="text-danger">*</span></label>
                                </div>
                                <input type="text" class="form-control rounded-3" name="owner_name" id="ownerNameInput" placeholder="Contoh: Rizko Afryan Santoso" required style="font-size: 0.88rem;">
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Sesuai dengan nama pada identitas KTP resmi</small>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold text-navy small mb-0">Nomor Induk Kependudukan (NIK KTP) <span class="text-danger">*</span></label>
                                </div>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.88rem;"><i class="bi bi-person-vcard"></i></span>
                                    <input type="text" class="form-control border-start-0" name="owner_nik" id="ownerNikInput" placeholder="Contoh: 3302xxxxxxxxxxxx (16 Digit)" maxlength="16" required style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Untuk verifikasi izin berusaha dan perlindungan kemitraan</small>
                            </div>
                        </div>

                        <!-- Bentuk Entitas & Nama Komunitas/Lembaga -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Bentuk Entitas Pengelola <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3" name="entity_type" id="entityTypeSelect" onchange="syncReviewData()" required style="font-size: 0.88rem;">
                                    <option value="perorangan" selected>Perorangan / Pemilik Usaha Pribadi</option>
                                    <option value="pokdarwis">Kelompok Sadar Wisata (POKDARWIS)</option>
                                    <option value="bumdes">BUMDes / Pengelola Desa Wisata</option>
                                    <option value="badan_usaha">Badan Usaha (PT / CV / Koperasi / Yayasan)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Jabatan dalam Pengelolaan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control rounded-3" name="owner_position" id="ownerPositionInput" oninput="syncReviewData()" placeholder="Contoh: Pemilik Usaha / Ketua POKDARWIS" required style="font-size: 0.88rem;">
                            </div>
                        </div>

                        <!-- Header Seksi 02 -->
                        <div class="mb-4 pb-2 border-bottom pt-3">
                            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-shield-lock text-success"></i> Kontak Resmi & Keamanan Akun
                            </h5>
                            <p class="text-muted small mb-0">Nomor WhatsApp dan kata sandi untuk login portal dashboard mitra.</p>
                        </div>

                        <!-- Kontak Pengelola & Email Resmi -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Nomor WhatsApp Pengelola (Nomor Utama) <span class="text-danger">*</span></label>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0 fw-semibold" style="font-size: 0.85rem;">+62</span>
                                    <input type="text" class="form-control border-start-0" id="step1PhoneInput" name="owner_phone" oninput="syncReviewData()" placeholder="Contoh: 813-9090-4421" required style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Nomor WhatsApp aktif pengelola untuk koordinasi dan konfirmasi kemitraan</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Alamat Email Resmi <span class="text-danger">*</span></label>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.88rem;"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control border-start-0" name="owner_email" id="ownerEmailInput" oninput="syncReviewData()" placeholder="Contoh: nama@pengelola.com" required style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Untuk pengiriman laporan kunjungan dan akses portal mitra</small>
                            </div>
                        </div>

                        <!-- Kata Sandi Portal Mitra & Konfirmasi Sandi -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Buat Kata Sandi Portal Mitra <span class="text-danger">*</span></label>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.88rem;"><i class="bi bi-key"></i></span>
                                    <input type="password" class="form-control border-start-0 border-end-0" id="portalPassword" name="password" placeholder="Minimal 8 karakter kombinasi huruf & angka" autocomplete="new-password" required style="font-size: 0.88rem;">
                                    <button type="button" class="btn btn-light border border-start-0 text-muted" onclick="togglePasswordVisibility()">
                                        <i class="bi bi-eye" id="passwordEyeIcon"></i>
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Gunakan minimal 8 karakter kombinasi huruf dan angka</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.88rem;"><i class="bi bi-shield-check"></i></span>
                                    <input type="password" class="form-control border-start-0" id="portalPasswordConfirm" name="password_confirmation" placeholder="Ulangi kata sandi di atas" autocomplete="new-password" required style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Pastikan kata sandi sama untuk keamanan login portal</small>
                            </div>
                        </div>

                        <!-- Pernyataan / Checkbox Persetujuan -->
                        <div class="p-3 rounded-3 bg-light border border-light-subtle mb-5">
                            <div class="form-check d-flex align-items-start gap-2">
                                <input class="form-check-input mt-1 flex-shrink-0" type="checkbox" id="checkAgreeTerms" checked required>
                                <label class="form-check-label small text-secondary" for="checkAgreeTerms" style="font-size: 0.8rem; line-height: 1.5;">
                                    Saya menyatakan bahwa data penanggung jawab dan nomor kontak yang dimasukkan adalah benar, sah, dan bersedia mengikuti regulasi pariwisata Pemerintah Kabupaten Banyumas.
                                </label>
                            </div>
                        </div>

                        <!-- Tombol Aksi Langkah 1 -->
                        <div class="pt-4 border-top border-light-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold small w-100 w-sm-auto text-decoration-none">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>
                            <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-end">
                                <button type="button" class="btn btn-outline-danger border-0 rounded-pill px-3 py-2 fw-semibold small" onclick="resetFormDraft()" title="Kosongkan seluruh isian formulir">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Kosongkan Formulir
                                </button>
                                <button type="button" class="btn btn-light border border-slate-200 rounded-pill px-4 py-2 fw-semibold text-secondary small" onclick="saveDraft(true)">
                                    <i class="bi bi-bookmark me-1"></i> Simpan Draf
                                </button>
                                <button type="button" class="btn btn-green rounded-pill px-4 py-2 fw-bold text-white small shadow-sm" onclick="goToStep(2)">
                                    Lanjutkan ke Langkah 2 <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- ============================================================== -->
                    <!-- KONTEN LANGKAH 2: DETAIL TEMPAT & FASILITAS                    -->
                    <!-- ============================================================== -->
                    <div id="step2Container" style="{{ ($step ?? 1) == 2 ? 'display: block;' : 'display: none;' }}">
                        
                        <!-- ============================================== -->
                        <!-- SECTION 01: INFORMASI DASAR USAHA -->
                        <!-- ============================================== -->
                        <div class="mb-4 pb-2 border-bottom">
                            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-building text-success"></i> Profil & Kategori Usaha
                            </h5>
                            <p class="text-muted small mb-0">Informasi nama tempat, kategori wisata, dan jam operasional kunjungan.</p>
                        </div>

                        <!-- Nama Destinasi -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label fw-bold text-navy small mb-0">Nama Destinasi / Tempat Usaha <span class="text-danger">*</span></label>
                                <span class="text-muted" style="font-size: 0.75rem;">Sesuai plang atau izin resmi</span>
                            </div>
                            <input type="text" class="form-control rounded-3" name="name" id="destNameInput" placeholder="Contoh: Hutan Pinus Limpakuwus Baturraden" required style="font-size: 0.88rem;" oninput="syncReviewData()">
                        </div>

                        <!-- Kategori & Kisaran Harga -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Jenis Usaha / Kategori <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3" name="category_id" id="categorySelect" onchange="syncReviewData()" required style="font-size: 0.88rem;">
                                    <option value="" disabled selected>Pilih Kategori Utama...</option>
                                    @if(isset($categories) && count($categories) > 0)
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id ?? $cat->slug }}">
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="alam">Wisata Alam & Pegunungan</option>
                                        <option value="keluarga">Wisata Keluarga & Rekreasi</option>
                                        <option value="penginapan">Penginapan, Villa & Homestay</option>
                                        <option value="kuliner">Kuliner & Kafe Tradisional</option>
                                        <option value="budaya">Wisata Budaya & Sejarah</option>
                                        <option value="edukasi">Wisata Edukasi & Agro</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Kisaran Harga Tiket / Sewa <span class="text-danger">*</span></label>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0 fw-semibold" style="font-size: 0.88rem;">Rp</span>
                                    <input type="text" class="form-control border-start-0" name="price_range" id="priceRangeInput" oninput="syncReviewData()" placeholder="Contoh: 15.000 / orang atau 450.000 / kamar" style="font-size: 0.88rem;">
                                </div>
                            </div>
                        </div>

                        <!-- Jam Operasional & 24 Jam -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label fw-bold text-navy small mb-0">Jam Operasional Kunjungan <span class="text-danger">*</span></label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="check24Hours" name="is_24_hours" value="1" onchange="toggle24Hours(this)">
                                    <label class="form-check-label text-success fw-semibold small" for="check24Hours" style="font-size: 0.8rem;">Buka 24 Jam Nonstop</label>
                                </div>
                            </div>
                            <input type="text" id="inputJamOperasional" class="form-control rounded-3" name="open_hours" placeholder="Contoh: 08:00 - 17:00 WIB (Setiap Hari)" required style="font-size: 0.88rem;">
                            <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Waktu operasional destinasi wisata bagi pengunjung</small>
                        </div>

                        <!-- ============================================== -->
                        <!-- SECTION 02: LOKASI & KONTAK PENGELOLA -->
                        <!-- ============================================== -->
                        <div class="mb-4 pb-2 border-bottom pt-3">
                            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-geo-alt text-success"></i> Lokasi & Kontak Operasional
                            </h5>
                            <p class="text-muted small mb-0">Tautan titik Google Maps, koordinat GPS, dan petunjuk rute wisatawan.</p>
                        </div>

                        <!-- Kecamatan & Link Maps -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label class="form-label fw-bold text-navy small mb-2">Kecamatan di Kab. Banyumas <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3" name="subdistrict" id="inputSubdistrict" required style="font-size: 0.88rem;">
                                    <option value="" disabled selected>Pilih Kecamatan...</option>
                                    <option value="Baturraden">Baturraden</option>
                                    <option value="Purwokerto Timur">Purwokerto Timur</option>
                                    <option value="Purwokerto Barat">Purwokerto Barat</option>
                                    <option value="Purwokerto Selatan">Purwokerto Selatan</option>
                                    <option value="Purwokerto Utara">Purwokerto Utara</option>
                                    <option value="Cilongok">Cilongok</option>
                                    <option value="Kedungbanteng">Kedungbanteng</option>
                                    <option value="Sumbang">Sumbang</option>
                                    <option value="Karanglewas">Karanglewas</option>
                                    <option value="Sokaraja">Sokaraja</option>
                                    <option value="Ajibarang">Ajibarang</option>
                                    <option value="Wangon">Wangon</option>
                                    <option value="Banyumas">Banyumas</option>
                                </select>
                            </div>
                            <div class="col-md-7">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold text-navy small mb-0">Tautan / Link Google Maps <span class="text-danger">*</span></label>
                                    <a href="https://maps.google.com" target="_blank" class="text-success text-decoration-none small fw-semibold">
                                        Buka Maps <i class="bi bi-box-arrow-up-right" style="font-size: 0.75rem;"></i>
                                    </a>
                                </div>
                                <div class="input-group rounded-3 mb-1">
                                    <span class="input-group-text bg-light border-end-0 text-success" style="font-size: 0.88rem;">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </span>
                                    <input type="url" class="form-control border-start-0" id="inputMapsUrl" name="maps_link" placeholder="Contoh: https://maps.app.goo.gl/..." required style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.73rem;">Buka Google Maps lalu salin tautan lokasi destinasi Anda</small>
                            </div>
                        </div>

                        <!-- Titik Koordinat GPS (Latitude & Longitude) -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-1">Titik Koordinat GPS Latitude</label>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.85rem;"><i class="bi bi-compass"></i></span>
                                    <input type="number" step="any" class="form-control border-start-0" id="inputLatitude" name="latitude" placeholder="Contoh: -7.316667" style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Format desimal GPS lintang selatan (opsional)</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-1">Titik Koordinat GPS Longitude</label>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.85rem;"><i class="bi bi-compass"></i></span>
                                    <input type="number" step="any" class="form-control border-start-0" id="inputLongitude" name="longitude" placeholder="Contoh: 109.233333" style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Format desimal GPS bujur timur (opsional)</small>
                            </div>
                        </div>

                        <!-- Alamat Lengkap & Panduan Akses Rute -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-navy small mb-2">Alamat Lengkap Lokasi <span class="text-danger">*</span></label>
                            <textarea class="form-control rounded-3" id="inputAddressFull" name="address_full" rows="2" required placeholder="Contoh: Jl. Raya Baturraden Timur KM 12, Karangsalam, Baturraden" style="font-size: 0.88rem;"></textarea>
                            <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Alamat fisik resmi tempat wisata/penginapan</small>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label fw-bold text-navy small mb-0">Panduan Akses & Kondisi Rute Jalan</label>
                                <span class="text-muted" style="font-size: 0.73rem;">Opsional</span>
                            </div>
                            <textarea class="form-control rounded-3" id="inputAccessDirections" name="access_directions" rows="2" placeholder="Contoh: Masuk gapura sebelah barat 100 meter, jalan beraspal halus dan muat papasan dua bus besar." style="font-size: 0.88rem;"></textarea>
                            <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Petunjuk rute kendaraan wisatawan (lebar jalan, papasan dua mobil, muatan bus besar)</small>
                        </div>

                        <!-- Kontak Layanan CS Resmi & Telepon Kantor -->
                        <div class="row g-3 mb-5">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold text-navy small mb-0">Nomor WhatsApp CS Resmi Destinasi <span class="text-danger">*</span></label>
                                    <button type="button" class="btn btn-link p-0 text-success text-decoration-none fw-semibold" style="font-size: 0.72rem;" onclick="copyOwnerPhoneToCs()">
                                        <i class="bi bi-copy me-1"></i> Salin Kontak PIC
                                    </button>
                                </div>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0 fw-semibold" style="font-size: 0.88rem;">+62</span>
                                    <input type="text" class="form-control border-start-0" id="inputCsPhone" name="cs_phone" placeholder="Contoh: 813-9090-4421" required style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Nomor WhatsApp publik yang tampil di aplikasi wisatawan</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Nomor Telepon Kantor / Loket (Opsional)</label>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.88rem;"><i class="bi bi-telephone"></i></span>
                                    <input type="text" class="form-control border-start-0" id="inputOfficePhone" name="phone" placeholder="Contoh: (0281) 681234 atau 0812..." style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Nomor telepon kantor / landline pengelola destinasi</small>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- SECTION 03: FOTO SAMPUL & GALERI DESTINASI -->
                        <!-- ============================================== -->
                        <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom pt-3">
                            <div>
                                <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                    <i class="bi bi-images text-success"></i> Foto Sampul & Galeri Destinasi
                                </h5>
                                <p class="text-muted small mb-0">Unggah foto berkualitas tinggi untuk tampilan katalog wisatawan.</p>
                            </div>
                            <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small" id="badgePhotoCount">Minimal 3 Foto</span>
                        </div>

                        <!-- Drag & Drop Upload Zone -->
                        <div class="upload-dropzone p-4 p-md-5 text-center mb-4 position-relative" id="dropzoneFoto" style="cursor: pointer;">
                            <input type="file" id="inputUploadFoto" name="photos[]" class="d-none" multiple accept="image/png, image/jpeg, image/webp">
                            
                            <div class="bg-white rounded-circle shadow-sm mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 58px; height: 58px;">
                                <i class="bi bi-cloud-arrow-up text-success fs-3"></i>
                            </div>
                            
                            <p class="text-navy fw-semibold mb-1 fs-6">
                                Tarik & letakkan foto di sini, atau <button type="button" class="btn btn-link p-0 text-success text-decoration-underline fw-bold border-0 bg-transparent align-baseline" onclick="document.getElementById('inputUploadFoto').click();">Klik untuk Memilih Berkas</button>
                            </p>
                            <p class="text-muted small mb-3">
                                Format JPG, PNG, atau WEBP maks 10MB per foto. Foto pertama otomatis dijadikan foto sampul utama.
                            </p>

                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <span class="badge bg-white text-secondary border border-light-subtle rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.72rem;">
                                    Resolusi Rekomendasi: 1920&times;1080px
                                </span>
                                <span class="badge bg-white text-secondary border border-light-subtle rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.72rem;">
                                    Bebas Watermark Promosi Luar
                                </span>
                            </div>
                        </div>

                        <!-- Uploaded Photos List -->
                        <div class="mb-5">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="text-uppercase text-muted fw-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                                    FOTO YANG BERHASIL DITAMBAHKAN (<span id="countPhotosNum">0</span> FOTO)
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1" onclick="document.getElementById('inputUploadFoto').click();">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Foto
                                </button>
                            </div>

                            <div class="row g-3" id="uploadedPhotosContainer">
                                <div class="col-12" id="emptyPhotosPlaceholder">
                                    <div class="p-4 text-center border border-dashed rounded-3 bg-light text-muted">
                                        <i class="bi bi-image text-secondary fs-3 d-block mb-1"></i>
                                        <span class="small d-block">Belum ada foto yang dipilih. Silakan klik atau tarik berkas foto ke area di atas.</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- SECTION 04: KELENGKAPAN FASILITAS WISATA -->
                        <!-- ============================================== -->
                        <div class="mb-3 pb-2 border-bottom pt-3">
                            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-grid text-success"></i> Kelengkapan Fasilitas Destinasi
                            </h5>
                            <p class="text-muted small mb-0">Pilih fasilitas yang tersedia untuk membantu penyaringan fitur pencarian wisatawan.</p>
                        </div>

                        <!-- Interactive Facility Chips Grid (8 Fasilitas Resmi Dinporabudpar) -->
                        <div class="d-flex flex-wrap gap-2 mb-5">
                            <!-- 1. Parkir Luas (Checked) -->
                            <div>
                                <input type="checkbox" id="fac1" class="d-none facility-toggle-input" name="facilities[]" value="Parkir" checked>
                                <label for="fac1" class="facility-toggle-label">
                                    <i class="bi bi-p-circle-fill"></i> Parkir Luas & Bus
                                </label>
                            </div>

                            <!-- 2. Toilet Bersih (Checked) -->
                            <div>
                                <input type="checkbox" id="fac2" class="d-none facility-toggle-input" name="facilities[]" value="Toilet" checked>
                                <label for="fac2" class="facility-toggle-label">
                                    <i class="bi bi-droplet-fill"></i> Toilet Bersih
                                </label>
                            </div>

                            <!-- 3. Mushola Bersih (Checked) -->
                            <div>
                                <input type="checkbox" id="fac3" class="d-none facility-toggle-input" name="facilities[]" value="Musholla" checked>
                                <label for="fac3" class="facility-toggle-label">
                                    <i class="bi bi-moon-stars-fill"></i> Mushola
                                </label>
                            </div>

                            <!-- 4. Warung Makan & Kafe (Checked) -->
                            <div>
                                <input type="checkbox" id="fac4" class="d-none facility-toggle-input" name="facilities[]" value="Warung Makan" checked>
                                <label for="fac4" class="facility-toggle-label">
                                    <i class="bi bi-cup-hot-fill"></i> Warung Makan & Kafe
                                </label>
                            </div>

                            <!-- 5. Spot Foto & Selfie (Checked) -->
                            <div>
                                <input type="checkbox" id="fac5" class="d-none facility-toggle-input" name="facilities[]" value="Spot Foto" checked>
                                <label for="fac5" class="facility-toggle-label">
                                    <i class="bi bi-camera-fill"></i> Spot Foto & Selfie
                                </label>
                            </div>

                            <!-- 6. Area Bermain Anak (Unchecked) -->
                            <div>
                                <input type="checkbox" id="fac6" class="d-none facility-toggle-input" name="facilities[]" value="Area Bermain">
                                <label for="fac6" class="facility-toggle-label">
                                    <i class="bi bi-balloon-fill"></i> Area Bermain Anak
                                </label>
                            </div>

                            <!-- 7. Penginapan / Homestay (Unchecked) -->
                            <div>
                                <input type="checkbox" id="fac7" class="d-none facility-toggle-input" name="facilities[]" value="Penginapan">
                                <label for="fac7" class="facility-toggle-label">
                                    <i class="bi bi-houses-fill"></i> Penginapan / Homestay
                                </label>
                            </div>

                            <!-- 8. Akses WiFi Gratis (Checked) -->
                            <div>
                                <input type="checkbox" id="fac8" class="d-none facility-toggle-input" name="facilities[]" value="Wifi" checked>
                                <label for="fac8" class="facility-toggle-label">
                                    <i class="bi bi-wifi"></i> Akses WiFi Gratis
                                </label>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- BOTTOM ACTIONS (NAVIGATION & SUBMIT) -->
                        <!-- ============================================== -->
                        <div class="pt-4 border-top border-light-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold small w-100 w-sm-auto" onclick="goToStep(1)">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </button>
                            <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-end">
                                <button type="button" class="btn btn-light border border-slate-200 rounded-pill px-4 py-2 fw-semibold text-secondary small" onclick="saveDraft(true)">
                                    <i class="bi bi-bookmark me-1"></i> Simpan Draf
                                </button>
                                <button type="button" class="btn btn-green rounded-pill px-4 py-2 fw-bold text-white small shadow-sm" onclick="goToStep(3)">
                                    Lanjutkan ke Langkah 3 <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- ============================================================== -->
                    <!-- KONTEN LANGKAH 3: UPLOAD LEGALITAS & DOKUMEN PERIZINAN        -->
                    <!-- ============================================================== -->
                    <div id="step3Container" style="{{ ($step ?? 1) == 3 ? 'display: block;' : 'display: none;' }}">

                        <!-- ============================================== -->
                        <!-- SECTION 01: LEGALITAS & PERIZINAN BERUSAHA -->
                        <!-- ============================================== -->
                        <div class="mb-4 pb-2 border-bottom">
                            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-file-earmark-check text-success"></i> Legalitas & Perizinan Berusaha
                            </h5>
                            <p class="text-muted small mb-0">Nomor izin berusaha OSS-RBA dan status legalitas pengelolaan lahan destinasi.</p>
                        </div>

                        <!-- NIB & NPWP -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold text-navy small mb-0">Nomor Induk Berusaha (NIB OSS RBA) <span class="text-danger">*</span></label>
                                    <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2 py-1" style="font-size: 0.68rem;">
                                        <i class="bi bi-patch-check-fill me-1"></i> Terkoneksi OSS
                                    </span>
                                </div>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.88rem;"><i class="bi bi-file-earmark-check"></i></span>
                                    <input type="text" class="form-control border-start-0" id="step3NibInput" name="business_nib" placeholder="Contoh: 1289000451234 (13 Digit NIB)" maxlength="13" required style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Nomor legalitas resmi dari sistem OSS Kementerian Investasi / BKPM</small>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold text-navy small mb-0">Nomor Pokok Wajib Pajak (NPWP) <span class="text-danger">*</span></label>
                                </div>
                                <div class="input-group rounded-3">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.88rem;"><i class="bi bi-credit-card-2-front"></i></span>
                                    <input type="text" class="form-control border-start-0" id="step3NpwpInput" name="business_npwp" placeholder="Contoh: 08.123.456.7-521.000 (16 Digit)" required style="font-size: 0.88rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">NPWP badan usaha, koperasi, yayasan, atau penanggung jawab</small>
                            </div>
                        </div>

                        <!-- Izin Lingkungan & Status Lahan -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Izin Lingkungan / Surat Rekomendasi <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3" id="step3IzinSelect" name="env_permit" required style="font-size: 0.88rem;">
                                    <option value="SPPL (Surat Pernyataan Pengelolaan Lingkungan)" selected>SPPL (Surat Pernyataan Pengelolaan Lingkungan)</option>
                                    <option value="UKL-UPL (Upaya Pengelolaan & Pemantauan)">UKL-UPL (Upaya Pengelolaan & Pemantauan)</option>
                                    <option value="Surat Rekomendasi POKDARWIS & Desa">Surat Keputusan / Rekomendasi POKDARWIS Desa</option>
                                    <option value="AMDAL (Analisis Mengenai Dampak Lingkungan)">AMDAL (Analisis Mengenai Dampak Lingkungan)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy small mb-2">Status Hak Pengelolaan / Lahan <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3" id="step3LahanSelect" name="land_status" required style="font-size: 0.88rem;">
                                    <option value="Kerjasama Perhutani (PKS KPH)" selected>Kerjasama Perhutani (PKS KPH Banyumas Timur/Barat)</option>
                                    <option value="Milik Sendiri (SHM / SHGB)">Milik Sendiri (Sertifikat SHM / SHGB)</option>
                                    <option value="Tanah Kas Desa / Bengkok">Tanah Kas Desa / Bengkok (Izin Pemdes)</option>
                                    <option value="Perjanjian Sewa / Kontrak Usaha">Perjanjian Sewa / Kontrak Usaha</option>
                                </select>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- SECTION 02: UNGGAH BERKAS DOKUMEN RESMI -->
                        <!-- ============================================== -->
                        <div class="mb-3 pb-2 border-bottom pt-3">
                            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-file-earmark-arrow-up text-success"></i> Berkas Dokumen Persyaratan
                            </h5>
                            <p class="text-muted small mb-0">Unggah berkas untuk proses verifikasi kurasi oleh Dinporabudpar Banyumas.</p>
                        </div>

                        <p class="text-secondary small mb-3">
                            Unggah berkas resmi beresolusi jelas untuk proses kurasi verifikasi oleh Dinporabudpar Banyumas (Maksimal 10MB per berkas):
                        </p>

                        <!-- Uploaded Documents Cards (Sesuai Kolom Backend: file_nib & file_supporting) -->
                        <div class="row g-3 mb-5">
                            <!-- 1. Berkas NIB OSS (file_nib) -->
                            <div class="col-md-6">
                                <div class="card border border-light-subtle rounded-4 p-3 h-100 bg-white">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark-pdf text-danger fs-4"></i>
                                            <strong class="text-navy small">Scan NIB OSS-RBA <span class="text-danger">*</span></strong>
                                        </div>
                                        <span class="badge bg-danger bg-opacity-10 text-danger fw-bold" style="font-size: 0.65rem;">WAJIB</span>
                                    </div>
                                    <p class="text-muted small mb-3" style="font-size: 0.73rem;">Dokumen NIB OSS resmi izin berusaha (PDF, JPG, atau PNG)</p>
                                    
                                    <div class="upload-dropzone p-3 text-center rounded-3 position-relative" id="dropzoneNib" style="cursor: pointer;" onclick="document.getElementById('inputUploadNib').click();">
                                        <input type="file" id="inputUploadNib" name="file_nib" class="d-none" accept=".pdf, image/png, image/jpeg" onchange="handleNibFile(this)">
                                        <div id="nibFilePlaceholder">
                                            <i class="bi bi-cloud-arrow-up text-danger fs-3 mb-1 d-block"></i>
                                            <span class="text-navy fw-semibold small d-block" style="font-size: 0.82rem;">Klik untuk Pilih Berkas NIB</span>
                                            <span class="text-muted d-block" style="font-size: 0.7rem;">PDF / JPG / PNG (Maks 10MB)</span>
                                        </div>
                                        <div id="nibFileInfo" class="d-none text-start p-2 rounded-2 bg-light border border-light-subtle">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center gap-2 min-w-0">
                                                    <i class="bi bi-file-earmark-check-fill text-success fs-5"></i>
                                                    <div class="min-w-0">
                                                        <strong class="text-navy small d-block text-truncate" id="nibFileName">dokumen.pdf</strong>
                                                        <span class="text-muted small" style="font-size: 0.7rem;" id="nibFileSize">1.2 MB</span>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" onclick="clearNibFile(event)" title="Hapus berkas"><i class="bi bi-x-circle-fill"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Dokumen Izin Pendukung / PKS (file_supporting) -->
                            <div class="col-md-6">
                                <div class="card border border-light-subtle rounded-4 p-3 h-100 bg-white">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark-text text-primary fs-4"></i>
                                            <strong class="text-navy small">Dokumen Izin / PKS Lahan</strong>
                                        </div>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary fw-bold" style="font-size: 0.65rem;">PENDUKUNG</span>
                                    </div>
                                    <p class="text-muted small mb-3" style="font-size: 0.73rem;">Surat izin kerjasama Perhutani, SK Desa, atau SPPL (PDF/JPG/PNG)</p>
                                    
                                    <div class="upload-dropzone p-3 text-center rounded-3 position-relative" id="dropzoneSupporting" style="cursor: pointer;" onclick="document.getElementById('inputUploadSupporting').click();">
                                        <input type="file" id="inputUploadSupporting" name="file_supporting" class="d-none" accept=".pdf, image/png, image/jpeg" onchange="handleSupportingFile(this)">
                                        <div id="supportingFilePlaceholder">
                                            <i class="bi bi-cloud-arrow-up text-primary fs-3 mb-1 d-block"></i>
                                            <span class="text-navy fw-semibold small d-block" style="font-size: 0.82rem;">Klik untuk Pilih Berkas Pendukung</span>
                                            <span class="text-muted d-block" style="font-size: 0.7rem;">PDF / JPG / PNG (Maks 10MB)</span>
                                        </div>
                                        <div id="supportingFileInfo" class="d-none text-start p-2 rounded-2 bg-light border border-light-subtle">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center gap-2 min-w-0">
                                                    <i class="bi bi-file-earmark-check-fill text-primary fs-5"></i>
                                                    <div class="min-w-0">
                                                        <strong class="text-navy small d-block text-truncate" id="supportingFileName">dokumen.pdf</strong>
                                                        <span class="text-muted small" style="font-size: 0.7rem;" id="supportingFileSize">850 KB</span>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" onclick="clearSupportingFile(event)" title="Hapus berkas"><i class="bi bi-x-circle-fill"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- SECTION 03: REKENING VERIFIKASI USAHA & MITRA -->
                        <!-- ============================================== -->
                        <div class="mb-3 pb-2 border-bottom pt-3">
                            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-bank text-success"></i> Rekening Operasional & Verifikasi Usaha
                            </h5>
                            <p class="text-muted small mb-0">Rekening resmi pengelola untuk verifikasi keabsahan entitas usaha wisata Banyumas.</p>
                        </div>

                        <div class="p-3 rounded-3 bg-light border border-light-subtle mb-4">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-info-circle-fill text-success fs-5"></i>
                                <small class="text-secondary" style="font-size: 0.78rem; line-height: 1.5;">
                                    Data rekening bank diperlukan sebagai verifikasi identitas resmi badan usaha/pengelola destinasi guna koordinasi kemitraan promosi pariwisata Pemerintah Kabupaten Banyumas.
                                </small>
                            </div>
                        </div>

                        <!-- Row Bank, Nomor Rekening, Pemilik -->
                        <div class="row g-3 mb-5">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-navy small mb-2">Nama Bank Mitra <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3" id="step3BankSelect" name="bank_name" required style="font-size: 0.88rem;">
                                    <option value="Bank Jateng" selected>Bank Jateng (Rekomendasi Pemkab Banyumas)</option>
                                    <option value="BCA">BCA (Bank Central Asia)</option>
                                    <option value="BRI">BRI (Bank Rakyat Indonesia)</option>
                                    <option value="Bank Mandiri">Bank Mandiri</option>
                                    <option value="BNI">BNI (Bank Negara Indonesia)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-navy small mb-2">Nomor Rekening <span class="text-danger">*</span></label>
                                <input type="text" class="form-control rounded-3" id="step3RekeningNo" name="bank_account_number" placeholder="Contoh: 100239482819" required style="font-size: 0.88rem;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-navy small mb-2">Nama Pemilik Rekening <span class="text-danger">*</span></label>
                                <input type="text" class="form-control rounded-3" id="step3RekeningName" name="bank_account_holder" placeholder="Contoh: Sesuai nama di buku tabungan" required style="font-size: 0.88rem;">
                            </div>
                        </div>

                        <!-- Bottom Actions Langkah 3 -->
                        <div class="pt-4 border-top border-light-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold small w-100 w-sm-auto" onclick="goToStep(2)">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </button>
                            <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-end">
                                <button type="button" class="btn btn-light border border-slate-200 rounded-pill px-4 py-2 fw-semibold text-secondary small" onclick="saveDraft(true)">
                                    <i class="bi bi-bookmark me-1"></i> Simpan Draf
                                </button>
                                <button type="button" class="btn btn-green rounded-pill px-4 py-2 fw-bold text-white small shadow-sm" onclick="goToStep(4)">
                                    Lanjutkan ke Langkah 4 <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- ============================================================== -->
                    <!-- KONTEN LANGKAH 4: REVIEW & KONFIRMASI PENDAFTARAN             -->
                    <!-- ============================================================== -->
                    <div id="step4Container" style="{{ ($step ?? 1) == 4 ? 'display: block;' : 'display: none;' }}">

                        <!-- Banner Info Siap Kirim -->
                        <div class="alert alert-success d-flex align-items-start gap-3 rounded-4 p-3 mb-4 border-0 bg-success bg-opacity-10">
                            <i class="bi bi-patch-check-fill text-success fs-3 flex-shrink-0 mt-n1"></i>
                            <div>
                                <strong class="text-navy d-block mb-1" style="font-size: 0.95rem;">Langkah Terakhir: Tinjau & Konfirmasi Pendaftaran Mitra</strong>
                                <p class="text-secondary mb-0 small" style="line-height: 1.5;">
                                    Silakan periksa kembali seluruh ringkasan data destinasi, identitas penanggung jawab, dan berkas perizinan sebelum dikirimkan ke tim kurasi Dinporabudpar Kabupaten Banyumas.
                                </p>
                            </div>
                        </div>

                        <!-- 3 Review Cards Section -->
                        <div class="row g-3 mb-4">
                            <!-- Review Card 1: Pengelola & Akun -->
                            <div class="col-12">
                                <div class="card border border-light-subtle rounded-4 p-3 p-md-4 bg-light bg-opacity-50">
                                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-light-subtle pb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-person-circle text-success fs-5"></i>
                                            <strong class="text-navy small">Data Pengelola & Akun Resmi</strong>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1" onclick="goToStep(1)">
                                            <i class="bi bi-pencil-square me-1"></i> Ubah
                                        </button>
                                    </div>
                                    <div class="row g-2 small text-secondary">
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">NAMA LENGKAP PENANGGUNG JAWAB:</span>
                                            <strong class="text-navy fs-6" id="revOwnerName">(Belum diisi)</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">NOMOR INDUK KEPENDUDUKAN (NIK):</span>
                                            <strong class="text-navy fs-6" id="revOwnerNik">(Belum diisi)</strong>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">ENTITAS & JABATAN:</span>
                                            <span class="text-navy fw-semibold" id="revEntity">Perorangan &bull; Pengelola</span>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">WHATSAPP & EMAIL TERVERIFIKASI:</span>
                                            <span class="text-navy fw-semibold" id="revContact">(Belum diisi)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Review Card 2: Destinasi & Fasilitas -->
                            <div class="col-12">
                                <div class="card border border-light-subtle rounded-4 p-3 p-md-4 bg-light bg-opacity-50">
                                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-light-subtle pb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-geo-alt-fill text-success fs-5"></i>
                                            <strong class="text-navy small">Detail Destinasi, Lokasi & Fasilitas</strong>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1" onclick="goToStep(2)">
                                            <i class="bi bi-pencil-square me-1"></i> Ubah
                                        </button>
                                    </div>
                                    <div class="row g-2 small text-secondary">
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">NAMA DESTINASI / USAHA:</span>
                                            <strong class="text-navy fs-6" id="revDestName">(Belum diisi)</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">KATEGORI & HARGA TIKET / SEWA:</span>
                                            <span class="badge bg-success bg-opacity-10 text-success fw-bold me-1" id="revCategory">(Belum dipilih)</span>
                                            <strong class="text-navy" id="revPrice">Gratis / Belum diatur</strong>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">JAM OPERASIONAL:</span>
                                            <span class="text-navy fw-semibold" id="revHours">08:00 - 17:00 WIB</span>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">KECAMATAN & TITIK MAPS:</span>
                                            <span class="text-navy fw-semibold" id="revLocation">Banyumas &bull; Terhubung Maps</span>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">TITIK KOORDINAT GPS:</span>
                                            <span class="text-navy fw-semibold" id="revCoordinates">Belum diisi</span>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">KONTAK CS / KANTOR:</span>
                                            <span class="text-navy fw-semibold" id="revCsPhone">(Belum diisi)</span>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">ALAMAT LENGKAP & RUTE JALAN:</span>
                                            <span class="text-navy fw-semibold" id="revAddressFull">(Belum diisi)</span>
                                            <small class="text-muted d-block mt-1" id="revDirections"></small>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <span class="text-muted d-block mb-1" style="font-size: 0.72rem;">FASILITAS UTAMA AKTIF (RESMI DINPORABUDPAR):</span>
                                            <div class="d-flex flex-wrap gap-1" id="revFacilitiesList">
                                                <span class="text-muted small">Belum ada fasilitas yang dipilih</span>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-3" id="revPhotosSection">
                                            <span class="text-muted d-block mb-1" style="font-size: 0.72rem;">FOTO DESTINASI TERLAMPIR:</span>
                                            <div class="d-flex flex-wrap align-items-center gap-2" id="revPhotosList">
                                                <span class="text-muted small"><i class="bi bi-info-circle me-1"></i> Foto representatif Banyumas</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Review Card 3: Dokumen Legalitas & Rekening -->
                            <div class="col-12">
                                <div class="card border border-light-subtle rounded-4 p-3 p-md-4 bg-light bg-opacity-50">
                                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-light-subtle pb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark-lock-fill text-success fs-5"></i>
                                            <strong class="text-navy small">Legalitas, Berkas & Rekening</strong>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1" onclick="goToStep(3)">
                                            <i class="bi bi-pencil-square me-1"></i> Ubah
                                        </button>
                                    </div>
                                    <div class="row g-2 small text-secondary">
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">NOMOR INDUK BERUSAHA (NIB OSS):</span>
                                            <strong class="text-navy" id="revNib">(Belum diisi)</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">NPWP RESMI:</span>
                                            <strong class="text-navy" id="revNpwp">(Belum diisi)</strong>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">STATUS LAHAN & IZIN:</span>
                                            <span class="text-navy fw-semibold" id="revLahan">(Belum dipilih)</span>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">REKENING OPERASIONAL USAHA:</span>
                                            <span class="text-navy fw-semibold" id="revBank">(Belum diisi)</span>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <span class="text-muted d-block mb-1" style="font-size: 0.72rem;">BERKAS RESMI PERSYARATAN:</span>
                                            <div class="d-flex flex-wrap gap-2" id="revDocsList">
                                                <span class="badge bg-white text-navy border border-light-subtle px-2 py-1"><i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Scan NIB OSS</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pakta Integritas Section -->
                        <div class="mb-3 pb-2 border-bottom pt-3">
                            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-clipboard-check text-success"></i> Pakta Integritas & Persetujuan Kemitraan
                            </h5>
                            <p class="text-muted small mb-0">Pernyataan kesanggupan pengelolaan dan pemenuhan standar pelayanan pariwisata.</p>
                        </div>

                        <!-- 3 Checklist Persetujuan -->
                        <div class="p-4 rounded-4 bg-light border border-light-subtle mb-4">
                            <div class="form-check d-flex align-items-start gap-2 mb-3">
                                <input class="form-check-input mt-1 flex-shrink-0" type="checkbox" id="agreeRule1" checked required>
                                <label class="form-check-label small text-secondary" for="agreeRule1" style="font-size: 0.82rem; line-height: 1.5;">
                                    <strong class="text-navy d-block">Keabsahan Data & Dokumen:</strong>
                                    Saya menjamin dengan sesungguhnya bahwa seluruh data profil destinasi, legalitas, kepemilikan/pengelolaan lahan, dan berkas perizinan yang dilampirkan adalah benar, sah, dan dapat dipertanggungjawabkan sesuai hukum Republik Indonesia.
                                </label>
                            </div>
                            <div class="form-check d-flex align-items-start gap-2 mb-3">
                                <input class="form-check-input mt-1 flex-shrink-0" type="checkbox" id="agreeRule2" checked required>
                                <label class="form-check-label small text-secondary" for="agreeRule2" style="font-size: 0.82rem; line-height: 1.5;">
                                    <strong class="text-navy d-block">Standar Pelayanan & CHSE Banyumas:</strong>
                                    Bersedia menerapkan standar kebersihan, kesehatan, keselamatan, dan kelestarian lingkungan (CHSE), menjaga keasrian alam Banyumas, serta memberikan pelayanan terbaik dan transparan kepada seluruh wisatawan.
                                </label>
                            </div>
                            <div class="form-check d-flex align-items-start gap-2">
                                <input class="form-check-input mt-1 flex-shrink-0" type="checkbox" id="agreeRule3" checked required>
                                <label class="form-check-label small text-secondary" for="agreeRule3" style="font-size: 0.82rem; line-height: 1.5;">
                                    <strong class="text-navy d-block">Integrasi Sistem & Kunjungan Kurasi Dinporabudpar:</strong>
                                    Menyetujui pendaftaran profil destinasi ke dalam ekosistem portal terpadu DOKEMAS dan bersedia menerima pendampingan serta verifikasi lapangan oleh Dinas Pemuda, Olahraga, Kebudayaan dan Pariwisata (Dinporabudpar) Kab. Banyumas.
                                </label>
                            </div>
                        </div>

                        <!-- Digital Signature Declaration -->
                        <div class="card border border-success-subtle bg-success bg-opacity-10 rounded-4 p-4 mb-5">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-7">
                                    <span class="text-uppercase text-success fw-bold d-block" style="font-size: 0.7rem; letter-spacing: 0.5px;">PERNYATAAN ELEKTRONIK PENANGGUNG JAWAB</span>
                                    <h6 class="fw-bold text-navy mb-1" id="sigNameDisplay">Calon Pengelola Mitra</h6>
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">Disahkan secara elektronik melalui verifikasi WhatsApp aktif pada tanggal <span id="sigDateDisplay">{{ date('d F Y') }}</span></small>
                                </div>
                                <div class="col-md-5 text-md-end">
                                    <span class="badge bg-white text-success border border-success-subtle rounded-pill px-3 py-2 fw-bold" style="font-size: 0.78rem;">
                                        <i class="bi bi-shield-check me-1"></i> Tanda Tangan Digital Sah
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Actions Langkah 4 -->
                        <div class="pt-4 border-top border-light-subtle d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold small w-100 w-sm-auto" onclick="goToStep(3)">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </button>
                            <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-end">
                                <button type="button" class="btn btn-light border border-slate-200 rounded-pill px-4 py-2 fw-semibold text-secondary small" onclick="saveDraft(true)">
                                    <i class="bi bi-bookmark me-1"></i> Simpan Draf
                                </button>
                                <button type="button" class="btn btn-green rounded-pill px-4 py-2 fw-bold text-white small shadow-sm" onclick="submitPendaftaranMitra()" id="btnSubmitPendaftaran">
                                    <i class="bi bi-check2-circle me-1"></i> Kirim Pendaftaran
                                </button>
                            </div>
                        </div>
                        </div>

                    </div>

                </form>
            </div>
        </div>

    </div>

</div>

<!-- ============================================================== -->
<!-- MODAL POPUP PENDAFTARAN BERHASIL                              -->
<!-- ============================================================== -->
<div class="modal fade" id="modalPendaftaranBerhasil" tabindex="-1" aria-labelledby="modalPendaftaranLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <!-- Modal Header Pattern -->
            <div class="p-4 p-md-5 text-center bg-navy-main text-white position-relative">
                <div class="bg-white bg-opacity-10 rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 76px; height: 76px;">
                    <i class="bi bi-check2-circle text-success" style="font-size: 3rem;"></i>
                </div>
                <h4 class="fw-bold mb-2">Pendaftaran Mitra Berhasil Dikirim!</h4>
                <p class="text-white-50 small mb-0 mx-auto" style="max-width: 520px; line-height: 1.6;">
                    Data profil destinasi dan berkas legalitas Anda telah berhasil kami simpan ke database dan masuk dalam antrean sistem resmi Dinporabudpar Kabupaten Banyumas.
                </p>
            </div>

            <!-- Modal Body Details -->
            <div class="p-4 p-md-4 bg-white">
                <div class="card border border-light-subtle rounded-3 p-3 bg-light mb-4">
                    <div class="row g-2 align-items-center text-center text-sm-start">
                        <div class="col-sm-6">
                            <span class="text-muted d-block" style="font-size: 0.72rem;">KODE PENDAFTARAN RESMI:</span>
                            <span class="fw-bold text-navy fs-5" id="resRegistrationCode" style="letter-spacing: 1px;">REG-DKM-2026-08849</span>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill" style="font-size: 0.78rem;">
                                <i class="bi bi-database-check me-1"></i> Tersimpan di Database
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-3 p-3 rounded-3 border border-light-subtle">
                    <i class="bi bi-whatsapp text-success fs-3 flex-shrink-0"></i>
                    <div>
                        <strong class="text-navy d-block small mb-1">Notifikasi Status Otomatis via WhatsApp</strong>
                        <p class="text-secondary small mb-0" style="line-height: 1.45;">
                            Kode akses portal mitra dan hasil kurasi kelayakan destinasi akan dikirimkan langsung ke nomor WhatsApp <strong class="text-navy" id="resWhatsAppNumber">+62 813-9090-4421</strong>.
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 p-3 rounded-3 border border-light-subtle">
                    <i class="bi bi-patch-check-fill text-success fs-3 flex-shrink-0"></i>
                    <div>
                        <strong class="text-navy d-block small mb-1">Publikasi Katalog & Promosi Resmi DOKEMAS</strong>
                        <p class="text-secondary small mb-0" style="line-height: 1.45;">
                            Setelah terverifikasi, destinasi Anda otomatis terbit di katalog publik DOKEMAS dan dipromosikan ke seluruh calon wisatawan Banyumas.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer Actions -->
            <div class="p-4 border-top border-light-subtle bg-light d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold small w-100 w-sm-auto" onclick="window.print()">
                    <i class="bi bi-download me-1"></i> Unduh Tanda Terima (PDF)
                </button>
                <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-sm-auto">
                    <a id="btnLihatDestinasi" href="{{ route('home') }}" target="_blank" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold small text-decoration-none text-center">
                        <i class="bi bi-eye me-1"></i> Halaman Utama
                    </a>
                    <a id="btnBukaDashboard" href="{{ route('mitra.dashboard') }}" class="btn btn-green rounded-pill px-4 py-2 fw-bold text-white small text-decoration-none text-center">
                        Buka Dashboard Mitra <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Navigasi Antar Langkah (Multi-Step Onboarding 1 - 4)
    function goToStep(stepNum) {
        const step1 = document.getElementById('step1Container');
        const step2 = document.getElementById('step2Container');
        const step3 = document.getElementById('step3Container');
        const step4 = document.getElementById('step4Container');

        const circle1 = document.getElementById('stepIndicatorCircle1');
        const circle2 = document.getElementById('stepIndicatorCircle2');
        const circle3 = document.getElementById('stepIndicatorCircle3');
        const circle4 = document.getElementById('stepIndicatorCircle4');

        const label1 = document.getElementById('stepIndicatorLabel1');
        const label2 = document.getElementById('stepIndicatorLabel2');
        const label3 = document.getElementById('stepIndicatorLabel3');
        const label4 = document.getElementById('stepIndicatorLabel4');

        const progressText = document.getElementById('stepperProgressText');
        const tipsContent = document.getElementById('sidebarTipsContent');

        // Sembunyikan semua step terlebih dahulu
        if (step1) step1.style.display = 'none';
        if (step2) step2.style.display = 'none';
        if (step3) step3.style.display = 'none';
        if (step4) step4.style.display = 'none';

        // Helper update circle status
        function updateCircle(el, num, current) {
            if (!el) return;
            if (num < current) {
                el.className = 'step-circle completed flex-shrink-0';
                el.innerHTML = '<i class="bi bi-check-lg fs-5"></i>';
            } else if (num === current) {
                el.className = 'step-circle active flex-shrink-0';
                el.innerHTML = num;
            } else {
                el.className = 'step-circle inactive flex-shrink-0';
                el.innerHTML = num;
            }
        }

        updateCircle(circle1, 1, stepNum);
        updateCircle(circle2, 2, stepNum);
        updateCircle(circle3, 3, stepNum);
        updateCircle(circle4, 4, stepNum);

        // Helper update label status
        function setStepLabel(el, num, current, title, desc) {
            if (!el) return;
            const isActive = num === current;
            const isCompleted = num < current;
            const colorClass = (isActive || isCompleted) ? 'text-success fw-semibold' : 'text-muted';
            const titleColorClass = isActive ? 'text-navy fw-bold' : (isCompleted ? 'text-navy fw-semibold' : 'text-secondary fw-semibold');
            el.innerHTML = `
                <span class="${colorClass} d-block" style="font-size: 0.72rem;">Langkah ${num}</span>
                <strong class="d-block ${titleColorClass} text-truncate" style="font-size: 0.88rem;">${title}</strong>
                <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">${desc}</small>
            `;
        }

        setStepLabel(label1, 1, stepNum, 'Informasi Akun', 'Data kontak & PIC');
        setStepLabel(label2, 2, stepNum, 'Profil Destinasi', 'Lokasi & fasilitas');
        setStepLabel(label3, 3, stepNum, 'Dokumen Legalitas', 'NIB OSS & izin');
        setStepLabel(label4, 4, stepNum, 'Review & Kirim', 'Konfirmasi akhir');

        // Tampilkan Step Terpilih
        if (stepNum === 1) {
            if (step1) step1.style.display = 'block';
            if (progressText) progressText.innerText = 'Progress Pendaftaran: 25% Selesai';
            if (tipsContent) {
                tipsContent.innerHTML = `
                    <strong class="text-success d-block small mb-1">Tips Langkah 1:</strong>
                    <p class="text-secondary mb-0" style="font-size: 0.75rem; line-height: 1.45;">
                        Pastikan data penanggung jawab sesuai KTP dan nomor WhatsApp aktif untuk koordinasi kemitraan resmi.
                    </p>
                `;
            }
        } else if (stepNum === 2) {
            if (step2) step2.style.display = 'block';
            if (progressText) progressText.innerText = 'Progress Pendaftaran: 50% Selesai';
            if (tipsContent) {
                tipsContent.innerHTML = `
                    <strong class="text-success d-block small mb-1">Tips Pengisian:</strong>
                    <p class="text-secondary mb-0" style="font-size: 0.75rem; line-height: 1.45;">
                        Unggah foto berformat horizontal (landscape) agar tampil proporsional pada katalog kartu aplikasi wisatawan.
                    </p>
                `;
            }
        } else if (stepNum === 3) {
            if (step3) step3.style.display = 'block';
            if (progressText) progressText.innerText = 'Progress Pendaftaran: 75% Selesai';
            if (tipsContent) {
                tipsContent.innerHTML = `
                    <strong class="text-success d-block small mb-1">Tips Legalitas & Dokumen:</strong>
                    <p class="text-secondary mb-0" style="font-size: 0.75rem; line-height: 1.45;">
                        Pastikan berkas scan NIB OSS, KTP, dan surat rekomendasi/izin terbaca jelas untuk mempermudah validasi kurator Dinporabudpar.
                    </p>
                `;
            }
        } else if (stepNum === 4) {
            if (step4) step4.style.display = 'block';
            if (progressText) progressText.innerText = 'Progress Pendaftaran: 100% Siap Dikirim';
            if (tipsContent) {
                tipsContent.innerHTML = `
                    <strong class="text-success d-block small mb-1">Tips Review & Kirim:</strong>
                    <p class="text-secondary mb-0" style="font-size: 0.75rem; line-height: 1.45;">
                        Periksa kembali seluruh informasi formulir sebelum dikirim. Tim Dinporabudpar akan memverifikasi berkas dalam 1x24 jam kerja.
                    </p>
                `;
            }
            syncReviewData();
        }

        // Update URL query string tanpa reload
        const url = new URL(window.location);
        url.searchParams.set('step', stepNum);
        window.history.pushState({}, '', url);

        // Simpan otomatis ke draf lokal setiap navigasi langkah
        saveDraft(false);

        // Scroll halus ke atas formulir
        window.scrollTo({ top: 120, behavior: 'smooth' });
    }

    // Helper toggle 24 jam nonstop
    function toggle24Hours(el) {
        const input = document.getElementById('inputJamOperasional');
        if (!input) return;
        if (el.checked) {
            input.value = '00:00 - 24:00 WIB (Buka 24 Jam Nonstop)';
            input.readOnly = true;
        } else {
            input.value = '';
            input.readOnly = false;
            input.placeholder = 'Contoh: 08:00 - 17:00 WIB (Setiap Hari)';
        }
        syncReviewData();
    }

    // Helper salin nomor WhatsApp pemilik ke kontak CS resmi
    function copyOwnerPhoneToCs() {
        const ownerPhone = document.getElementById('step1PhoneInput');
        const csPhone = document.getElementById('inputCsPhone');
        if (ownerPhone && csPhone) {
            csPhone.value = ownerPhone.value;
            syncReviewData();
        }
    }

    // Handler upload berkas Scan NIB OSS
    function handleNibFile(input) {
        const placeholder = document.getElementById('nibFilePlaceholder');
        const info = document.getElementById('nibFileInfo');
        const nameEl = document.getElementById('nibFileName');
        const sizeEl = document.getElementById('nibFileSize');
        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (placeholder) placeholder.classList.add('d-none');
            if (info) info.classList.remove('d-none');
            if (nameEl) nameEl.innerText = file.name;
            if (sizeEl) sizeEl.innerText = formatFileSize(file.size);
            const dropzone = document.getElementById('dropzoneNib');
            if (dropzone) dropzone.classList.add('border-success', 'bg-success', 'bg-opacity-10');
        }
        syncReviewData();
    }

    function clearNibFile(e) {
        if (e) e.stopPropagation();
        const input = document.getElementById('inputUploadNib');
        if (input) input.value = '';
        const placeholder = document.getElementById('nibFilePlaceholder');
        const info = document.getElementById('nibFileInfo');
        if (placeholder) placeholder.classList.remove('d-none');
        if (info) info.classList.add('d-none');
        const dropzone = document.getElementById('dropzoneNib');
        if (dropzone) dropzone.classList.remove('border-success', 'bg-success', 'bg-opacity-10');
        syncReviewData();
    }

    // Handler upload berkas Dokumen Izin Pendukung / PKS Lahan
    function handleSupportingFile(input) {
        const placeholder = document.getElementById('supportingFilePlaceholder');
        const info = document.getElementById('supportingFileInfo');
        const nameEl = document.getElementById('supportingFileName');
        const sizeEl = document.getElementById('supportingFileSize');
        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (placeholder) placeholder.classList.add('d-none');
            if (info) info.classList.remove('d-none');
            if (nameEl) nameEl.innerText = file.name;
            if (sizeEl) sizeEl.innerText = formatFileSize(file.size);
            const dropzone = document.getElementById('dropzoneSupporting');
            if (dropzone) dropzone.classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
        }
        syncReviewData();
    }

    function clearSupportingFile(e) {
        if (e) e.stopPropagation();
        const input = document.getElementById('inputUploadSupporting');
        if (input) input.value = '';
        const placeholder = document.getElementById('supportingFilePlaceholder');
        const info = document.getElementById('supportingFileInfo');
        if (placeholder) placeholder.classList.remove('d-none');
        if (info) info.classList.add('d-none');
        const dropzone = document.getElementById('dropzoneSupporting');
        if (dropzone) dropzone.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
        syncReviewData();
    }

    // Sinkronisasi data formulir ke kartu ringkasan review langkah 4
    function syncReviewData() {
        const form = document.getElementById('formOnboardingMitra');

        // 1. Data Akun
        const ownerName = document.getElementById('ownerNameInput')?.value || form?.querySelector('input[name="owner_name"]')?.value || '(Belum diisi)';
        const ownerNik = document.getElementById('ownerNikInput')?.value || form?.querySelector('input[name="owner_nik"]')?.value || '(Belum diisi)';
        const ownerPhone = document.getElementById('step1PhoneInput')?.value || form?.querySelector('input[name="owner_phone"]')?.value || '(Belum diisi)';
        const ownerEmail = document.getElementById('ownerEmailInput')?.value || form?.querySelector('input[name="owner_email"]')?.value || '(Belum diisi)';
        const entityType = document.getElementById('entityTypeSelect')?.selectedOptions[0]?.text || form?.querySelector('select[name="entity_type"]')?.selectedOptions[0]?.text || 'Perorangan';
        const ownerPos = document.getElementById('ownerPositionInput')?.value || form?.querySelector('input[name="owner_position"]')?.value || 'Pengelola';

        if (document.getElementById('revOwnerName')) document.getElementById('revOwnerName').innerText = ownerName;
        if (document.getElementById('revOwnerNik')) document.getElementById('revOwnerNik').innerText = ownerNik;
        if (document.getElementById('revEntity')) document.getElementById('revEntity').innerText = `${entityType} • ${ownerPos}`;
        if (document.getElementById('revContact')) document.getElementById('revContact').innerText = `+62 ${ownerPhone} • ${ownerEmail}`;
        if (document.getElementById('sigNameDisplay')) document.getElementById('sigNameDisplay').innerText = (ownerName && ownerName !== '(Belum diisi)') ? ownerName : 'Calon Pengelola Mitra';

        // 2. Data Tempat & Fasilitas
        const destName = document.getElementById('destNameInput')?.value || form?.querySelector('input[name="name"]')?.value || '(Belum diisi)';
        const catSelect = document.getElementById('categorySelect') || form?.querySelector('select[name="category_id"]');
        const catName = (catSelect && catSelect.selectedIndex > 0) ? catSelect.selectedOptions[0]?.text : 'Belum dipilih';
        const priceInput = document.getElementById('priceRangeInput') || form?.querySelector('input[name="price_range"]');
        const priceVal = priceInput?.value;
        const priceRange = priceVal ? (priceVal.startsWith('Rp') ? priceVal : `Rp ${priceVal}`) : 'Gratis / Belum diatur';
        const openHours = document.getElementById('inputJamOperasional')?.value || form?.querySelector('input[name="open_hours"]')?.value || '08:00 - 17:00 WIB (Setiap Hari)';
        const subdistrictSelect = document.getElementById('inputSubdistrict') || form?.querySelector('select[name="subdistrict"]');
        const subdistrict = (subdistrictSelect && subdistrictSelect.value) ? subdistrictSelect.value : 'Banyumas';

        const latVal = document.getElementById('inputLatitude')?.value;
        const lngVal = document.getElementById('inputLongitude')?.value;
        const coordinatesText = (latVal && lngVal) ? `${latVal}, ${lngVal}` : (latVal || lngVal ? `${latVal || lngVal}` : 'Belum diisi');

        const csPhoneVal = document.getElementById('inputCsPhone')?.value || '';
        const officePhoneVal = document.getElementById('inputOfficePhone')?.value || '';
        let contactCsText = csPhoneVal ? `CS: +62 ${csPhoneVal}` : '(Belum diisi)';
        if (officePhoneVal) contactCsText += ` • Kantor: ${officePhoneVal}`;

        const addressFull = document.getElementById('inputAddressFull')?.value || '(Belum diisi)';
        const accessDirections = document.getElementById('inputAccessDirections')?.value || '';

        if (document.getElementById('revDestName')) document.getElementById('revDestName').innerText = destName;
        if (document.getElementById('revCategory')) document.getElementById('revCategory').innerText = catName;
        if (document.getElementById('revPrice')) document.getElementById('revPrice').innerText = priceRange;
        if (document.getElementById('revHours')) document.getElementById('revHours').innerText = openHours;
        if (document.getElementById('revLocation')) document.getElementById('revLocation').innerText = `${subdistrict}, Kab. Banyumas • Terhubung Maps`;
        if (document.getElementById('revCoordinates')) document.getElementById('revCoordinates').innerText = coordinatesText;
        if (document.getElementById('revCsPhone')) document.getElementById('revCsPhone').innerText = contactCsText;
        if (document.getElementById('revAddressFull')) document.getElementById('revAddressFull').innerText = addressFull;
        if (document.getElementById('revDirections')) {
            document.getElementById('revDirections').innerText = accessDirections ? `Rute: ${accessDirections}` : '';
        }

        // 8 Fasilitas Resmi Dinporabudpar
        const facilityIconMap = {
            'Parkir': 'bi-p-circle-fill',
            'Toilet': 'bi-droplet-fill',
            'Musholla': 'bi-moon-stars-fill',
            'Warung Makan': 'bi-cup-hot-fill',
            'Spot Foto': 'bi-camera-fill',
            'Area Bermain': 'bi-balloon-fill',
            'Penginapan': 'bi-houses-fill',
            'Wifi': 'bi-wifi'
        };
        const checkedFacilities = Array.from(document.querySelectorAll('input[name="facilities[]"]:checked')).map(el => el.value);
        const facContainer = document.getElementById('revFacilitiesList');
        if (facContainer) {
            if (checkedFacilities.length > 0) {
                facContainer.innerHTML = '';
                checkedFacilities.forEach(f => {
                    const icon = facilityIconMap[f] || 'bi-check-circle-fill';
                    const span = document.createElement('span');
                    span.className = 'badge bg-white text-navy border border-light-subtle rounded-pill px-2 py-1';
                    span.innerHTML = `<i class="bi ${icon} text-success me-1"></i> ${f}`;
                    facContainer.appendChild(span);
                });
            } else {
                facContainer.innerHTML = '<span class="text-muted small">Belum ada fasilitas yang dipilih</span>';
            }
        }

        // 3. Legalitas & Rekening
        const nib = document.getElementById('step3NibInput')?.value || '(Belum diisi)';
        const npwp = document.getElementById('step3NpwpInput')?.value || '(Belum diisi)';
        const izin = document.getElementById('step3IzinSelect')?.value || 'SPPL';
        const lahan = document.getElementById('step3LahanSelect')?.value || 'Perjanjian Kerjasama Lahan';
        const bank = document.getElementById('step3BankSelect')?.value || 'Bank Jateng';
        const rekNo = document.getElementById('step3RekeningNo')?.value || '(Belum diisi)';
        const rekName = document.getElementById('step3RekeningName')?.value || '(Belum diisi)';

        if (document.getElementById('revNib')) document.getElementById('revNib').innerText = `${nib} (OSS-RBA Aktif)`;
        if (document.getElementById('revNpwp')) document.getElementById('revNpwp').innerText = npwp;
        if (document.getElementById('revLahan')) document.getElementById('revLahan').innerText = `${lahan} & ${izin}`;
        if (document.getElementById('revBank')) document.getElementById('revBank').innerText = `${bank} • ${rekNo} an. ${rekName}`;

        // Berkas Dokumen Resmi Persyaratan Terlampir (Scan NIB & Izin Pendukung)
        const docsContainer = document.getElementById('revDocsList');
        if (docsContainer) {
            docsContainer.innerHTML = '';
            const nibInput = document.getElementById('inputUploadNib');
            if (nibInput && nibInput.files && nibInput.files[0]) {
                const f = nibInput.files[0];
                const badge = document.createElement('span');
                badge.className = 'badge bg-white text-navy border border-light-subtle px-2 py-1';
                badge.innerHTML = `<i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Scan NIB: ${f.name} (${formatFileSize(f.size)})`;
                docsContainer.appendChild(badge);
            } else {
                const badge = document.createElement('span');
                badge.className = 'badge bg-white text-secondary border border-light-subtle px-2 py-1';
                badge.innerHTML = `<i class="bi bi-file-earmark-pdf text-danger me-1"></i> Berkas Scan NIB OSS`;
                docsContainer.appendChild(badge);
            }

            const suppInput = document.getElementById('inputUploadSupporting');
            if (suppInput && suppInput.files && suppInput.files[0]) {
                const f = suppInput.files[0];
                const badge = document.createElement('span');
                badge.className = 'badge bg-white text-navy border border-light-subtle px-2 py-1';
                badge.innerHTML = `<i class="bi bi-file-earmark-check-fill text-primary me-1"></i> Izin / PKS: ${f.name} (${formatFileSize(f.size)})`;
                docsContainer.appendChild(badge);
            }
        }

        // 4. Foto Destinasi Terlampir
        const revPhotos = document.getElementById('revPhotosList');
        if (revPhotos) {
            if (destinationPhotosDT && destinationPhotosDT.files.length > 0) {
                revPhotos.innerHTML = '';
                Array.from(destinationPhotosDT.files).forEach((file, i) => {
                    const url = URL.createObjectURL(file);
                    const thumb = document.createElement('div');
                    thumb.className = 'position-relative rounded-2 overflow-hidden border border-light-subtle shadow-sm flex-shrink-0';
                    thumb.style.width = '48px';
                    thumb.style.height = '48px';
                    thumb.innerHTML = `
                        <img src="${url}" alt="${file.name}" class="w-100 h-100 object-fit-cover" title="${file.name}">
                        ${i === 0 ? '<span class="position-absolute bottom-0 start-0 end-0 bg-dark text-white text-center fw-bold" style="font-size: 0.5rem; padding: 1px 0;">UTAMA</span>' : ''}
                    `;
                    revPhotos.appendChild(thumb);
                });
                const countSpan = document.createElement('span');
                countSpan.className = 'badge bg-success bg-opacity-10 text-success fw-semibold border border-success-subtle px-2 py-1 ms-1';
                countSpan.innerText = `${destinationPhotosDT.files.length} Foto Siap Diunggah`;
                revPhotos.appendChild(countSpan);
            } else {
                revPhotos.innerHTML = '<span class="text-muted small"><i class="bi bi-info-circle me-1"></i> Foto standar DOKEMAS Banyumas</span>';
            }
        }
    }

    // ==============================================================
    // MANAJEMEN UNGGAH FOTO DESTINASI (PRATINJAU REALTIME & DRAG-DROP)
    // ==============================================================
    let destinationPhotosDT = new DataTransfer();

    function formatFileSize(bytes) {
        if (!bytes || bytes === 0) return '0 B';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    }

    function renderPhotoPreviews() {
        const container = document.getElementById('uploadedPhotosContainer');
        const countNum = document.getElementById('countPhotosNum');
        const badge = document.getElementById('badgePhotoCount');
        const input = document.getElementById('inputUploadFoto');
        if (!container || !input) return;

        // Sinkronkan DataTransfer ke input file form
        input.files = destinationPhotosDT.files;
        const total = destinationPhotosDT.files.length;

        if (countNum) countNum.innerText = total;

        if (badge) {
            if (total === 0) {
                badge.className = 'badge bg-light text-secondary border px-3 py-2 rounded-pill small';
                badge.innerHTML = 'Minimal 3 Foto';
            } else if (total < 3) {
                badge.className = 'badge bg-warning bg-opacity-10 text-dark border border-warning px-3 py-2 rounded-pill small';
                badge.innerHTML = `<i class="bi bi-exclamation-circle me-1"></i> ${total} dari 3 Foto`;
            } else {
                badge.className = 'badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill small';
                badge.innerHTML = `<i class="bi bi-check2-circle me-1"></i> ${total} Foto Terlampir`;
            }
        }

        container.innerHTML = '';

        if (total === 0) {
            container.innerHTML = `
                <div class="col-12" id="emptyPhotosPlaceholder">
                    <div class="p-4 text-center border border-dashed rounded-3 bg-light text-muted">
                        <i class="bi bi-image text-secondary fs-3 d-block mb-1"></i>
                        <span class="small d-block">Belum ada foto yang dipilih. Silakan klik atau tarik berkas foto ke area di atas.</span>
                    </div>
                </div>
            `;
            return;
        }

        Array.from(destinationPhotosDT.files).forEach((file, index) => {
            const previewUrl = URL.createObjectURL(file);
            const isMain = index === 0;
            const col = document.createElement('div');
            col.className = 'col-md-6';
            col.id = `uploadedPhotoCol_${index}`;
            col.innerHTML = `
                <div class="uploaded-file-card d-flex align-items-center gap-3">
                    <div class="position-relative rounded-2 overflow-hidden flex-shrink-0" style="width: 58px; height: 58px;">
                        <img src="${previewUrl}" alt="${file.name}" class="w-100 h-100 object-fit-cover">
                        ${isMain ? '<span class="position-absolute bottom-0 start-0 end-0 bg-navy-dark text-white text-center fw-bold" style="font-size: 0.55rem; padding: 1px 0;">UTAMA</span>' : ''}
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-bold text-navy text-truncate small" title="${file.name}">${file.name}</div>
                        <div class="text-success d-flex align-items-center gap-1" style="font-size: 0.72rem;">
                            <i class="bi bi-check-circle-fill"></i> ${formatFileSize(file.size)} &bull; ${isMain ? 'Foto Sampul Utama' : 'Galeri Destinasi'}
                        </div>
                    </div>
                    <button type="button" class="btn btn-link text-muted p-1 hover-danger" onclick="removePhotoByIndex(${index})" title="Hapus foto ini">
                        <i class="bi bi-trash3 text-danger"></i>
                    </button>
                </div>
            `;
            container.appendChild(col);
        });
    }

    function handlePhotoFiles(files) {
        if (!files || files.length === 0) return;

        let addedCount = 0;
        Array.from(files).forEach(file => {
            if (!file.type.startsWith('image/')) {
                alert(`Berkas "${file.name}" bukan berkas gambar. Silakan pilih format JPG, PNG, atau WEBP.`);
                return;
            }
            if (file.size > 10 * 1024 * 1024) {
                alert(`Ukuran berkas "${file.name}" terlalu besar (maksimal 10MB per foto).`);
                return;
            }
            destinationPhotosDT.items.add(file);
            addedCount++;
        });

        if (addedCount > 0) {
            renderPhotoPreviews();
        }
    }

    function removePhotoByIndex(index) {
        const newDT = new DataTransfer();
        Array.from(destinationPhotosDT.files).forEach((file, i) => {
            if (i !== index) {
                newDT.items.add(file);
            }
        });
        destinationPhotosDT = newDT;
        renderPhotoPreviews();
    }

    // Aksi submit pendaftaran resmi ke database
    function submitPendaftaranMitra() {
        const check1 = document.getElementById('agreeRule1');
        const check2 = document.getElementById('agreeRule2');
        const check3 = document.getElementById('agreeRule3');
        if ((check1 && !check1.checked) || (check2 && !check2.checked) || (check3 && !check3.checked)) {
            alert('Mohon menyetujui seluruh pakta integritas dan regulasi kemitraan resmi terlebih dahulu.');
            return;
        }

        const form = document.getElementById('formOnboardingMitra');
        if (!form) return;

        // Pastikan input file membawa file terbaru dari DataTransfer
        const inputPhoto = document.getElementById('inputUploadFoto');
        if (inputPhoto && destinationPhotosDT) {
            inputPhoto.files = destinationPhotosDT.files;
        }

        const btnSubmit = document.getElementById('btnSubmitPendaftaran');
        let originalBtnHtml = '';
        if (btnSubmit) {
            originalBtnHtml = btnSubmit.innerHTML;
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Menyimpan ke Database...';
        }

        const formData = new FormData(form);
        const tokenInput = document.querySelector('input[name="_token"]') || document.querySelector('meta[name="csrf-token"]');
        const csrfToken = tokenInput ? tokenInput.value : '{{ csrf_token() }}';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            const data = await response.json().catch(() => null);
            if (!response.ok || !data || !data.success) {
                if (response.status === 419) {
                    alert('Sesi pendaftaran Anda telah diperbarui demi keamanan. Formulir akan dimuat ulang otomatis.');
                    window.location.reload();
                    return;
                }
                const errMsg = (data && data.message) ? data.message : 'Terjadi kendala saat menyimpan pendaftaran mitra. Silakan periksa kelengkapan formulir.';
                throw new Error(errMsg);
            }
            return data;
        })
        .then(data => {
            // Hapus draf lokal karena pendaftaran resmi telah berhasil diajukan ke database
            localStorage.removeItem('dokemas_mitra_draft');

            // Perbarui data dinamis pada modal pendaftaran berhasil
            const codeEl = document.getElementById('resRegistrationCode');
            if (codeEl && data.registration_code) {
                codeEl.innerText = data.registration_code;
            }

            const waEl = document.getElementById('resWhatsAppNumber');
            if (waEl && data.phone) {
                const cleanPhone = data.phone.toString().startsWith('0') ? data.phone.toString().substring(1) : data.phone;
                waEl.innerText = '+62 ' + cleanPhone;
            }

            const btnDashboard = document.getElementById('btnBukaDashboard');
            if (btnDashboard && data.dashboard_url) {
                btnDashboard.href = data.dashboard_url;
            }

            const btnDetail = document.getElementById('btnLihatDestinasi');
            if (btnDetail && data.destination && data.destination.url) {
                btnDetail.href = data.destination.url;
            }

            const modalEl = document.getElementById('modalPendaftaranBerhasil');
            if (!modalEl) return;

            if (window.bootstrap && window.bootstrap.Modal) {
                const modal = new window.bootstrap.Modal(modalEl);
                modal.show();
            } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            } else {
                modalEl.classList.add('show');
                modalEl.style.display = 'block';
                document.body.classList.add('modal-open');
                let backdrop = document.getElementById('customBackdrop');
                if (!backdrop) {
                    backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    backdrop.id = 'customBackdrop';
                    document.body.appendChild(backdrop);
                }
            }
        })
        .catch(err => {
            alert(err.message || 'Gagal mengirim formulir pendaftaran. Silakan periksa kembali koneksi atau kelengkapan data.');
        })
        .finally(() => {
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = originalBtnHtml;
            }
        });
    }

    // ==============================================================
    // MANAJEMEN SIMPAN & MUAT DRAF PENDAFTARAN MITRA (LOCALSTORAGE SAJA / UI ONLY)
    // ==============================================================
    function saveDraft(showAlert = true) {
        const form = document.getElementById('formOnboardingMitra');
        if (!form) return;

        const draft = {};
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            // Jangan simpan file, password, dan CSRF token ke localStorage
            if (!input.name || input.type === 'file' || input.type === 'password' || input.name === '_token') return;

            if (input.type === 'checkbox') {
                if (input.name.endsWith('[]')) {
                    if (!draft[input.name]) draft[input.name] = [];
                    if (input.checked) draft[input.name].push(input.value);
                } else {
                    draft[input.name] = input.checked;
                }
            } else if (input.type === 'radio') {
                if (input.checked) {
                    draft[input.name] = input.value;
                }
            } else {
                draft[input.name] = input.value;
            }
        });

        // Simpan juga checkbox persetujuan berdasarkan ID
        ['checkAgreeTerms', 'agreeRule1', 'agreeRule2', 'agreeRule3'].forEach(id => {
            const el = document.getElementById(id);
            if (el) draft['_id_' + id] = el.checked;
        });

        // Simpan informasi langkah saat ini dan tanggal simpan
        const urlParams = new URLSearchParams(window.location.search);
        draft['_saved_step'] = urlParams.get('step') || 1;
        const now = new Date();
        draft['_saved_at'] = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) + ' pukul ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

        localStorage.setItem('dokemas_mitra_draft', JSON.stringify(draft));

        if (showAlert) {
            // Visual feedback pada semua tombol Simpan Draf
            const draftBtns = document.querySelectorAll('button[onclick*="saveDraft"]');
            draftBtns.forEach(btn => {
                const origHtml = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 text-success me-1"></i> Draf Tersimpan!';
                btn.classList.add('border-success');
                setTimeout(() => {
                    btn.innerHTML = origHtml;
                    btn.classList.remove('border-success');
                }, 2200);
            });

            showDraftToast('Draf formulir Anda berhasil disimpan di browser (UI). Data belum masuk ke database sebelum Anda menekan tombol "Kirim Pendaftaran".');
        }
    }

    function loadDraft() {
        // Otomatis bersihkan draf contoh demo lama dari browser pengguna (migrasi ke formulir transparan v5)
        if (!localStorage.getItem('dokemas_draft_clean_v5')) {
            localStorage.removeItem('dokemas_mitra_draft');
            localStorage.setItem('dokemas_draft_clean_v5', 'true');
            return;
        }

        const saved = localStorage.getItem('dokemas_mitra_draft');
        if (!saved) return;

        try {
            const draft = JSON.parse(saved);
            const form = document.getElementById('formOnboardingMitra');
            if (!form) return;

            // Pastikan token CSRF tidak pernah disimpan atau direstorasi dari draf
            if (draft['_token']) {
                delete draft['_token'];
                localStorage.setItem('dokemas_mitra_draft', JSON.stringify(draft));
            }

            // Nilai demo statis lama yang tidak boleh dimuat ke input
            const legacyDemoValues = [
                '3302198765430001',
                'Ketua Tim Pengelola',
                '813-9090-4421',
                'mitra@dokemas.banyumaskab.go.id',
                'DokemasBanyumas2026!',
                'Hutan Pinus Limpakuwus Baturraden',
                '15.000 / orang',
                '08:00 - 17:00 WIB (Setiap Hari)',
                'https://maps.app.goo.gl/BanyumasTourism',
                'Jl. Raya Baturraden Timur KM 12, Karangsalam, Baturraden. Masuk gapura sebelah barat 100 meter, jalan beraspal halus dan muat papasan dua bus besar.',
                '1289000451234',
                '08.123.456.7-521.000',
                '1002-3948-2819',
                'Rizko Afryan Santoso'
            ];

            // Jika draf terdeteksi masih mengandung data demo lama, bersihkan
            if (legacyDemoValues.includes(draft['owner_nik']) || legacyDemoValues.includes(draft['name'])) {
                localStorage.removeItem('dokemas_mitra_draft');
                return;
            }

            let loadedAny = false;
            Object.keys(draft).forEach(key => {
                if (key === '_token' || key.startsWith('_saved_')) return;
                if (legacyDemoValues.includes(draft[key])) return;

                if (key.startsWith('_id_')) {
                    const id = key.replace('_id_', '');
                    const el = document.getElementById(id);
                    if (el && el.type === 'checkbox') el.checked = Boolean(draft[key]);
                    return;
                }

                if (key.endsWith('[]')) {
                    const checkboxes = form.querySelectorAll(`input[name="${key}"]`);
                    const values = Array.isArray(draft[key]) ? draft[key] : [];
                    checkboxes.forEach(cb => {
                        cb.checked = values.includes(cb.value);
                    });
                } else {
                    const field = form.querySelector(`[name="${key}"]`);
                    if (field) {
                        if (field.type === 'password') return;

                        if (field.type === 'checkbox') {
                            field.checked = Boolean(draft[key]);
                        } else if (field.type === 'radio') {
                            const radio = form.querySelector(`input[name="${key}"][value="${draft[key]}"]`);
                            if (radio) radio.checked = true;
                        } else {
                            if (draft[key]) {
                                field.value = draft[key];
                                loadedAny = true;
                            }
                        }
                    }
                }
            });

            // Sinkronkan review data langkah 4
            syncReviewData();

            // Tampilkan notifikasi draf berhasil dimuat kembali hanya jika ada data yang dimuat
            if (loadedAny && draft['_saved_at']) {
                showDraftToast(`Draf formulir Anda sebelumnya dimuat (${draft['_saved_at']}).`, false);
            }
        } catch (e) {
            console.error('Gagal memuat draf:', e);
        }
    }

    function resetFormDraft(skipConfirm = false) {
        if (skipConfirm || confirm('Kosongkan semua isian formulir dan mulai dari awal dengan panduan teks transparan?')) {
            localStorage.removeItem('dokemas_mitra_draft');
            const form = document.getElementById('formOnboardingMitra');
            if (form) {
                // Bersihkan semua input teks, email, number, url, tel, textarea
                form.querySelectorAll('input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]), textarea').forEach(el => {
                    el.value = '';
                });
                // Uncheck semua fasilitas
                form.querySelectorAll('input[name="facilities[]"]').forEach(el => {
                    el.checked = false;
                });
                // Uncheck switch 24 jam
                const check24 = document.getElementById('check24Hours');
                if (check24) check24.checked = false;
            }
            destinationPhotosDT = new DataTransfer();
            clearNibFile();
            clearSupportingFile();
            renderPhotoPreviews();
            syncReviewData();
            showDraftToast('Isian formulir berhasil dikosongkan. Teks panduan transparan siap memandu pengisian Anda.', true);
        }
    }

    function showDraftToast(message, isSuccess = true) {
        let toastContainer = document.getElementById('draftToastContainer');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'draftToastContainer';
            toastContainer.style.cssText = 'position: fixed; bottom: 24px; right: 24px; z-index: 10050; max-width: 390px; pointer-events: none;';
            document.body.appendChild(toastContainer);
        }

        const toastId = 'draftToast_' + Date.now();
        const toastItem = document.createElement('div');
        toastItem.id = toastId;
        toastItem.className = 'toast align-items-center text-bg-white border-0 shadow-lg show mb-2 rounded-4 p-1';
        toastItem.style.cssText = 'background: #ffffff; border: 1px solid #cbd5e1 !important; pointer-events: auto;';
        toastItem.innerHTML = `
            <div class="d-flex p-3 align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background-color: ${isSuccess ? '#e0f2fe' : '#f1f5f9'}; color: ${isSuccess ? '#1967d2' : '#0d233a'};">
                    <i class="bi ${isSuccess ? 'bi-bookmark-check-fill' : 'bi-arrow-clockwise'} fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <strong class="d-block text-navy small fw-bold">${isSuccess ? 'Draf Berhasil Disimpan' : 'Draf Dimuat Kembali'}</strong>
                    <span class="text-secondary small" style="font-size: 0.78rem; line-height: 1.35;">${message}</span>
                    ${!isSuccess ? '<div class="mt-1"><button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none fw-semibold" style="font-size: 0.75rem;" onclick="resetFormDraft()"><i class="bi bi-trash3 me-1"></i> Kosongkan / Reset Formulir</button></div>' : ''}
                </div>
                <button type="button" class="btn-close me-1 m-auto" onclick="document.getElementById('${toastId}').remove()"></button>
            </div>
        `;
        toastContainer.appendChild(toastItem);

        setTimeout(() => {
            const el = document.getElementById(toastId);
            if (el) {
                el.style.opacity = '0';
                el.style.transition = 'opacity 0.4s ease';
                setTimeout(() => el.remove(), 400);
            }
        }, 4500);
    }

    // Toggle Tampilkan/Sembunyikan Password
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('portalPassword');
        const eyeIcon = document.getElementById('passwordEyeIcon');
        if (!passwordInput || !eyeIcon) return;

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.className = 'bi bi-eye-slash';
        } else {
            passwordInput.type = 'password';
            eyeIcon.className = 'bi bi-eye';
        }
    }

    // Inisialisasi saat Halaman Siap
    document.addEventListener('DOMContentLoaded', function() {
        loadDraft();

        // Listener otomatis: setiap ada perubahan input apapun di formulir mitra, perbarui review langkah 4
        const formEl = document.getElementById('formOnboardingMitra');
        if (formEl) {
            formEl.addEventListener('input', function() {
                syncReviewData();
            });
            formEl.addEventListener('change', function() {
                syncReviewData();
            });
        }

        // Inisialisasi handler upload foto destinasi
        const inputPhoto = document.getElementById('inputUploadFoto');
        const dropzone = document.getElementById('dropzoneFoto');

        if (inputPhoto) {
            inputPhoto.addEventListener('change', function(e) {
                handlePhotoFiles(e.target.files);
            });
        }

        if (dropzone) {
            dropzone.addEventListener('click', function(e) {
                if (e.target.tagName !== 'BUTTON' && e.target.tagName !== 'A' && e.target.tagName !== 'INPUT') {
                    if (inputPhoto) inputPhoto.click();
                }
            });

            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('border-success', 'bg-success', 'bg-opacity-10');
                });
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('border-success', 'bg-success', 'bg-opacity-10');
                });
            });

            dropzone.addEventListener('drop', function(e) {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files.length > 0) {
                    handlePhotoFiles(dt.files);
                }
            });
        }

        renderPhotoPreviews();
    });
</script>
@endsection
