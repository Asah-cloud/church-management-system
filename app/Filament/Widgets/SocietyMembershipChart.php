<?php

namespace App\Filament\Widgets;

use App\Models\Society;
use Filament\Widgets\ChartWidget;

class SocietyMembershipChart extends ChartWidget
{
    protected ?string $heading = 'Society Membership';

    protected function getData(): array
    {
        $societies = Society::withCount(['members' => function ($query) {
            $query->where('member_society.is_current', true);
        }])->orderByDesc('members_count')->limit(10)->get();

        return [
            'datasets' => [[
                'label' => 'Active Members',
                'data' => $societies->pluck('members_count')->toArray(),
                'backgroundColor' => '#D4A853',
            ]],
            'labels' => $societies->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
