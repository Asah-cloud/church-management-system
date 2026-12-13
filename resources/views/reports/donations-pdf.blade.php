<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 28px 28px 36px; }
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 10px; }
        h1, h2, p { margin: 0; }
        .header { border-bottom: 2px solid #b8862f; padding-bottom: 12px; margin-bottom: 16px; }
        .eyebrow { color: #9a6d19; font-size: 9px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        h1 { color: #172033; font-size: 20px; margin-top: 4px; }
        .muted { color: #6b7280; margin-top: 4px; }
        .filters { margin: 10px 0 14px; padding: 8px 10px; background: #f8fafc; border: 1px solid #e5e7eb; }
        .summary { width: 100%; border-collapse: separate; border-spacing: 7px 0; margin: 0 -7px 16px; }
        .summary td { width: 25%; padding: 9px; border: 1px solid #e5e7eb; vertical-align: top; }
        .summary-label { color: #6b7280; font-size: 8px; text-transform: uppercase; }
        .summary-value { color: #172033; font-size: 14px; font-weight: bold; margin-top: 4px; }
        .section-title { color: #172033; font-size: 12px; margin: 15px 0 7px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #172033; color: #ffffff; font-size: 8px; text-align: left; padding: 7px 6px; text-transform: uppercase; }
        table.data td { border: 1px solid #e5e7eb; padding: 7px 6px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .right { text-align: right; }
        .breakdowns { width: 100%; border-collapse: separate; border-spacing: 10px 0; margin: 0 -10px; }
        .breakdowns td { width: 50%; vertical-align: top; }
        .empty { color: #6b7280; font-style: italic; padding: 12px; border: 1px solid #e5e7eb; }
        .footer { position: fixed; bottom: -20px; left: 0; right: 0; color: #6b7280; font-size: 8px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <p class="eyebrow">Parish finance</p>
        <h1>Donations Report</h1>
        <p class="muted">Generated {{ now()->format('j F Y, g:i A') }}</p>
    </div>

    <div class="filters">
        <strong>Report filters:</strong>
        {{ $filters['from'] ?? 'All dates' }} to {{ $filters['until'] ?? 'today' }}
        &nbsp;|&nbsp; {{ isset($filters['category']) ? \App\Models\Donation::CATEGORIES[$filters['category']] : 'All categories' }}
        &nbsp;|&nbsp; {{ isset($filters['payment_method']) ? \App\Models\Donation::PAYMENT_METHODS[$filters['payment_method']] : 'All payment methods' }}
    </div>

    <table class="summary">
        <tr>
            <td><p class="summary-label">Total received</p><p class="summary-value">GH₵{{ number_format($total, 2) }}</p></td>
            <td><p class="summary-label">Donation records</p><p class="summary-value">{{ number_format($donations->count()) }}</p></td>
            <td><p class="summary-label">Average donation</p><p class="summary-value">GH₵{{ number_format($donations->count() ? $total / $donations->count() : 0, 2) }}</p></td>
            <td><p class="summary-label">Registered member giving</p><p class="summary-value">GH₵{{ number_format($donations->whereNotNull('member_id')->sum('amount'), 2) }}</p></td>
        </tr>
    </table>

    <table class="breakdowns">
        <tr>
            <td>
                <h2 class="section-title">Giving by category</h2>
                <table class="data">
                    <thead><tr><th>Category</th><th class="right">Amount</th></tr></thead>
                    <tbody>
                        @forelse ($categoryTotals as $category => $amount)
                            <tr><td>{{ \App\Models\Donation::CATEGORIES[$category] ?? ucfirst(str_replace('_', ' ', $category)) }}</td><td class="right">GH₵{{ number_format($amount, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="empty">No donations match these filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </td>
            <td>
                <h2 class="section-title">Giving by payment method</h2>
                <table class="data">
                    <thead><tr><th>Method</th><th class="right">Amount</th></tr></thead>
                    <tbody>
                        @forelse ($paymentTotals as $method => $amount)
                            <tr><td>{{ \App\Models\Donation::PAYMENT_METHODS[$method] ?? ucfirst(str_replace('_', ' ', $method)) }}</td><td class="right">GH₵{{ number_format($amount, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="empty">No donations match these filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <h2 class="section-title">Donation records</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Receipt</th>
                <th>Date</th>
                <th>Donor</th>
                <th>Category</th>
                <th>Method</th>
                <th class="right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($donations as $donation)
                <tr>
                    <td>{{ $donation->receipt_number }}</td>
                    <td>{{ $donation->date->format('j M Y') }}</td>
                    <td>{{ $donation->donor_display_name }}</td>
                    <td>{{ \App\Models\Donation::CATEGORIES[$donation->category] ?? ucfirst(str_replace('_', ' ', $donation->category)) }}</td>
                    <td>{{ \App\Models\Donation::PAYMENT_METHODS[$donation->payment_method] ?? ucfirst(str_replace('_', ' ', $donation->payment_method)) }}</td>
                    <td class="right">GH₵{{ number_format((float) $donation->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No donations match the selected report filters.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Donations Report &middot; {{ config('app.name') }}</div>
</body>
</html>
