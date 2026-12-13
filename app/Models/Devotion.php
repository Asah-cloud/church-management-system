<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image_path',
        'devotion_date',
        'is_published',
    ];

    protected $casts = [
        'devotion_date' => 'date',
        'is_published' => 'boolean',
    ];

    /**
     * Scope to get only published devotions, newest first.
     */
    public function scopeVisible($query)
    {
        return $query->where('is_published', true)->latest('devotion_date');
    }
}