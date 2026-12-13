<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Donations\Pages\ListDonations;
use App\Models\Donation;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class DonationsByCategoryChart extends ChartWidget
{
    use InteractsWithPageTable;

    protected static bool $isLazy = false;

    protected ?string $heading = 'Giving by category';

    protected ?string $description = 'Total amount received for each donation category.';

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
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $labels = $totals->keys()
            ->map(fn (string $category): string => Donation::CATEGORIES[$category] ?? ucfirst(str_replace('_', ' ', $category)))
            ->values()
            ->all();

        return [
            'datasets' => [[
                'label' => 'Amount (GHS)',
                'data' => $totals->map(fn ($total): float => (float) $total)->values()->all(),
                'backgroundColor' => ['#D4A853', '#9B59B6', '#4A90E2', '#4CAF50', '#E67E22', '#C1495A'],
                'borderRadius' => 6,
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
