# RENCANA IMPLEMENTASI PENYELARASAN FORM GABUNG MITRA DENGAN DATABASE BACKEND
## Dokumen Perencanaan Teknis (DOKEMAS Banyumas)

Dokumen ini disusun sebagai panduan rencana implementasi untuk menyelaraskan secara penuh (**100% sinkron dua arah**) antara formulir **Pendaftaran Kemitraan (`/gabung-mitra`)** di website dengan **Skema Database Resmi Backend (`DATABASE_SCHEMA_BACKEND.md`)** dan **Endpoint API Pusat (`POST /api/mitra/register`)**.

Tujuan utama:
1. **Zero Data Loss:** Tidak ada satupun kolom yang diisi oleh mitra di form web yang terbuang/tidak tersimpan ke database backend.
2. **Full Compatibility:** Seluruh kolom yang dibutuhkan oleh backend (untuk aplikasi mobile wisatawan dan desktop admin) dapat diinputkan secara rapi dan intuitif oleh mitra di website.
3. **Seamless UX & Validation:** Mempertahankan kemudahan pengisian formulir bertahap (*multi-step stepper 1–4*) dengan panduan transparan dan validasi real-time.

---

## 1. Matriks Penyelarasan Kolom (Form ➔ Controller ➔ Database Backend)

Berikut adalah pemetaan komprehensif seluruh kolom data yang akan diselaraskan:

| Langkah Form | Label di Tampilan Form | Nama Input HTML (`name`) | Kolom Tujuan di Database Backend | Tabel Backend | Tindakan yang Direncanakan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Step 1** | Nama Penanggung Jawab | `owner_name` | `name` & `bank_account_holder` | `users`, `mitra_profiles` | *Sudah sesuai.* |
| **Step 1** | NIK KTP (16 Digit) | `owner_nik` | `nik` | `mitra_profiles` | *Sudah sesuai.* |
| **Step 1** | Bentuk Entitas Pengelola | `entity_type` | `entity_type` | `mitra_profiles` | *Sudah sesuai.* |
| **Step 1** | Jabatan dalam Pengelolaan | `owner_position` | `position` | `mitra_profiles` | *Sudah sesuai.* |
| **Step 1** | No. WhatsApp Pengelola | `owner_phone` | `phone` | `users` | *Sudah sesuai.* |
| **Step 1** | Alamat Email Resmi | `owner_email` | `email` | `users` | *Sudah sesuai.* |
| **Step 1** | Kata Sandi & Konfirmasi | `password`, `password_confirmation` | `password` (Hash) | `users` | *Sudah sesuai.* |
| **Step 1** | **No. WhatsApp CS Destinasi** | `cs_phone` | `cs_phone` | `destinations` | **BARU:** Tambahkan input opsional nomor layanan CS publik wisatawan (dengan toggle "Sama dengan WhatsApp Pengelola"). |
| **Step 2** | Nama Resmi Destinasi | `name` | `name` & `slug` | `destinations` | *Sudah sesuai.* |
| **Step 2** | Kategori Destinasi | `category_id` | `category_id` | `destinations` | *Sudah sesuai.* |
| **Step 2** | Deskripsi Daya Tarik | `description` | `description` | `destinations` | *Sudah sesuai.* |
| **Step 2** | Kecamatan Banyumas | `subdistrict` | `district` | `destinations` | *Sudah sesuai (dipetakan ke `district`).* |
| **Step 2** | Alamat Fisik Lengkap | `address_full` | `address` | `destinations` | *Sudah sesuai.* |
| **Step 2** | **Panduan Akses & Rute Jalan** | `access_directions` | `access_directions` | `destinations` | **BARU:** Pisahkan dari alamat lengkap menjadi textarea tersendiri (info lebar jalan, kapasitas bus, tanjakan). |
| **Step 2** | Tautan Google Maps | `maps_link` | `maps_url` | `destinations` | **DIPERBAIKI:** Masukkan ke payload pengiriman API (`'maps_url' => $request->maps_link`). |
| **Step 2** | **Koordinat GPS (Lat, Long)** | `latitude`, `longitude` | `latitude`, `longitude` | `destinations` | **BARU:** Tambahkan input koordinat Latitude & Longitude presisi (desimal 10,7). |
| **Step 2** | Harga Tiket Masuk / Sewa | `price_range` | `price` | `destinations` | *Sudah sesuai (dikonversi ke angka desimal).* |
| **Step 2** | Jam & Hari Operasional | `open_hours` | `opening_hours` | `destinations` | **DIPERBAIKI:** Kirimkan ke API sebagai parameter `'opening_hours'`. |
| **Step 2** | **Buka 24 Jam Nonstop** | `is_24_hours` | `is_24_hours` | `destinations` | **BARU:** Tambahkan toggle checkbox switch 24 jam (mengirim `1` atau `0` ke backend). |
| **Step 2** | Foto Cover Utama | `photos[0]` | `thumbnail` | `destinations` | *Sudah sesuai (dilampirkan via multipart).* |
| **Step 2** | **Galeri Foto Tambahan** | `photos[1..n]` | `image_path` | `destination_images` | **DIPERBAIKI:** Loop foto ke-2 dst untuk dikirimkan sebagai galeri ke backend. |
| **Step 2** | Pilihan Fasilitas Resmi | `facilities[]` | `facility_id` | `destination_facilities` | *Sudah sesuai (dipetakan ke array ID 1..8).* |
| **Step 3** | Nomor Induk Berusaha (NIB) | `business_nib` | `nib` | `mitra_profiles` | *Sudah sesuai.* |
| **Step 3** | **Nomor NPWP Pengelola** | `business_npwp` | `npwp` | `mitra_profiles` | **DIPERBAIKI:** Masukkan ke payload API (`'npwp' => $request->business_npwp`). |
| **Step 3** | **Dokumen Izin Lingkungan** | `env_permit` | `environmental_permit` | `mitra_profiles` | **DIPERBAIKI:** Masukkan ke payload API (`'environmental_permit' => $request->env_permit`). |
| **Step 3** | **Status Pengelolaan Lahan** | `land_status` | `land_status` | `mitra_profiles` | **DIPERBAIKI:** Masukkan ke payload API (`'land_status' => $request->land_status`). |
| **Step 3** | File Scan Berkas NIB OSS | `file_nib` | `file_nib` | `mitra_profiles` | *Sudah sesuai (dilampirkan via multipart).* |
| **Step 3** | **File Berkas Izin Kerjasama**| `file_supporting` | `file_supporting` | `mitra_profiles` | **DIPERBAIKI:** Berikan nama input `name="file_supporting"` pada dropzone & lampirkan ke API. |
| **Step 3** | Bank Penampung Pencairan | `bank_name` | `bank_name` | `mitra_profiles` | *Sudah sesuai.* |
| **Step 3** | Nomor Rekening Bank | `bank_account_number` | `bank_account_number` | `mitra_profiles` | *Sudah sesuai.* |
| **Step 3** | Nama Pemilik Rekening | `bank_account_holder` | `bank_account_holder` | `mitra_profiles` | *Sudah sesuai.* |
| **Step 4** | Review & Kirim | `agreeRule1..3` | - | - | *Persetujuan prosedural frontend.* |

