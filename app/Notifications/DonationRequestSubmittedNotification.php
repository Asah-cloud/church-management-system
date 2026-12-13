<?php

namespace App\Notifications;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Notifications\Channels\ArkeselSmsChannel;
use Illuminate\Notifications\Notification;

class DonationRequestSubmittedNotification extends Notification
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
        $member = $this->donationRequest->member;
        $category = Donation::CATEGORIES[$this->donationRequest->category] ?? $this->donationRequest->category;
        $amount = number_format((float) $this->donationRequest->amount, 2);

        return [
            'phone' => $notifiable->phone,
            'message' => "OLQP: {$member->full_name} ({$member->parish_id}) submitted a {$category} donation request for GHS {$amount}. Review it in Donations > Donation Requests.",
        ];
    }
}
