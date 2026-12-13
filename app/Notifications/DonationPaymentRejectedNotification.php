<?php

namespace App\Notifications;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Notifications\Channels\ArkeselSmsChannel;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class DonationPaymentRejectedNotification extends Notification
{
    public function __construct(private readonly DonationRequest $donationRequest) {}

    public function via($notifiable): array
    {
        return [ArkeselSmsChannel::class];
    }

    public function toArkesel($notifiable): array
    {
        $category = Donation::CATEGORIES[$this->donationRequest->category] ?? $this->donationRequest->category;
        $amount = number_format((float) $this->donationRequest->amount, 2);
        $note = Str::limit(trim(preg_replace('/\s+/', ' ', (string) $this->donationRequest->review_notes)), 180, '...');

        return [
            'phone' => $notifiable->phone,
            'message' => "OLQP: Your {$category} donation request of GHS {$amount} could not be confirmed. Note: {$note}. Please contact the parish office if needed.",
        ];
    }
}
