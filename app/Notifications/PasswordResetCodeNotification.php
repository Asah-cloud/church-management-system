<?php

namespace App\Notifications;

use App\Notifications\Channels\ArkeselSmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PasswordResetCodeNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly string $code)
    {
    }

    public function via($notifiable): array
    {
        return [ArkeselSmsChannel::class];
    }

    public function toArkesel($notifiable): array
    {
        return [
            'phone' => $notifiable->phone,
            'message' => "OLQP password reset code: {$this->code}. It expires in 15 minutes. Do not share this code.",
        ];
    }
}
