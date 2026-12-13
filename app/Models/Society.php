<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Society extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'general' => 'Society',
        'youth' => 'Youth Society',
    ];

    protected $fillable = [
        'name',
        'category',
        'description',
    ];

    // Members that belong to this society, including the pivot's extra columns
    public function members()
{
    return $this->belongsToMany(Member::class, 'member_society')
        ->withPivot(['membership_number', 'position_held', 'date_started', 'date_ended', 'is_current'])
        ->withTimestamps();
}

    public function serviceNotes()
    {
        return $this->hasMany(SocietyServiceNote::class);
    }
    
}