---

## 2. Tahapan Eksekusi Rencana

### Fase 1: Pembaruan Tampilan Antarmuka Formulir (`register.blade.php`)
1. **Langkah 1 (Akun & PIC):**
   * Menambahkan kolom opsional **"Nomor WhatsApp CS Layanan Pengunjung"** (`cs_phone`) di samping nomor utama pengelola, lengkap dengan tombol centang *"Gunakan nomor yang sama dengan kontak pengelola"*.
2. **Langkah 2 (Profil Destinasi):**
   * Menambahkan toggle switch **"Buka 24 Jam Nonstop"** (`is_24_hours`).
   * Menambahkan textarea khusus **"Panduan Akses & Rute Kendaraan"** (`access_directions`) untuk informasi muatan bus/tanjakan.
   * Menambahkan baris input **"Titik Koordinat GPS"** (`latitude` & `longitude`) dengan format desimal (contoh: `-7.316667, 109.233333`).
3. **Langkah 3 (Legalitas & Rekening):**
   * Mengatur atribut `name="file_supporting"` pada dropzone unggah dokumen pendukung izin/PKS.
   * Memastikan dropdown `env_permit` dan `land_status` memiliki nilai baku yang persis dengan standar Dinporabudpar.
4. **Langkah 4 (Review Data):**
   * Memperbarui kartu ringkasan review agar mencantumkan data koordinat GPS, akses rute, status 24 jam, NPWP, dan izin lingkungan sebelum dikirim.

---

### Fase 2: Pembaruan Controller & Payload API (`MitraController.php`)
1. **Menangkap Seluruh Field Baru:**
   * Menambahkan pembacaan input: `$request->input('access_directions')`, `$request->input('latitude')`, `$request->input('longitude')`, `$request->boolean('is_24_hours')`, `$request->input('cs_phone')`, `$request->input('business_npwp')`, `$request->input('env_permit')`, `$request->input('land_status')`.
