<?php

namespace App\Jobs;

use App\Models\DonationRequest;
use App\Notifications\Channels\ArkeselSmsChannel;
use App\Notifications\DonationPaymentRejectedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Delivers the member-facing SMS after payment could not be confirmed. As with
 * approval, the job re-checks the final database state before sending.
 */
class SendDonationPaymentRejection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $donationRequestId) {}

    public function handle(ArkeselSmsChannel $smsChannel): void
    {
        $donationRequest = DonationRequest::query()
            ->with('member')
            ->find($this->donationRequestId);

        if (! $donationRequest || $donationRequest->status !== DonationRequest::STATUS_REJECTED) {
            return;
        }

        $smsChannel->send(
            $donationRequest->member,
            new DonationPaymentRejectedNotification($donationRequest),
        );
    }
}
