<?php

namespace App\Jobs;

use App\Models\DonationRequest;
use App\Notifications\Channels\ArkeselSmsChannel;
use App\Notifications\DonationPaymentConfirmedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Delivers the member-facing SMS after a staff member has confirmed payment.
 * The job re-checks status and the linked Donation record so an old/retried job
 * cannot send a confirmation for a request that was never approved.
 */
class SendDonationPaymentConfirmation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $donationRequestId)
    {
    }

    public function handle(ArkeselSmsChannel $smsChannel): void
    {
        $donationRequest = DonationRequest::query()
            ->with(['member', 'donation'])
            ->find($this->donationRequestId);

        if (! $donationRequest || $donationRequest->status !== DonationRequest::STATUS_APPROVED || ! $donationRequest->donation) {
            return;
        }

        $smsChannel->send(
            $donationRequest->member,
            new DonationPaymentConfirmedNotification($donationRequest),
        );
    }
}
