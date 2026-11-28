<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Support\Facades\Http;

$envUrl = env('API_BASE_URL');
if (!$envUrl || str_contains($envUrl, 'easypanel.host') || str_contains($envUrl, 'trycloudflare.com')) {
    $baseUrl = 'https://nomadically-premethodical-bobbye.ngrok-free.dev/api';
} else {
    $baseUrl = rtrim($envUrl, '/');
}

echo "Using API URL: {$baseUrl}\n";
echo "Fetching categories from {$baseUrl}/categories ...\n";

$httpHeaders = [
    'ngrok-skip-browser-warning' => 'true',
    'Accept' => 'application/json',
];

try {
    $catRes = Http::withHeaders($httpHeaders)->timeout(15)->get("{$baseUrl}/categories");
    if ($catRes->successful() && is_array($catRes->json())) {
        $cats = $catRes->json();
        echo "Found " . count($cats) . " categories.\n";
        $syncedSlugs = [];
        foreach ($cats as $c) {
            $catModel = Category::updateOrCreate(
                ['slug' => $c['slug']],
                [
                    'name' => $c['name'],
                    'icon' => $c['icon'] ?? 'bi-grid-fill',
                    'description' => $c['description'] ?? null,
                ]
            );
            $syncedSlugs[] = $c['slug'];
            echo "Category saved: {$c['name']} (Local ID: {$catModel->id}, Remote ID: {$c['id']})\n";
        }

        // Hapus kategori yang tidak ada dalam API (seperti hidden-gem dan alam-bebas)
        if (!empty($syncedSlugs)) {
            $deleted = Category::whereNotIn('slug', $syncedSlugs)->delete();
            if ($deleted > 0) {
                echo "Cleaned up {$deleted} obsolete categories (e.g. hidden-gem, alam-bebas).\n";
            }
        }
    } else {
        echo "Failed to fetch categories: " . $catRes->status() . "\n";
    }
} catch (\Exception $e) {
    echo "Category fetch error: " . $e->getMessage() . "\n";
}

echo "Fetching destinations from {$baseUrl}/destinations ...\n";
try {
    $destRes = Http::withHeaders($httpHeaders)->timeout(15)->get("{$baseUrl}/destinations");
    if ($destRes->successful() && isset($destRes->json()['data'])) {
        $destList = $destRes->json()['data'];
        echo "Found " . count($destList) . " destinations.\n";
        
        $fallbackImages = [
            'baturraden' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
            'lokawisata' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1200&q=80',
            'cipendok' => 'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=1200&q=80',
            'sunyi' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
            'masjid' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1200&q=80',
            'museum' => 'https://images.unsplash.com/photo-1566127444979-b3d2b654e3d7?auto=format&fit=crop&w=1200&q=80',
            'pratistha' => 'https://images.unsplash.com/photo-1484557052118-f32bd25b45b5?auto=format&fit=crop&w=1200&q=80',
            'mendoan' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80',
            'jatmiko' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80',
            'kost' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80',
        ];

        foreach ($destList as $d) {
            $catSlug = $d['category']['slug'] ?? 'alam';
            $cat = Category::where('slug', $catSlug)->first() ?? Category::first();

            // Match destination by slug or partial name
            $existing = Destination::where('slug', $d['slug'])
                ->orWhere('name', 'like', '%' . explode(' ', $d['name'])[0] . '%')
                ->first();

            $img = $d['thumbnail_url'] ?? ($d['thumbnail'] ?? null);
            if (!$img && $existing && !empty($existing->image)) {
                $img = $existing->image;
            }
            if (!$img) {
                foreach ($fallbackImages as $key => $fbImg) {
                    if (stripos($d['name'], $key) !== false || stripos($d['slug'], $key) !== false) {
                        $img = $fbImg;
                        break;
                    }
                }
            }
            if (!$img) {
                $img = 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80';
            }

            Destination::updateOrCreate(
                ['slug' => $d['slug']],
                [
                    'category_id' => $cat->id,
                    'name' => $d['name'],
                    'badge_label' => $cat->name ?? 'Destinasi Banyumas',
                    'description' => $d['description'] ?? 'Destinasi wisata unggulan di Kabupaten Banyumas.',
                    'location' => $d['address'] ?? 'Kabupaten Banyumas',
                    'subdistrict' => explode(',', $d['address'] ?? 'Baturraden')[0],
                    'address_full' => $d['address'] ?? 'Kabupaten Banyumas, Jawa Tengah',
                    'price' => (int) ($d['price'] ?? 0),
                    'price_label' => ((int) ($d['price'] ?? 0) > 0) ? '/ orang' : 'Gratis',
                    'price_type_title' => ((int) ($d['price'] ?? 0) > 0) ? 'TIKET MASUK' : 'GRATIS',
                    'rating' => !empty($d['rating_avg']) && (float)$d['rating_avg'] > 0 ? (float)$d['rating_avg'] : 4.8,
                    'reviews_count' => !empty($d['reviews_count']) && (int)$d['reviews_count'] > 0 ? (int)$d['reviews_count'] : 120,
                    'image' => $img,
                    'gallery' => $existing->gallery ?? [
                        $img,
                        'https://images.unsplash.com/photo-1511497584788-87676104235f?auto=format&fit=crop&w=1200&q=80',
                        'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1200&q=80',
                    ],
                    'facilities' => $existing->facilities ?? ['Toilet Bersih', 'Parkir Luas', 'Musholla', 'Warung Makan', 'Penginapan'],
                    'highlights' => $existing->highlights ?? [
                        'Pemandangan asri di kawasan Banyumas',
                        'Fasilitas bersih dan nyaman',
                        'Akses mudah dijangkau kendaraan',
                    ],
                    'type' => $catSlug === 'kuliner' ? 'kuliner' : 'ticket',
                    'button_label' => 'Lihat Detail >',
                    'button_class' => 'btn-slate-soft',
                    'is_featured' => (bool) ($d['is_popular'] ?? false),
                    'open_hours' => $d['opening_hours'] ?? '08:00 - 17:00 WIB',
                    'temperature' => '20° - 24° C',
                ]
            );
            echo "Synced: {$d['name']}\n";
        }

        // Hapus destinasi lama / duplikat yang sudah tidak ada di API
        $activeSlugs = array_column($destList, 'slug');
        if (!empty($activeSlugs)) {
            $deletedDest = Destination::whereNotIn('slug', $activeSlugs)->delete();
            if ($deletedDest > 0) {
                echo "Cleaned up {$deletedDest} obsolete/duplicate destinations.\n";
            }
        }

        echo "SUCCESS: All data synced from new ngrok API.\n";
    } else {
        echo "Failed to fetch destinations: " . $destRes->status() . "\n";
    }
} catch (\Exception $e) {
    echo "Destination fetch error: " . $e->getMessage() . "\n";
}
