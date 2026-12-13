<?php

namespace App\Jobs;

use App\Models\DonationRequest;
use App\Models\DonationAlertSetting;
use App\Notifications\Channels\ArkeselSmsChannel;
use App\Notifications\DonationRequestSubmittedNotification;
use App\Support\PhoneNumber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

/**
 * Sends the configured parish finance contact an SMS when a member submits a
 * donation request. The destination is read at execution time, so staff can
 * update the alert number in Filament without redeploying the application.
 */
class SendDonationRequestAlert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $donationRequestId)
    {
    }

    public function handle(ArkeselSmsChannel $smsChannel): void
    {
        // The database setting takes priority; the environment value provides
        // a safe fallback for a newly deployed system before staff configure it.
        $alertPhone = DonationAlertSetting::current()->donation_alert_phone
            ?: config('services.arkesel.donation_alert_phone');

        if (blank($alertPhone)) {
            Log::warning('Donation request SMS alert skipped: no alert phone is configured.', [
                'donation_request_id' => $this->donationRequestId,
            ]);

            return;
        }

        try {
            $phone = PhoneNumber::normalize($alertPhone);
        } catch (InvalidArgumentException $exception) {
            Log::error('Donation request SMS alert skipped: configured alert phone is invalid.', [
                'donation_request_id' => $this->donationRequestId,
                'error' => $exception->getMessage(),
            ]);

            return;
        }

        $donationRequest = DonationRequest::query()->with('member')->find($this->donationRequestId);

        if (! $donationRequest) {
            return;
        }

        $recipient = (object) ['phone' => $phone];

        $smsChannel->send($recipient, new DonationRequestSubmittedNotification($donationRequest));
    }
}
