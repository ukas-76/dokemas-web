<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'user_id',
        'user_name',
        'user_avatar',
        'user_badge',
        'rating',
        'comment',
        'status',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Nama penulis ulasan
     */
    public function getAuthorNameAttribute(): string
    {
        if ($this->user && !empty($this->user->name)) {
            return $this->user->name;
        }

        return $this->user_name ?: 'Wisatawan Banyumas';
    }

    /**
     * Inisial dua huruf untuk avatar jika tidak ada foto
     */
    public function getInitialsAttribute(): string
    {
        $name = trim($this->author_name);
        $parts = preg_split('/\s+/', $name);
        if (count($parts) >= 2) {
            return strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }

        return strtoupper(mb_substr($name, 0, 2));
    }

    /**
     * Waktu relatif Indonesia
     */
    public function getTimeAgoAttribute(): string
    {
        if (!$this->created_at) {
            return 'Baru saja';
        }

        return $this->created_at->diffForHumans();
    }
}
