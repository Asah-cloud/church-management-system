<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MinistryServiceNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'ministry_id',
        'position_held',
        'date_started',
        'date_ended',
        'achievements',
    ];

    protected $casts = [
        'date_started' => 'date',
        'date_ended' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function ministry()
    {
        return $this->belongsTo(Ministry::class);
    }
}
