<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Donations\Pages\ListDonations;
use App\Models\Donation;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class DonationsByPaymentMethodChart extends ChartWidget
{
    use InteractsWithPageTable;

    protected static bool $isLazy = false;

    protected ?string $heading = 'Giving by payment method';

    protected ?string $description = 'Distribution of received amounts by payment method.';

    protected int|string|array $columnSpan = 1;

    protected function getTablePage(): string
    {
        return ListDonations::class;
    }

    protected function getData(): array
    {
        // The donations table has a default date sort. It must not be carried
        // into an aggregate query: MySQL's strict mode rejects ordering a
        // grouped result by a column that is not in the GROUP BY clause.
        $totals = (clone $this->getPageTableQuery())
            ->reorder()
            ->selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        $labels = $totals->keys()
            ->map(fn (string $method): string => Donation::PAYMENT_METHODS[$method] ?? ucfirst(str_replace('_', ' ', $method)))
            ->values()
            ->all();

        return [
            'datasets' => [[
                'label' => 'Amount (GHS)',
                'data' => $totals->map(fn ($total): float => (float) $total)->values()->all(),
                'backgroundColor' => ['#D4A853', '#4A90E2', '#4CAF50', '#8A96B3'],
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
