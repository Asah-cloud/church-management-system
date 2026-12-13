<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Jobs\SendDonationRequestAlert;
use App\Models\Donation;
use App\Models\DonationAccount;
use App\Models\DonationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Displays confirmed donations and receives payment-verification requests.
 *
 * A member request is not an official donation receipt. Staff must first
 * verify payment; the review service then creates the financial Donation row.
 */
class DonationHistoryController extends Controller
{
    public function index()
    {
        $member = Auth::guard('member')->user();

        $donations = $member
            ->donations()
            ->orderByDesc('date')
            ->get();

        $total = $donations->sum('amount');
        $donationRequests = $member->donationRequests()
            ->latest()
            ->get();
        $donationAccounts = DonationAccount::active()
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('member.donations.index', compact('donations', 'total', 'donationRequests', 'donationAccounts'));
    }

    public function storeRequest(Request $request)
    {
        $member = Auth::guard('member')->user();
        $validated = $this->validatedRequest($request, $member->id);

        // Proof is kept on Laravel's private disk, not in public storage. Only
        // an authorised staff controller may stream it for verification.
        $proofPath = $request->hasFile('payment_proof')
            ? $request->file('payment_proof')->store("donation-proofs/{$member->id}", 'local')
            : null;
        unset($validated['payment_proof']);

        $donationRequest = DB::transaction(function () use ($member, $validated, $proofPath): DonationRequest {
            return $member->donationRequests()->create([
                ...$validated,
                'payment_proof_path' => $proofPath,
                'status' => DonationRequest::STATUS_PENDING,
            ]);
        });

        // Queue the staff SMS only after the request is safely committed, so
        // staff never receive an alert for data that later rolls back.
        SendDonationRequestAlert::dispatch($donationRequest->id)->afterCommit();

        return redirect()->route('member.donations.index')
            ->with('success', 'Your donation request has been submitted for payment verification. It will appear in your giving history after staff confirmation.');
    }

    /**
     * Require a transaction reference for non-cash payments. Reference values
     * are unique per member, because providers may reuse formats across users.
     */
    private function validatedRequest(Request $request, int $memberId): array
    {
        return $request->validate([
            'category' => ['required', Rule::in(array_keys(Donation::CATEGORIES))],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'payment_method' => ['required', Rule::in(array_keys(Donation::PAYMENT_METHODS))],
            'transaction_reference' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf($request->input('payment_method') !== 'cash'),
                Rule::unique('donation_requests', 'transaction_reference')
                    ->where(fn ($query) => $query->where('member_id', $memberId)),
            ],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
