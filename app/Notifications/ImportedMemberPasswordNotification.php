<?php

namespace App\Notifications;

use App\Notifications\Channels\ArkeselSmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class ImportedMemberPasswordNotification extends Notification implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public function __construct(private readonly string $temporaryPassword)
    {
        $this->afterCommit();
    }

    public function via($notifiable): array
    {
        return [ArkeselSmsChannel::class];
    }

    public function toArkesel($notifiable): array
    {
        return [
            'phone' => $notifiable->phone,
            'message' => "OLQP Portal: Hi {$notifiable->first_name}. Temporary password: {$this->temporaryPassword}. Sign in with your phone or email and change it immediately. Do not share it.",
        ];
    }
}
