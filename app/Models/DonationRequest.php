<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A member's request for staff to verify an intended donation payment.
 *
 * It becomes an official Donation only after approval. Keeping both records
 * preserves the original request, payment proof/reference, reviewer, and any
 * rejection note for audit purposes.
 */
class DonationRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING => 'Pending verification',
        self::STATUS_APPROVED => 'Confirmed',
        self::STATUS_REJECTED => 'Not confirmed',
    ];

    protected $fillable = [
        'member_id',
        'category',
        'amount',
        'payment_method',
        'transaction_reference',
        'payment_proof_path',
        'notes',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'donation_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'reviewed_at' => 'datetime',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
