<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'attachment_path',
        'image_path',
        'is_published',
        'expires_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Scope to get only currently visible announcements,
     * ordered newest first (latest takes priority, as requested).
     */
    public function scopeVisible($query)
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest(); // orders by created_at descending
    }

    public function smsBroadcasts()
    {
        return $this->hasMany(SmsBroadcast::class);
    }
}
