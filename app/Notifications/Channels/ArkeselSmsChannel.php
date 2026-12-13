<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Laravel notification channel that translates application notifications into
 * Arkesel SMS API calls. Notification classes provide only a phone and text,
 * keeping provider-specific HTTP details in one tested location.
 */
class ArkeselSmsChannel
{
    /**
     * Sends the notification's SMS via Arkesel's v1 API
     * (GET-based, as provided for this account).
     */
    public function send($notifiable, Notification $notification): void
    {
        $data = $notification->toArkesel($notifiable);

        $phone = $data['phone'] ?? null;
        $message = $data['message'] ?? null;

        if (! $phone || ! $message) {
            return;
        }

        $apiKey = config('services.arkesel.api_key');

        if (! $apiKey) {
            Log::warning('Arkesel SMS not sent: no API key configured.', ['phone' => $phone]);

            throw new \RuntimeException('Arkesel SMS is not configured.');
        }

        try {
        // A timeout prevents a provider outage from holding a PHP worker
        // indefinitely. Throwing preserves the failure for queue/log handling.
        $response = Http::timeout(15)->get('https://sms.arkesel.com/sms/api', [
                'action' => 'send-sms',
                'api_key' => $apiKey,
                'to' => $phone,
                'from' => config('services.arkesel.sender_id'),
                'sms' => $message,
            ]);

            $response->throw();

            Log::info('Arkesel SMS response.', [
                'phone' => $phone,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Arkesel SMS failed to send.', ['error' => $e->getMessage(), 'phone' => $phone]);

            throw $e;
        }
    }
}
