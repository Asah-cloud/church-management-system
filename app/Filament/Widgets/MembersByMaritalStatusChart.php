<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\ChartWidget;

class MembersByMaritalStatusChart extends ChartWidget
{
    protected ?string $heading = 'Members by Marital Status';

    protected function getData(): array
    {
        $statuses = ['single', 'married', 'divorced', 'widowed'];

        return [
            'datasets' => [[
                'label' => 'Members',
                'data' => collect($statuses)->map(fn ($s) => Member::where('marital_status', $s)->count())->toArray(),
                'backgroundColor' => ['#D4A853', '#8A96B3', '#C1495A', '#1E2A47'],
            ]],
            'labels' => array_map('ucfirst', $statuses),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}