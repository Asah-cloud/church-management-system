<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Committee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function members()
    {
        return $this->belongsToMany(Member::class, 'member_committee')
            ->withPivot(['date_started', 'date_ended', 'is_current'])
            ->withTimestamps();
    }
}