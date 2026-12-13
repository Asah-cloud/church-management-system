<?php

namespace App\Filament\Widgets;

use App\Models\MemberEducation;
use Filament\Widgets\ChartWidget;

class EducationLevelsChart extends ChartWidget
{
    protected ?string $heading = 'Education Levels';

    protected function getData(): array
    {
        $rows = MemberEducation::selectRaw('level, count(distinct member_id) as total')
            ->groupBy('level')
            ->orderByDesc('total')
            ->get();

        return [
            'datasets' => [[
                'label' => 'Members',
                'data' => $rows->pluck('total')->toArray(),
                'backgroundColor' => '#C1495A',
            ]],
            'labels' => $rows->pluck('level')->map(fn ($l) => ucfirst($l))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}