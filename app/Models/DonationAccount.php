<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationAccount extends Model
{
    use HasFactory;

    public const THEMES = [
        'parish' => 'Parish - stained glass',
        'youth' => 'Youth - navy and gold',
        'navy' => 'Classic navy',
    ];

    protected $fillable = [
        'title',
        'subtitle',
        'payment_details',
        'instructions',
        'theme',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'payment_details' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
