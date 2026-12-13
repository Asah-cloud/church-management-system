<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\ChartWidget;

class OccupationChart extends ChartWidget
{
    protected ?string $heading = 'Top Occupations';

    protected function getData(): array
    {
        $rows = Member::whereNotNull('occupation')
            ->where('occupation', '!=', '')
            ->selectRaw('occupation, count(*) as total')
            ->groupBy('occupation')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        return [
            'datasets' => [[
                'label' => 'Members',
                'data' => $rows->pluck('total')->toArray(),
                'backgroundColor' => '#8A96B3',
            ]],
            'labels' => $rows->pluck('occupation')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}