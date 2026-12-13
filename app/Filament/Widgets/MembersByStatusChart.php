<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\ChartWidget;

class MembersByStatusChart extends ChartWidget
{
    protected ?string $heading = 'Membership Status';

    protected function getData(): array
    {
        $statuses = ['visitor', 'new_convert', 'member', 'inactive'];

        return [
            'datasets' => [[
                'label' => 'Members',
                'data' => collect($statuses)->map(fn ($s) => Member::where('membership_status', $s)->count())->toArray(),
                'backgroundColor' => ['#8A96B3', '#D4A853', '#4CAF50', '#C1495A'],
            ]],
            'labels' => ['Visitor', 'New Convert', 'Member', 'Inactive'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}