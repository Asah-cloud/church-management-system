<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\ChartWidget;

class AgeGroupsChart extends ChartWidget
{
    protected ?string $heading = 'Age Groups';

    protected function getData(): array
    {
        $today = today();
        $ageThirteenDate = $today->copy()->subYears(13);
        $ageThirtySixDate = $today->copy()->subYears(36);
        $ageSixtyDate = $today->copy()->subYears(60);

        $children = Member::whereNotNull('date_of_birth')
            ->whereDate('date_of_birth', '>', $ageThirteenDate)
            ->whereDate('date_of_birth', '<=', $today)
            ->count();

        $youth = Member::whereNotNull('date_of_birth')
            ->whereDate('date_of_birth', '>', $ageThirtySixDate)
            ->whereDate('date_of_birth', '<=', $ageThirteenDate)
            ->count();

        $adults = Member::whereNotNull('date_of_birth')
            ->whereDate('date_of_birth', '>', $ageSixtyDate)
            ->whereDate('date_of_birth', '<=', $ageThirtySixDate)
            ->count();

        $elderly = Member::whereNotNull('date_of_birth')
            ->whereDate('date_of_birth', '<=', $ageSixtyDate)
            ->count();

        return [
            'datasets' => [[
                'label' => 'Members',
                'data' => [$children, $youth, $adults, $elderly],
                'backgroundColor' => ['#8A96B3', '#D4A853', '#4CAF50', '#C1495A'],
            ]],
            'labels' => ['Children (0–12)', 'Youth (13–35)', 'Adults (36–59)', 'Elderly (60+)'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
