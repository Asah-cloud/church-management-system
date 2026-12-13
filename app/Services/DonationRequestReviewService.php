<?php

namespace App\Services;

use App\Jobs\SendDonationPaymentConfirmation;
use App\Jobs\SendDonationPaymentRejection;
use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * Centralises staff review of member-submitted donation requests.
 *
 * Keeping approval and rejection here ensures every Filament action follows
 * the same rules: one review only, an audit trail, and a queued SMS outcome.
 */
class DonationRequestReviewService
{
    public function approve(DonationRequest $donationRequest, User $reviewer, string $receivedDate, string $reviewNotes): Donation
    {
        // Lock the request while reviewing it so two staff users cannot approve
        // the same payment and accidentally create duplicate donations.
        $donation = DB::transaction(function () use ($donationRequest, $reviewer, $receivedDate, $reviewNotes): Donation {
            $request = DonationRequest::query()
                ->lockForUpdate()
                ->findOrFail($donationRequest->id);

            if (! $request->isPending()) {
                throw new LogicException('This donation request has already been reviewed.');
            }

            // Only an approved request becomes an official donation and is
            // therefore visible in reports and the member's giving history.
            $donation = Donation::create([
                'member_id' => $request->member_id,
                'category' => $request->category,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'date' => $receivedDate,
                'notes' => $this->donationNotes($request, $reviewNotes),
            ]);

            $request->update([
                'status' => DonationRequest::STATUS_APPROVED,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'review_notes' => $reviewNotes,
                'donation_id' => $donation->id,
            ]);

            return $donation;
        });

        SendDonationPaymentConfirmation::dispatch($donationRequest->id);

        return $donation;
    }

    public function reject(DonationRequest $donationRequest, User $reviewer, string $reviewNotes): void
    {
        // Rejected requests remain in the audit trail but never create a
        // Donation record. The required review note explains the decision.
        DB::transaction(function () use ($donationRequest, $reviewer, $reviewNotes): void {
            $request = DonationRequest::query()
                ->lockForUpdate()
                ->findOrFail($donationRequest->id);

            if (! $request->isPending()) {
                throw new LogicException('This donation request has already been reviewed.');
            }

            $request->update([
                'status' => DonationRequest::STATUS_REJECTED,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'review_notes' => $reviewNotes,
            ]);
        });

        SendDonationPaymentRejection::dispatch($donationRequest->id);
    }

    private function donationNotes(DonationRequest $request, string $reviewNotes): string
    {
        return collect([
            "Confirmed from member donation request #{$request->id}.",
            $request->transaction_reference ? "Payment reference: {$request->transaction_reference}" : null,
            $request->notes ? "Member note: {$request->notes}" : null,
            "Staff review: {$reviewNotes}",
        ])->filter()->implode(PHP_EOL);
    }
}
