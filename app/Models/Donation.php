<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Donation extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'harvest' => 'Harvest',
        'youth_harvest' => 'Youth Harvest',
        'building_fund' => 'Building Fund',
        'thanksgiving' => 'Thanksgiving',
        'welfare' => 'Welfare Contribution',
        'donation' => 'General Donation',
    ];

    public const PAYMENT_METHODS = [
        'cash' => 'Cash',
        'mobile_money' => 'Mobile Money',
        'bank_transfer' => 'Bank Transfer',
        'cheque' => 'Cheque',
    ];

    protected $fillable = [
        'member_id',
        'donor_name',
        'category',
        'amount',
        'payment_method',
        'date',
        'receipt_number',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function donationRequest()
    {
        return $this->hasOne(DonationRequest::class);
    }

    /**
     * Auto-generates a sequential receipt number on creation,
     * e.g. RCT-2026-0001, unless one was explicitly set.
     */
    protected static function booted(): void
    {
        static::creating(function (Donation $donation) {
            if (! $donation->receipt_number) {
                $donation->receipt_number = static::generateReceiptNumber();
            }
        });
    }

    protected static function generateReceiptNumber(): string
    {
        $year = now()->year;

        return DB::transaction(function () use ($year) {
            $last = static::where('receipt_number', 'like', "RCT-{$year}-%")
                ->lockForUpdate()
                ->orderByDesc('receipt_number')
                ->first();

            $next = $last ? ((int) substr($last->receipt_number, -4)) + 1 : 1;

            return sprintf('RCT-%d-%04d', $year, $next);
        });
    }

    /**
     * Display-friendly donor name, whether they're a registered member
     * or a walk-in/anonymous giver.
     */
    public function getDonorDisplayNameAttribute(): string
    {
        if ($this->member) {
            return "{$this->member->first_name} {$this->member->surname}";
        }

        return $this->donor_name ?: 'Anonymous';
    }
}
