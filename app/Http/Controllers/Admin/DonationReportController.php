<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DonationReportController extends Controller
{
    public function download(Request $request)
    {
        abort_unless($request->user()?->canManageDonations(), 403);

        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'until' => ['nullable', 'date', 'after_or_equal:from'],
            'category' => ['nullable', Rule::in(array_keys(Donation::CATEGORIES))],
            'payment_method' => ['nullable', Rule::in(array_keys(Donation::PAYMENT_METHODS))],
        ]);

        $donations = Donation::query()
            ->with('member')
            ->when($validated['from'] ?? null, fn ($query, string $date) => $query->whereDate('date', '>=', $date))
            ->when($validated['until'] ?? null, fn ($query, string $date) => $query->whereDate('date', '<=', $date))
            ->when($validated['category'] ?? null, fn ($query, string $category) => $query->where('category', $category))
            ->when($validated['payment_method'] ?? null, fn ($query, string $method) => $query->where('payment_method', $method))
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $total = (float) $donations->sum('amount');
        $categoryTotals = $donations
            ->groupBy('category')
            ->map(fn ($items): float => (float) $items->sum('amount'))
            ->sortDesc();
        $paymentTotals = $donations
            ->groupBy('payment_method')
            ->map(fn ($items): float => (float) $items->sum('amount'))
            ->sortDesc();

        $pdf = Pdf::loadView('reports.donations-pdf', [
            'donations' => $donations,
            'total' => $total,
            'categoryTotals' => $categoryTotals,
            'paymentTotals' => $paymentTotals,
            'filters' => $validated,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('donations-report-'.now()->format('Y-m-d').'.pdf');
    }
}
