<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirthdayWish extends Model
{
    protected $fillable = [
        'member_id',
        'year',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'year' => 'integer',
        ];
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
