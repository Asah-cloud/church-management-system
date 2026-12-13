<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Donations\Pages\ListDonations;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DonationSummaryOverview extends StatsOverviewWidget
{
    use InteractsWithPageTable;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Donations report';

    protected ?string $description = 'Totals update when you filter the donation table below.';

    protected function getTablePage(): string
    {
        return ListDonations::class;
    }

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();
        $count = (clone $query)->count();
        $total = (float) (clone $query)->sum('amount');
        $average = $count > 0 ? $total / $count : 0;
        $thisMonth = (float) (clone $query)
            ->whereBetween('date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');
        $memberGiving = (float) (clone $query)->whereNotNull('member_id')->sum('amount');

        return [
            Stat::make('Total received', $this->money($total))
                ->description(number_format($count).' donation record'.($count === 1 ? '' : 's'))
                ->color('success'),
            Stat::make('This month', $this->money($thisMonth))
                ->description(now()->format('F Y'))
                ->color('primary'),
            Stat::make('Average donation', $this->money($average))
                ->description('Average per recorded donation')
                ->color('warning'),
            Stat::make('Member giving', $this->money($memberGiving))
                ->description('From registered parish members')
                ->color('info'),
        ];
    }

    private function money(float $amount): string
    {
        return 'GH₵'.number_format($amount, 2);
    }
}
