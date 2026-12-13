<?php

namespace App\Notifications;

use App\Notifications\Channels\ArkeselSmsChannel;
use Illuminate\Notifications\Notification;

class SmsAnnouncementNotification extends Notification
{
    public function __construct(private readonly string $message) {}

    public function via($notifiable): array
    {
        return [ArkeselSmsChannel::class];
    }

    public function toArkesel($notifiable): array
    {
        return [
            'phone' => $notifiable->phone,
            'message' => $this->message,
        ];
    }
}
