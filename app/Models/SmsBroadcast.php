<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Parent audit record for one announcement SMS run. Its recipient rows track
 * delivery independently, while the counters and status give staff a concise
 * broadcast-level summary in Filament.
 */
class SmsBroadcast extends Model
{
    use HasFactory;

    protected $fillable = [
        'announcement_id',
        'sent_by',
        'title',
        'message',
        'membership_statuses',
        'audience_type',
        'audience_ids',
        'audience_label',
        'status',
        'recipient_count',
        'sent_count',
        'failed_count',
        'sent_at',
    ];

    protected $casts = [
        'membership_statuses' => 'array',
        'audience_ids' => 'array',
        'sent_at' => 'datetime',
    ];

    public function announcement()
    {
        return $this->belongsTo(Announcement::class);
    }

    public function sentBy()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public function recipients()
    {
        return $this->hasMany(SmsBroadcastRecipient::class);
    }

    public function getAudienceDisplayAttribute(): string
    {
        if (filled($this->audience_label)) {
            return $this->audience_label;
        }

        if ($this->membership_statuses) {
            return collect($this->membership_statuses)
                ->map(fn (string $status) => str($status)->replace('_', ' ')->title())
                ->implode(', ');
        }

        return 'All members';
    }
}
