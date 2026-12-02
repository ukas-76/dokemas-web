<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'slug',
        'badge_label',
        'description',
        'location',
        'subdistrict',
        'address_full',
        'price',
        'rating',
        'reviews_count',
        'image',
        'gallery',
        'facilities',
        'highlights',
        'type',
        'price_label',
        'price_type_title',
        'button_label',
        'button_class',
        'is_featured',
        'status',
        'remote_destination_id',
        'open_hours',
        'temperature',
        'latitude',
        'longitude',
        'access_directions',
        'maps_url',
        'is_24_hours',
        'phone',
        'cs_phone',
        'npwp',
        'environmental_permit',
        'land_status',
        'file_supporting',
    ];

    protected $casts = [
        'gallery' => 'array',
        'facilities' => 'array',
        'highlights' => 'array',
        'is_featured' => 'boolean',
        'is_24_hours' => 'boolean',
        'price' => 'integer',
        'rating' => 'float',
        'reviews_count' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('status', 'public')->latest();
    }

    /**
     * Hitung ulang rating rata-rata dan total ulasan dari database
     */
    public function recalculateRating(): void
    {
        $reviews = $this->reviews()->get();
        $count = $reviews->count();
        if ($count > 0) {
            $avg = round($reviews->avg('rating'), 1);
            $this->update([
                'rating' => $avg,
                'reviews_count' => $count,
            ]);
        } else {
            $this->update([
                'rating' => 0,
                'reviews_count' => 0,
            ]);
        }
    }

    /**
     * Helper accessor for category_name
     */
    public function getCategoryNameAttribute(): string
    {
        return $this->category ? $this->category->name : 'Wisata Banyumas';
    }

    /**
     * Helper accessor for category_slug
     */
    public function getCategorySlugAttribute(): string
    {
        return $this->category ? $this->category->slug : 'wisata';
    }

    /**
     * Accessor untuk URL Gambar Utama (dengan fallback aman & proxy cache backend ngrok)
     */
    public function getImageAttribute($value): string
    {
        if (empty($value)) {
            return asset('images/gunung-selamet.jpg');
        }

        // Jika URL mengarah ke storage backend (ngrok atau easypanel)
        if (str_contains($value, '/storage/')) {
            $parts = explode('/storage/', $value);
            $cleanPath = ltrim(end($parts), '/');

            // Jika sudah ada di cache lokal public, gunakan langsung
            if (file_exists(public_path('images/remote_cache/' . $cleanPath))) {
                return asset('images/remote_cache/' . $cleanPath);
            }

            return url('/backend-storage/' . $cleanPath);
        }

        return $value;
    }

    /**
     * Accessor untuk Galeri Gambar
     */
    public function getGalleryAttribute($value): array
    {
        $gallery = is_string($value) ? json_decode($value, true) : ($value ?: []);
        if (!is_array($gallery)) {
            $gallery = [];
        }

        return array_map(function ($url) {
            if (str_contains($url, '/storage/')) {
                $parts = explode('/storage/', $url);
                $cleanPath = ltrim(end($parts), '/');

                if (file_exists(public_path('images/remote_cache/' . $cleanPath))) {
                    return asset('images/remote_cache/' . $cleanPath);
                }

                return url('/backend-storage/' . $cleanPath);
            }
            return $url;
        }, $gallery);
    }

    public function getThumbnailUrlAttribute(): string
    {
        return $this->image;
    }

    public function getRatingAvgAttribute(): float
    {
        return ($this->reviews_count > 0 && (float)$this->rating > 0) ? (float) $this->rating : 0.0;
    }

    public function getAddressAttribute(): string
    {
        return $this->address_full ?? $this->location;
    }

    public function getOpeningHoursAttribute(): string
    {
        return $this->open_hours ?? '07:00 - 17:00 WIB';
    }

    public function getIsPopularAttribute(): bool
    {
        return (bool) $this->is_featured;
    }

    /**
     * Ekstrak koordinat (lat, lng) yang akurat dari URL Google Maps (termasuk short link maps.app.goo.gl).
     */
    public static function extractCoordinatesFromUrl(?string $url, bool $allowRemoteRedirect = false): ?array
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if ($coords = static::parseCoordinatesFromUrlString($url)) {
            return $coords;
        }

        if ($allowRemoteRedirect && (str_contains($url, 'maps.app.goo.gl') || str_contains($url, 'goo.gl/maps') || str_contains($url, 'g.co/'))) {
            $cacheKey = 'maps_url_coords_' . md5($url);
            $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if (is_array($cached) && isset($cached['lat'], $cached['lng'])) {
                return $cached;
            }

            try {
                $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->withOptions(['allow_redirects' => ['max' => 5, 'track_redirects' => true]])
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                    ->connectTimeout(2)
                    ->timeout(4)
                    ->get($url);

                $effectiveUrl = (string) $response->effectiveUri();
                if ($coords = static::parseCoordinatesFromUrlString($effectiveUrl)) {
                    \Illuminate\Support\Facades\Cache::put($cacheKey, $coords, now()->addDays(7));
                    return $coords;
                }
            } catch (\Throwable $e) {
                // Abaikan jika gagal resolve short link
            }
        }

        return null;
    }

    private static function parseCoordinatesFromUrlString(string $url): ?array
    {
        $decoded = urldecode($url);

        // Prioritas 1: Koordinat pin persis dari parameter Google Maps (!3dLAT!4dLNG)
        if (preg_match('/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $decoded, $m)) {
            return static::validateCoordinatePair((float) $m[1], (float) $m[2]);
        }

        // Prioritas 2: Koordinat tengah peta (/@LAT,LNG)
        if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $decoded, $m)) {
            return static::validateCoordinatePair((float) $m[1], (float) $m[2]);
        }

        // Prioritas 3: Parameter query (?q=LAT,LNG atau ?ll=LAT,LNG)
        if (preg_match('/[?&](?:q|query|ll)=(-?\d+\.\d+),\s*(-?\d+\.\d+)/', $decoded, $m)) {
            return static::validateCoordinatePair((float) $m[1], (float) $m[2]);
        }

        return null;
    }

    private static function validateCoordinatePair(float $lat, float $lng): ?array
    {
        if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180 && ($lat != 0.0 || $lng != 0.0)) {
            return ['lat' => $lat, 'lng' => $lng];
        }
        return null;
    }
}
