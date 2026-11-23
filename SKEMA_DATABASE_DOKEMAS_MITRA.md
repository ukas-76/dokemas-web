# SKEMA DATABASE DOKEMAS BANYUMAS
## Khusus Halaman Gabung Mitra & Dashboard Pengelola Mitra

Dokumen ini mendefinisikan arsitektur dan skema database relasional (*Relational Database Schema*) untuk platform pariwisata **DOKEMAS Banyumas**, dengan penekanan utama pada siklus hidup data **Pendaftaran Mitra (`/gabung-mitra`)** dan **Portal Dashboard Mitra (`/mitra/dashboard`)**.

Skema ini telah mengadopsi aturan bisnis resmi:
1. **1 Akun Mitra = 1 Destinasi Wisata Terkelola**
2. **Tahap Kurasi Terpisah:** Akun mitra diverifikasi legalitasnya oleh Super Admin, dan profil destinasi dikurasi statusnya (`pending` → `published` / `draft`) sebelum tayang di aplikasi wisatawan.
3. **Data Relasional Terstruktur:** Memisahkan data kredensial, profil legalitas usaha/mitra, destinasi fisik, fasilitas resmi, tiket/pembayaran, serta log validasi tiket pintu masuk (*gate scanner*).

---

## 1. Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o| MITRA_PROFILES : "memiliki profil mitra"
    USERS ||--o| DESTINATIONS : "mengelola 1 destinasi"
    CATEGORIES ||--o{ DESTINATIONS : "mengkategorikan"
    DESTINATIONS ||--o{ DESTINATION_GALLERIES : "memiliki foto galeri"
    DESTINATIONS ||--o{ DESTINATION_FACILITY : "memiliki relasi"
    FACILITIES ||--o{ DESTINATION_FACILITY : "terdaftar pada"
    DESTINATIONS ||--o{ TICKETS : "menerbitkan tiket"
    TICKETS ||--o{ TICKET_VALIDATIONS : "dicatat riwayat scan"
    DESTINATIONS ||--o{ DESTINATION_DAILY_STATS : "memiliki statistik harian"
    DESTINATIONS ||--o{ DESTINATION_ANNOUNCEMENTS : "mempublikasikan pengumuman"

    USERS {
        bigint id PK
        string name "Nama PIC Pengelola"
        string email "Email Akun Login"
        string password "Hash Sandi"
        string role "role: 'wisatawan'|'mitra'|'admin'"
        string phone "No WhatsApp Utama"
        timestamp email_verified_at
        timestamps created_at_updated_at
    }

    MITRA_PROFILES {
        bigint id PK
        bigint user_id FK "Relasi ke Users (1:1)"
        string nik "NIK KTP Penanggung Jawab"
        string entity_type "'perorangan'|'pokdarwis'|'bumdes'|'badan_usaha'"
        string position "Jabatan PIC Pengelola"
        string nib "Nomor Induk Berusaha (OSS)"
        string npwp "NPWP Usaha/Pribadi"
        string land_status "Status Lahan: Perhutani/SHM/Kas Desa"
        string environmental_permit "Izin Lingkungan: SPPL/UKL-UPL/AMDAL"
        string file_nib_path "Path berkas scan NIB OSS"
        string file_ktp_path "Path berkas scan KTP PIC"
        string file_permit_path "Path berkas scan Izin Kerjasama/PKS"
        string bank_name "Bank Penampung (misal: Bank Jateng)"
        string bank_account_number "Nomor Rekening Payout"
        string bank_account_holder "Nama Pemilik Rekening"
        string verification_status "'pending'|'verified'|'rejected'"
        text rejection_reason "Catatan penolakan Super Admin"
        timestamps created_at_updated_at
    }

    CATEGORIES {
        bigint id PK
        string name "Nama Kategori (Alam, Budaya, dll)"
        string slug "Slug unik URL"
        string icon "Ikon kategori"
        text description "Deskripsi singkat"
        timestamps created_at_updated_at
    }

    DESTINATIONS {
        bigint id PK
        bigint user_id FK "Pemilik Akun Mitra (1:1)"
        bigint category_id FK "Relasi ke Categories"
        bigint remote_destination_id "ID pemetaan di Database Pusat API"
        string name "Nama Destinasi / Penginapan"
        string slug "Slug unik URL"
        string badge_label "Badge (Mitra Baru, Populer, dll)"
        string status "'pending'|'published'|'draft'"
        text description "Deskripsi lengkap daya tarik"
        string location "Kecamatan & Kab (misal: Baturraden, Banyumas)"
        string subdistrict "Nama Kecamatan"
        text address_full "Alamat fisik lengkap & patokan jalan"
        text access_directions "Panduan rute jalan & angkutan"
        string maps_url "Link Google Maps titik lokasi"
        decimal latitude "Koordinat GPS Latitude"
        decimal longitude "Koordinat GPS Longitude"
        integer price "Harga Dasar Tiket / Tarif Sewa"
        string price_type_title "'TIKET MASUK'|'TARIF SEWA'|'HARGA MULAI'"
        string price_label "'/ orang'|'/ bulan'|'/ malam'|'/ porsi'"
        string button_label "'Lihat Detail >'|'Beli Tiket >'|'Lihat Menu'"
        string button_class "'btn-slate-soft'|'btn-navy'|'btn-green'"
        string open_hours "Jam operasional (08:00 - 17:00 WIB)"
        boolean is_24_hours "Buka 24 Jam Nonstop"
        string cs_phone "Nomor WA Pengelola / CS Lokasi"
        string image "URL/Path Foto Cover Utama"
        decimal rating "Rating rata-rata (default: 4.8)"
        integer reviews_count "Jumlah ulasan"
        boolean is_featured "Apakah tampil di banner unggulan"
        timestamps created_at_updated_at
    }

    FACILITIES {
        bigint id PK
        string name "Nama Fasilitas (Toilet, Parkir, Musholla, dll)"
        string slug "Slug fasilitas"
        string icon "Ikon Bootstrap / Lucide"
        timestamps created_at_updated_at
    }

    DESTINATION_FACILITY {
        bigint id PK
        bigint destination_id FK
        bigint facility_id FK
    }

    DESTINATION_GALLERIES {
        bigint id PK
        bigint destination_id FK "Relasi ke Destinations"
        string image_path "URL/Path foto galeri"
        string caption "Keterangan foto"
        integer sort_order "Urutan tampilan foto"
        timestamps created_at_updated_at
    }

    TICKETS {
        bigint id PK
        bigint destination_id FK "Destinasi Terkait"
        bigint user_id FK "Wisatawan Pemesan (Nullable)"
        string ticket_code "Kode Unik QR (misal: DKM-BTR-88909)"
        string visitor_name "Nama Pemesan / Rombongan"
        string visitor_phone "WhatsApp Wisatawan"
        integer quantity "Jumlah Tiket / Orang"
        integer total_amount "Total Biaya (Rp)"
        date visit_date "Tanggal Kunjungan Wisata"
        string ticket_type "'reguler'|'rombongan'|'paket_wahana'"
        string payment_status "'unpaid'|'paid'|'refunded'"
        string usage_status "'valid'|'used'|'expired'"
        timestamp used_at "Waktu tiket di-scan di gate"
        timestamps created_at_updated_at
    }

    TICKET_VALIDATIONS {
        bigint id PK
        bigint ticket_id FK "Tiket yang divalidasi"
        bigint destination_id FK
        bigint validated_by_user_id FK "Petugas gate yang memindai"
        string validation_method "'scanner_camera'|'manual_code_input'"
        string validation_result "'success'|'already_used'|'expired'|'invalid'"
        text notes "Catatan petugas gate"
        timestamp scanned_at
    }

    DESTINATION_DAILY_STATS {
        bigint id PK
        bigint destination_id FK
        date stat_date "Tanggal Rekapitulasi"
        integer total_visitors "Total Wisatawan Masuk"
        integer total_tickets_sold "Total Tiket Terjual"
        bigint total_revenue "Total Pendapatan Harian (Rp)"
        integer current_capacity_limit "Batas Kuota Pengunjung Hari Itu"
        timestamps created_at_updated_at
    }

    DESTINATION_ANNOUNCEMENTS {
        bigint id PK
        bigint destination_id FK
        string title "Judul Informasi / Pengumuman"
        string category "'operasional'|'cuaca'|'event'|'promo'"
        text content "Isi pengumuman untuk wisatawan"
        string badge_type "'info'|'warning'|'success'|'danger'"
        boolean is_active "Status aktif pengumuman"
        date start_date "Mulai berlaku"
        date end_date "Selesai berlaku"
        timestamps created_at_updated_at
    }
```

---

## 2. Kamus Data Detail (*Data Dictionary*)

### 2.1. Tabel `users`
Menyimpan akun pengguna yang terdaftar di platform, mencakup wisatawan, pemilik akun mitra, dan administrator.

| Nama Kolom | Tipe Data | Keterangan & Aturan |
|:---|:---|:---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key. |
| `name` | `VARCHAR(255)` | Nama lengkap pemilik/pengelola penanggung jawab. |
| `email` | `VARCHAR(255) UNIQUE` | Email resmi untuk login dashboard mitra dan notifikasi laporan. |
| `password` | `VARCHAR(255)` | Hash sandi bcrypt/argon2. |
| `role` | `ENUM('wisatawan', 'mitra', 'super_admin')` | Default: `'wisatawan'`. Berubah menjadi `'mitra'` saat daftar kemitraan. |
| `phone` | `VARCHAR(30)` | Nomor WhatsApp aktif pengelola (awalan +62). |
| `email_verified_at`| `TIMESTAMP NULL` | Tanggal verifikasi email. |
| `remember_token` | `VARCHAR(100) NULL` | Token "Ingat Saya" autentikasi web. |
| `created_at`, `updated_at` | `TIMESTAMP` | Waktu registrasi dan pembaruan akun. |

---

### 2.2. Tabel `mitra_profiles` (Langkah 1 & 3 Gabung Mitra)
Menyimpan legalitas usaha, identitas KTP, izin operasional, dan rekening pencairan dana mitra. Relasi 1:1 dengan tabel `users`.

| Nama Kolom | Tipe Data | Keterangan & Aturan |
|:---|:---|:---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key. |
| `user_id` | `BIGINT UNSIGNED UNIQUE` | Foreign Key ke `users.id` (ON DELETE CASCADE). 1 Akun = 1 Profil. |
| `nik` | `VARCHAR(16)` | NIK KTP Penanggung Jawab (16 digit angka). |
| `entity_type` | `VARCHAR(50)` | `'perorangan'`, `'pokdarwis'`, `'bumdes'`, atau `'badan_usaha'`. |
| `position` | `VARCHAR(100)` | Jabatan dalam pengelolaan (misal: "Ketua POKDARWIS", "Pemilik"). |
| `nib` | `VARCHAR(30) NULL` | Nomor Induk Berusaha dari sistem OSS Republik Indonesia. |
| `npwp` | `VARCHAR(30) NULL` | Nomor Pokok Wajib Pajak badan/pribadi pengelola. |
| `land_status` | `VARCHAR(100) NULL` | Kerjasama Perhutani (PKS KPH) / Sertifikat SHM / Kas Desa / Sewa. |
| `environmental_permit`| `VARCHAR(100) NULL` | Jenis izin lingkungan: SPPL / UKL-UPL / Rekomendasi Desa / AMDAL. |
| `file_nib_path` | `VARCHAR(255) NULL` | Path berkas PDF/Gambar dokumen NIB OSS. |
| `file_ktp_path` | `VARCHAR(255) NULL` | Path berkas scan KTP Penanggung Jawab. |
| `file_permit_path` | `VARCHAR(255) NULL` | Path berkas perjanjian kerjasama / izin pemanfaatan lahan. |
| `bank_name` | `VARCHAR(50)` | Bank penampung pencairan tiket (misal: Bank Jateng, BCA, BRI, Mandiri). |
| `bank_account_number`| `VARCHAR(50)` | Nomor rekening bank resmi pengelola. |
| `bank_account_holder`| `VARCHAR(150)` | Nama lengkap pemilik rekening bank sesuai buku tabungan. |
| `verification_status`| `ENUM('pending', 'verified', 'rejected')` | Default: `'pending'`. Status legalitas oleh Super Admin di aplikasi desktop. |
| `rejection_reason` | `TEXT NULL` | Catatan perbaikan berkas jika legalitas ditolak. |
| `created_at`, `updated_at` | `TIMESTAMP` | Waktu pengajuan dan perubahan status verifikasi. |

---

### 2.3. Tabel `destinations` (Langkah 2 Gabung Mitra & Dashboard Utama)
Menyimpan satu-satunya entitas tempat wisata atau penginapan yang dimiliki oleh akun mitra terkait.

| Nama Kolom | Tipe Data | Keterangan & Aturan |
|:---|:---|:---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key. |
| `user_id` | `BIGINT UNSIGNED UNIQUE` | Foreign Key ke `users.id` (**Kunci 1 Mitra = 1 Destinasi**). |
| `category_id` | `BIGINT UNSIGNED` | Foreign Key ke `categories.id` (Alam, Keluarga, Penginapan, Kuliner, dll). |
| `remote_destination_id`| `BIGINT UNSIGNED NULL` | ID destinasi pada database API pusat Banyumas untuk sinkronisasi mobile. |
| `name` | `VARCHAR(255)` | Nama destinasi wisata, penginapan, atau resto. |
| `slug` | `VARCHAR(255) UNIQUE` | URL ramah SEO (misal: `curug-cipendok-baturraden`). |
| `badge_label` | `VARCHAR(50) NULL` | Label sorotan (misal: "Mitra Baru", "Populer", "Spot Foto Favorit"). |
| `status` | `ENUM('pending', 'published', 'draft')` | **Status Kurasi Konten Dinporabudpar**. Default: `'pending'`. |
| `description` | `LONGTEXT` | Uraian lengkap daya tarik, cerita wisata, dan aktivitas pengunjung. |
| `location` | `VARCHAR(150)` | Ringkasan lokasi (misal: "Baturraden, Banyumas"). |
| `subdistrict` | `VARCHAR(100)` | Nama Kecamatan resmi di Banyumas. |
| `address_full` | `TEXT` | Alamat fisik lengkap, nomor jalan, dan patokan rute. |
| `access_directions` | `TEXT NULL` | Panduan akses kendaraan (lebar jalan, kapasitas bus besar, tanjakan). |
| `maps_url` | `VARCHAR(500) NULL` | Link Google Maps titik navigasi. |
| `latitude` | `DECIMAL(10, 7) NULL` | Titik koordinat GPS Latitude wisatawan. |
| `longitude` | `DECIMAL(10, 7) NULL` | Titik koordinat GPS Longitude wisatawan. |
| `price` | `INTEGER` | Nilai nominal tiket masuk atau tarif sewa dasar (Rp). |
| `price_type_title` | `VARCHAR(50)` | `'TIKET MASUK'`, `'TARIF SEWA'`, `'HARGA MULAI'`, atau `'INFAK / DONASI'`. |
| `price_label` | `VARCHAR(50)` | Satuan harga: `'/ orang'`, `'/ bulan'`, `'/ malam'`, atau `'/ porsi'`. |
| `button_label` | `VARCHAR(50)` | Teks tombol kartu katalog: `'Lihat Detail >'`, `'Lihat Menu'`, dll. |
| `button_class` | `VARCHAR(50)` | Style tombol CSS: `'btn-slate-soft'`, `'btn-navy'`, `'btn-green'`. |
| `open_hours` | `VARCHAR(100)` | Jam buka operasional (misal: "08:00 - 17:00 WIB (Setiap Hari)"). |
| `is_24_hours` | `BOOLEAN` | Default: `FALSE`. Bernilai `TRUE` jika buka 24 jam nonstop. |
| `cs_phone` | `VARCHAR(30) NULL` | Nomor WhatsApp layanan pelanggan / loket destinasi. |
| `image` | `VARCHAR(500) NULL` | URL foto sampul utama berorientasi horizontal (landscape). |
| `rating` | `DECIMAL(3, 1)` | Rata-rata ulasan pengunjung (default awal: 4.8). |
| `reviews_count` | `INTEGER` | Jumlah ulasan terverifikasi (default awal: 1). |
| `is_featured` | `BOOLEAN` | Apakah masuk carousel destinasi pilihan Pemkab (default: `FALSE`). |
| `created_at`, `updated_at` | `TIMESTAMP` | Waktu pembuatan destinasi dan revisi konten. |

---

### 2.4. Tabel `facilities` & `destination_facility`
Menyimpan fasilitas resmi pariwisata yang disinkronkan langsung dengan master data Dinporabudpar Banyumas.

* **Tabel `facilities`:**
  * `id`: `BIGINT UNSIGNED AUTO_INCREMENT` (PK).
  * `name`: `VARCHAR(100)` (misal: "Parkir Luas & Bus", "Mushola Bersih", "Toilet & Bilas", "Akses WiFi Gratis").
  * `icon`: `VARCHAR(50)` (Nama ikon Bootstrap Icons).
  * `created_at`, `updated_at`: `TIMESTAMP`.

* **Tabel Pivot `destination_facility`:**
  * `id`: `BIGINT UNSIGNED AUTO_INCREMENT` (PK).
  * `destination_id`: `BIGINT UNSIGNED` (FK ke `destinations.id`, CASCADE).
  * `facility_id`: `BIGINT UNSIGNED` (FK ke `facilities.id`, CASCADE).
  * `UNIQUE KEY (destination_id, facility_id)`.

---

### 2.5. Tabel Pendukung Dashboard Mitra: Tiket & Gate Scanner

#### Tabel `tickets`
Menyimpan tiket yang diterbitkan oleh sistem untuk destinasi mitra terkait.

| Nama Kolom | Tipe Data | Keterangan & Aturan |
|:---|:---|:---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key. |
| `destination_id` | `BIGINT UNSIGNED` | Foreign Key ke `destinations.id`. |
| `user_id` | `BIGINT UNSIGNED NULL` | Foreign Key ke `users.id` (wisatawan pemesan). |
| `ticket_code` | `VARCHAR(50) UNIQUE` | Kode unik QR tiket (misal: `DKM-BTR-88909`). |
| `visitor_name` | `VARCHAR(150)` | Nama wisatawan pemegang tiket. |
| `visitor_phone` | `VARCHAR(30)` | WhatsApp wisatawan untuk konfirmasi e-tiket. |
| `quantity` | `INTEGER` | Jumlah kuota orang dalam tiket tersebut. |
| `total_amount` | `INTEGER` | Total nominal pembayaran yang diterima. |
| `visit_date` | `DATE` | Tanggal berlaku kunjungan. |
| `usage_status` | `ENUM('valid', 'used', 'expired')` | Status kesiapan tiket untuk masuk di loket. |
| `used_at` | `TIMESTAMP NULL` | Jam dan tanggal saat tiket sukses di-scan di pintu masuk. |
| `created_at`, `updated_at` | `TIMESTAMP` | Waktu transaksi pembelian. |

#### Tabel `ticket_validations` (Log Scanner Gate Masuk)
Mencatat riwayat pemindaian barcode/QR code oleh petugas loket mitra.

| Nama Kolom | Tipe Data | Keterangan & Aturan |
|:---|:---|:---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key. |
| `ticket_id` | `BIGINT UNSIGNED` | Foreign Key ke `tickets.id`. |
| `destination_id` | `BIGINT UNSIGNED` | Foreign Key ke `destinations.id`. |
| `validated_by_user_id`| `BIGINT UNSIGNED NULL` | Akun staf loket/mitra yang melakukan validasi. |
| `validation_method` | `ENUM('scanner_camera', 'manual_code_input')` | Metode input tiket di dashboard. |
| `validation_result` | `ENUM('success', 'already_used', 'expired', 'invalid')` | Hasil verifikasi tiket. |
| `notes` | `TEXT NULL` | Catatan opsional petugas gate. |
| `scanned_at` | `TIMESTAMP` | Timestamp saat tombol verifikasi ditekan. |

---

### 2.6. Tabel Pendukung Dashboard Mitra: Statistik & Pengumuman

#### Tabel `destination_daily_stats`
Menyimpan riwayat metrik harian destinasi untuk grafik dashboard mitra.

| Nama Kolom | Tipe Data | Keterangan |
|:---|:---|:---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key. |
| `destination_id` | `BIGINT UNSIGNED` | Foreign Key ke `destinations.id`. |
| `stat_date` | `DATE` | Tanggal rekapitulasi data (Unique per destinasi & tanggal). |
| `total_visitors` | `INTEGER` | Jumlah wisatawan fisik yang masuk gerbang. |
| `total_tickets_sold` | `INTEGER` | Jumlah lembar tiket yang terjual. |
| `total_revenue` | `BIGINT` | Total pendapatan kotor harian (Rp). |
| `current_capacity_limit` | `INTEGER` | Batas maksimum kuota pengunjung pada hari tersebut. |
| `created_at`, `updated_at` | `TIMESTAMP` | Waktu rekapitulasi. |

#### Tabel `destination_announcements`
Menyimpan pengumuman resmi dari mitra yang akan ditampilkan pada halaman profil destinasi di aplikasi wisatawan.

| Nama Kolom | Tipe Data | Keterangan |
|:---|:---|:---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key. |
| `destination_id` | `BIGINT UNSIGNED` | Foreign Key ke `destinations.id`. |
| `title` | `VARCHAR(200)` | Judul pengumuman (misal: "Penyesuaian Jam Buka Selama Hujan Deras"). |
| `category` | `VARCHAR(50)` | `'operasional'`, `'cuaca'`, `'event'`, atau `'promo'`. |
| `content` | `TEXT` | Isi pengumuman kepada pengunjung. |
| `badge_type` | `VARCHAR(30)` | Style badge Bootstrap: `'warning'`, `'info'`, `'success'`, `'danger'`. |
| `is_active` | `BOOLEAN` | Default: `TRUE`. Tampilkan ke publik jika aktif. |
| `start_date` | `DATE` | Tanggal mulai tampil. |
| `end_date` | `DATE NULL` | Tanggal selesai tampil (NULL jika tidak berbatas). |
| `created_at`, `updated_at` | `TIMESTAMP` | Waktu publikasi pengumuman. |

---

## 3. Matriks Pemetaan: Formulir Gabung Mitra ➔ Skema Database

Berikut adalah pemetaan tepat setiap kolom input pada **4 Langkah Formulir `/gabung-mitra`** ke dalam skema database:

```
[LANGKAH 1: INFORMASI AKUN & PENANGGUNG JAWAB]
├── Nama Lengkap Penanggung Jawab    ➔ users.name & mitra_profiles.bank_account_holder
├── NIK KTP (16 Digit)               ➔ mitra_profiles.nik
├── Bentuk Entitas Pengelola         ➔ mitra_profiles.entity_type ('perorangan'|'pokdarwis'|'bumdes'|'badan_usaha')
├── Jabatan dalam Pengelolaan        ➔ mitra_profiles.position
├── Nomor WhatsApp Pengelola         ➔ users.phone
├── Alamat Email Resmi               ➔ users.email
└── Kata Sandi Akun Portal           ➔ users.password (Bcrypt Hash)

[LANGKAH 2: PROFIL DESTINASI SATU-SATUNYA]
├── Nama Resmi Destinasi             ➔ destinations.name (dan dibuat destinations.slug)
├── Kategori Destinasi               ➔ destinations.category_id
├── Deskripsi Lengkap Daya Tarik     ➔ destinations.description
├── Jam Operasional & Hari Buka      ➔ destinations.open_hours
├── Pilihan Buka 24 Jam Nonstop      ➔ destinations.is_24_hours
├── Kecamatan di Banyumas            ➔ destinations.subdistrict & destinations.location
├── Alamat Lengkap & Patokan         ➔ destinations.address_full
├── Panduan Akses Rute Kendaraan     ➔ destinations.access_directions
├── Tautan Google Maps               ➔ destinations.maps_url
├── Titik Koordinat GPS Latitude     ➔ destinations.latitude
├── Titik Koordinat GPS Longitude    ➔ destinations.longitude
├── Harga Tiket / Tarif Masuk        ➔ destinations.price
├── Jenis Satuan Tarif               ➔ destinations.price_type_title & destinations.price_label
├── Upload Foto Cover Utama          ➔ destinations.image
├── Upload Galeri Foto Tambahan      ➔ destination_galleries (Multiple Rows)
└── Pilihan Fasilitas Resmi          ➔ destination_facility (Pivot Many-to-Many)

[LANGKAH 3: DOKUMEN LEGALITAS & REKENING]
├── Nomor Induk Berusaha (NIB OSS)   ➔ mitra_profiles.nib
├── Nomor Pokok Wajib Pajak (NPWP)   ➔ mitra_profiles.npwp
├── Berkas Scan NIB (PDF/Gambar)     ➔ mitra_profiles.file_nib_path
├── Status Kepemilikan Lahan         ➔ mitra_profiles.land_status
├── Dokumen Izin Lingkungan          ➔ mitra_profiles.environmental_permit
├── Berkas Scan KTP Penanggung Jawab ➔ mitra_profiles.file_ktp_path
├── Berkas Scan PKS / Izin Lokasi    ➔ mitra_profiles.file_permit_path
├── Bank Penampung Pencairan Dana    ➔ mitra_profiles.bank_name
├── Nomor Rekening Pencairan         ➔ mitra_profiles.bank_account_number
└── Nama Pemilik Buku Tabungan       ➔ mitra_profiles.bank_account_holder

[LANGKAH 4: REVIEW & PERSETUJUAN ELEKTRONIK]
├── Status Kurasi Konten Destinasi   ➔ destinations.status = 'pending' (Wajib Kurasi Super Admin)
├── Status Verifikasi Legalitas      ➔ mitra_profiles.verification_status = 'pending'
└── Kode Unik Pendaftaran Resmi      ➔ Di-generate: REG-DKM-YYYY-XXXXX (dikirim ke session/respons API)
```

---

## 4. Matriks Pemetaan: Fitur Dashboard Mitra ➔ Skema Database

Setiap kartu dan tab pada **Dashboard Pengelola Mitra (`/mitra/dashboard`)** berinteraksi langsung dengan kolom-kolom berikut:

| Modul Dashboard Mitra | Tabel & Kolom Database Terkait | Aksi (Read / Update) |
|:---|:---|:---|
| **Header Status Kurasi Destinasi** | `destinations.status` (`'pending'`, `'published'`, `'draft'`) | **Read:** Membaca status untuk menampilkan Banner Amber (⏳), Emerald (✅), atau Merah (📝). |
| **Metrik KPI Pendapatan & Pengunjung** | `destination_daily_stats.total_revenue`, `destination_daily_stats.total_visitors` | **Read:** Menghitung omset harian/bulanan dan tren grafik kunjungan. |
| **Validasi Tiket / QR Gate Scanner** | `tickets.ticket_code`, `tickets.usage_status`, `tickets.used_at`, `ticket_validations` | **Read & Update:** Memeriksa keabsahan tiket, mengubah `usage_status = 'used'`, dan mencatat log scan di `ticket_validations`. |
| **Tab Edit Profil & Konten Wisata** | `destinations.description`, `destinations.open_hours`, `destinations.price`, `destinations.image` | **Update:** Saat disimpan, data destinasi diperbarui dan `destinations.status` otomatis kembali di-reset ke `'pending'` untuk kurasi ulang. |
| **Manajemen Fasilitas Destinasi** | `destination_facility` (Pivot) | **Update:** Menyinkronkan fasilitas aktif yang disediakan mitra. |
| **Batas Kuota Pengunjung** | `destination_daily_stats.current_capacity_limit` | **Update:** Mitra mengubah batas daya tampung harian untuk mencegah *overcrowding*. |
| **Publikasi Pengumuman / Peringatan Cuaca** | `destination_announcements` | **Create & Read:** Menerbitkan informasi darurat atau promo yang langsung tampil di aplikasi wisatawan. |
| **Pencairan Saldo & Info Bank** | `mitra_profiles.bank_name`, `mitra_profiles.bank_account_number`, `mitra_profiles.bank_account_holder` | **Read:** Informasi rekening untuk transfer bagi hasil tiket resmi Pemkab. |

---

## 5. File Migrasi Laravel Siap Pakai

Berikut contoh deklarasi migration standar Laravel untuk menerapkan seluruh tabel di atas:

```php
// database/migrations/2026_11_24_000010_create_dokemas_mitra_schema.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Profil Mitra
        Schema::create('mitra_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nik', 16);
            $table->string('entity_type', 50)->default('perorangan');
            $table->string('position', 100);
            $table->string('nib', 30)->nullable();
            $table->string('npwp', 30)->nullable();
            $table->string('land_status', 100)->nullable();
            $table->string('environmental_permit', 100)->nullable();
            $table->string('file_nib_path')->nullable();
            $table->string('file_ktp_path')->nullable();
            $table->string('file_permit_path')->nullable();
            $table->string('bank_name', 50)->default('Bank Jateng');
            $table->string('bank_account_number', 50);
            $table->string('bank_account_holder', 150);
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });

        // 2. Galeri Foto Destinasi
        Schema::create('destination_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Fasilitas Resmi & Pivot
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('icon', 50)->default('bi-check-circle');
            $table->timestamps();
        });

        Schema::create('destination_facility', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnDelete();
            $table->unique(['destination_id', 'facility_id']);
        });

        // 4. Tiket Wisatawan
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ticket_code', 50)->unique();
            $table->string('visitor_name', 150);
            $table->string('visitor_phone', 30);
            $table->integer('quantity')->default(1);
            $table->integer('total_amount')->default(0);
            $table->date('visit_date');
            $table->string('ticket_type', 50)->default('reguler');
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('paid');
            $table->enum('usage_status', ['valid', 'used', 'expired'])->default('valid');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        // 5. Riwayat Validasi Tiket (Gate Scanner)
        Schema::create('ticket_validations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->foreignId('validated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('validation_method', ['scanner_camera', 'manual_code_input'])->default('scanner_camera');
            $table->enum('validation_result', ['success', 'already_used', 'expired', 'invalid'])->default('success');
            $table->text('notes')->nullable();
            $table->timestamp('scanned_at')->useCurrent();
        });

        // 6. Rekapitulasi Statistik Harian Destinasi
        Schema::create('destination_daily_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->date('stat_date');
            $table->integer('total_visitors')->default(0);
            $table->integer('total_tickets_sold')->default(0);
            $table->bigInteger('total_revenue')->default(0);
            $table->integer('current_capacity_limit')->default(1000);
            $table->timestamps();
            $table->unique(['destination_id', 'stat_date']);
        });

        // 7. Pengumuman Destinasi
        Schema::create('destination_announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('category', 50)->default('operasional');
            $table->text('content');
            $table->string('badge_type', 30)->default('warning');
            $table->boolean('is_active')->default(true);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('destination_announcements');
        Schema::dropIfExists('destination_daily_stats');
        Schema::dropIfExists('ticket_validations');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('destination_facility');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('destination_galleries');
        Schema::dropIfExists('mitra_profiles');
    }
};
```
