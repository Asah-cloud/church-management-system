<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\ChartWidget;

class MembersByGenderChart extends ChartWidget
{
    protected ?string $heading = 'Members by Gender';

    protected function getData(): array
    {
        return [
            'datasets' => [[
                'label' => 'Members',
                'data' => [
                    Member::where('gender', 'male')->count(),
                    Member::where('gender', 'female')->count(),
                ],
                'backgroundColor' => ['#D4A853', '#C1495A'],
            ]],
            'labels' => ['Men', 'Women'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}