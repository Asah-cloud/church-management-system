<?php

namespace App\Notifications;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Notifications\Channels\ArkeselSmsChannel;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class DonationPaymentConfirmedNotification extends Notification
{
    public function __construct(private readonly DonationRequest $donationRequest)
    {
    }

    public function via($notifiable): array
    {
        return [ArkeselSmsChannel::class];
    }

    public function toArkesel($notifiable): array
    {
        $donation = $this->donationRequest->donation;
        $category = Donation::CATEGORIES[$this->donationRequest->category] ?? $this->donationRequest->category;
        $amount = number_format((float) $this->donationRequest->amount, 2);
        $note = Str::limit(trim(preg_replace('/\s+/', ' ', (string) $this->donationRequest->review_notes)), 220, '...');

        return [
            'phone' => $notifiable->phone,
            'message' => "OLQP: Your {$category} donation of GHS {$amount} has been confirmed. Receipt: {$donation->receipt_number}. Note: {$note}.!",
        ];
    }
}
