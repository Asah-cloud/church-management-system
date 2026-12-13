<?php

namespace App\Notifications;

use App\Notifications\Channels\ArkeselSmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeMemberNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function via($notifiable): array
    {
        return [ArkeselSmsChannel::class];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to the Church Family!')
            ->greeting("Welcome, {$notifiable->first_name}!")
            ->line("Your registration was successful. Your Parish ID is: {$notifiable->parish_id}")
            ->line('You can log in anytime to view announcements, manage your profile, and more.')
            ->action('Go to Portal', route('member.login'))
            ->line('God bless you!');
    }

    /**
     * Data used by our custom ArkeselSmsChannel — kept short since
     * SMS is billed per 160-character segment.
     */
    public function toArkesel($notifiable): array
    {
        return [
            'phone' => $notifiable->phone,
            'message' => "Welcome, {$notifiable->first_name} {$notifiable->surname}! Your registration is complete. Visit the login page to access your portal: " . route('member.login') . ". Parish ID: {$notifiable->parish_id}. God bless you!",
        ];
    }
}
