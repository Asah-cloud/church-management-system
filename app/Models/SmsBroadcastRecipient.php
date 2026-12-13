<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsBroadcastRecipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'sms_broadcast_id',
        'member_id',
        'phone',
        'status',
        'error_message',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function broadcast()
    {
        return $this->belongsTo(SmsBroadcast::class, 'sms_broadcast_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
