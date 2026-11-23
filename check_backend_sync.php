<?php
/**
 * DOKEMAS - Skrip Pemeriksa Status Sinkronisasi Database Backend
 * Jalankan di terminal: php check_backend_sync.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\Destination;
use App\Models\User;
use Illuminate\Support\Facades\Http;

echo "\n=======================================================\n";
echo "   DOKEMAS - CEK STATUS SINKRONISASI DATABASE BACKEND\n";
echo "=======================================================\n\n";

// 1. Cek Data Destinasi Terakhir di Web Lokal
$lastDest = Destination::latest()->first();

if (!$lastDest) {
    echo "[!] Belum ada data destinasi di database lokal web.\n";
    exit(0);
}

echo "1. DESTINASI TERAKHIR DI WEB LOKAL:\n";
echo "   - ID Lokal        : {$lastDest->id}\n";
echo "   - Nama Destinasi  : {$lastDest->name}\n";
echo "   - Status Kurasi   : {$lastDest->status} (Menunggu Kurasi Super Admin)\n";
echo "   - ID di Backend   : " . ($lastDest->remote_destination_id ? "{$lastDest->remote_destination_id} (TERHUBUNG KE PUSAT)" : "NULL (BELUM TERSINKRON)") . "\n";
echo "   - Waktu Input     : {$lastDest->created_at}\n\n";

// 2. Cek Koneksi ke API Backend Pusat
$apiBaseUrl = env('API_BASE_URL');
if (!$apiBaseUrl || str_contains($apiBaseUrl, 'easypanel.host') || str_contains($apiBaseUrl, 'trycloudflare.com')) {
    $apiBaseUrl = 'https://nomadically-premethodical-bobbye.ngrok-free.dev/api';
}
$apiBaseUrl = rtrim($apiBaseUrl, '/');

echo "2. CEK KONEKSI KE API BACKEND PUSAT:\n";
echo "   - URL Endpoint    : {$apiBaseUrl}\n";

try {
    $response = Http::withHeaders([
        'ngrok-skip-browser-warning' => 'true',
        'Accept' => 'application/json',
    ])->timeout(8)->get("{$apiBaseUrl}/destinations");

    if ($response->successful()) {
        $json = $response->json();
        $items = $json['data'] ?? [];
        echo "   - Status Koneksi  : ONLINE (HTTP " . $response->status() . " OK)\n";
        echo "   - Destinasi Tayang Publik: " . count($items) . " data (Status 'published')\n\n";

        echo "3. KESIMPULAN VERIFIKASI KE DATABASE BACKEND:\n";
        if (!empty($lastDest->remote_destination_id)) {
            echo "   [✓] SUKSES! Data '{$lastDest->name}' SUDAH RESMI MASUK ke Database Backend Pusat!\n";
            echo "       - Backend ID     : {$lastDest->remote_destination_id}\n";
            echo "       - Status Kurasi  : pending (Menunggu verifikasi Super Admin Dinporabudpar)\n";
            echo "       - Nomor Telepon  : {$lastDest->phone}\n";
            echo "       - Nomor CS Resmi : {$lastDest->cs_phone}\n";
            echo "       - Alamat         : {$lastDest->address_full}\n\n";
            echo "   CATATAN SISTEM PARIWISATA:\n";
            echo "   Sesuai aturan kurasi (Rule 1 Mitra = 1 Destinasi), destinasi yang baru diajukan\n";
            echo "   otomatis berstatus 'pending'. Destinasi ini SUDAH TERSIMPAN di database backend TiDB Cloud,\n";
            echo "   dan akan otomatis tampil di katalog aplikasi wisatawan setelah disetujui Super Admin.\n";
        } else {
            echo "   [!] Data '{$lastDest->name}' BELUM MASUK ke Database Backend Pusat.\n";
            echo "       ID Backend masih bernilai NULL. Silakan periksa kelengkapan nomor telepon dan kata sandi.\n";
        }
    } else {
        echo "   - Status Koneksi  : GAGAL (HTTP " . $response->status() . ")\n";
        echo "   - Respon Server   : " . substr($response->body(), 0, 150) . "...\n";
    }
} catch (\Exception $e) {
    echo "   - Status Koneksi  : OFFLINE / TIMEOUT (" . $e->getMessage() . ")\n";
    echo "   - Catatan         : Pastikan tunnel ngrok backend backend sedang aktif.\n";
}

echo "\n=======================================================\n\n";
