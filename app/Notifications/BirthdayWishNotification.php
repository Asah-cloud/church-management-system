<?php

namespace App\Notifications;

use App\Notifications\Channels\ArkeselSmsChannel;
use Illuminate\Notifications\Notification;

class BirthdayWishNotification extends Notification
{
    public function via($notifiable): array
    {
        return [ArkeselSmsChannel::class];
    }

    public function toArkesel($notifiable): array
    {
        return [
            'phone' => $notifiable->phone,
            'message' => "Happy Birthday, {$notifiable->first_name}! May God bless you with joy, good health, and a beautiful year ahead. - OLQP Madina",
        ];
    }
}
