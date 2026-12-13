<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationRequest;
use Illuminate\Support\Facades\Storage;

class DonationRequestProofController extends Controller
{
    public function __invoke(DonationRequest $donationRequest)
    {
        abort_unless(auth()->user()?->canManageDonations(), 403);
        abort_unless($donationRequest->payment_proof_path, 404);
        abort_unless(Storage::disk('local')->exists($donationRequest->payment_proof_path), 404);

        $extension = pathinfo($donationRequest->payment_proof_path, PATHINFO_EXTENSION) ?: 'file';

        return Storage::disk('local')->download(
            $donationRequest->payment_proof_path,
            "donation-payment-proof-{$donationRequest->id}.{$extension}",
        );
    }
}