2. **Melengkapi Payload Sinkronisasi API Pusat (`POST /api/mitra/register`):**
   * Mengirimkan paket parameter yang lengkap:
     ```php
     [
         'name' => $ownerName,
         'nik' => $request->input('owner_nik'),
         'entity_type' => $request->input('entity_type'),
         'position' => $request->input('owner_position'),
         'phone' => $ownerPhone,
         'email' => $targetEmail,
         'password' => $request->input('password'),
         'password_confirmation' => $request->input('password_confirmation'),
         'destination_name' => $request->name,
         'category_id' => $remoteCatId,
         'district' => $subdistrict,
         'address' => $destination->address_full,
         'access_directions' => $request->input('access_directions'),
         'maps_url' => $request->input('maps_link'),
         'latitude' => $request->input('latitude'),
         'longitude' => $request->input('longitude'),
         'price' => $price,
         'opening_hours' => $request->input('open_hours'),
         'is_24_hours' => $request->boolean('is_24_hours') ? 1 : 0,
         'phone' => $ownerPhone,
         'cs_phone' => $request->input('cs_phone', $ownerPhone),
         'nib' => $request->input('business_nib'),
         'npwp' => $request->input('business_npwp'),
         'environmental_permit' => $request->input('env_permit'),
         'land_status' => $request->input('land_status'),
         'bank_name' => $request->input('bank_name'),
         'bank_account_number' => $request->input('bank_account_number'),
         'bank_account_holder' => $request->input('bank_account_holder'),
         'description' => $destination->description,
         'facility_ids' => $remoteFacilityIds,
     ]
     ```
3. **Penanganan Lampiran File Pendukung (`file_supporting`):**
   * Jika user mengunggah dokumen pendukung di Langkah 3, lampirkan ke HTTP client via `$client->attach('file_supporting', ...)`.

---

### Fase 3: Pembaruan Skema Database Lokal Web (`dokemas-web`)
1. **Migration Tambahan:**
   * Membuat migration baru untuk menambahkan kolom-kolom pendukung ke tabel `destinations` di SQLite:
     * `access_directions` (`text`, nullable)
     * `maps_url` (`string`, nullable)
     * `is_24_hours` (`boolean`, default false)
     * `cs_phone` (`string`, nullable)
     * `phone` (`string`, nullable)
     * `latitude` (`decimal 10,7`, nullable)
     * `longitude` (`decimal 10,7`, nullable)
     * `npwp` (`string`, nullable)
     * `environmental_permit` (`string`, nullable)
     * `land_status` (`string`, nullable)
2. **Model `Destination.php`:**
   * Mendaftarkan field baru ke `$fillable` dan `$casts`.

---

### Fase 4: Pembaruan Form Edit di Dashboard Mitra (`dashboard.blade.php`)
1. Menyinkronkan form edit destinasi di dashboard agar mitra dapat mengubah koordinat GPS, akses rute, jam operasional, dan status 24 jam secara mandiri.
2. Memastikan method `updateDestination()` di `MitraController` meneruskan field-field ini saat memperbarui data destinasi ke API backend.

---

### Fase 5: Pengujian & Verifikasi Menyeluruh
1. **Uji Validasi Form:** Memastikan field wajib dan opsional tervalidasi dengan baik di frontend & backend.
2. **Uji Kirim Pendaftaran (End-to-End):**
   * Mengirimkan satu set data lengkap dari `/gabung-mitra`.
   * Memeriksa respons API Backend: Memastikan HTTP 201 Created dan seluruh kolom terisi di database TiDB/MySQL backend tanpa ada yang tertinggal.
   * Memeriksa database SQLite lokal: Memastikan seluruh data tersimpan lengkap.

---

## 3. Keputusan Desain & Pertimbangan
1. **Koordinat GPS Bersifat Opsional:**
   * Tidak semua calon mitra langsung mengetahui angka latitude/longitude saat mendaftar. Oleh karena itu, kolom ini dibuat opsional (*nullable*), namun disediakan tombol pintas untuk membaca koordinat otomatis jika link Google Maps diisi.
2. **Nomor CS Otomatis Terisi:**
   * Jika mitra tidak mengisi nomor CS terpisah, sistem otomatis menggunakan nomor WhatsApp pengelola yang diisi di Langkah 1 sebagai kontak CS resmi.
3. **Status Kurasi Tetap Berlaku:**
   * Setiap destinasi yang didaftarkan tetap otomatis berstatus `'pending'` menunggu persetujuan Super Admin Dinporabudpar Banyumas.

---
*Silakan tinjau rencana implementasi ini. Jika disetujui, kita dapat langsung mengeksekusi tahapan demi tahapan.*
