<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\ChartWidget;

class MembershipTrendChart extends ChartWidget
{
    protected ?string $heading = 'New vs Inactive Members';

    protected function getData(): array
    {
        $newMembers = Member::where('created_at', '>=', now()->subDays(30))->count();
        $activeMembers = Member::where('membership_status', 'member')->count();
        $inactiveMembers = Member::where('membership_status', 'inactive')->count();

        return [
            'datasets' => [[
                'label' => 'Members',
                'data' => [$newMembers, $activeMembers, $inactiveMembers],
                'backgroundColor' => ['#4CAF50', '#D4A853', '#C1495A'],
            ]],
            'labels' => ['New (Last 30 Days)', 'Active Members', 'Inactive Members'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}