<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\ChartWidget;

class SacramentsChart extends ChartWidget
{
    protected ?string $heading = 'Sacraments';

    protected function getData(): array
    {
        $baptized = Member::where('is_baptized', true)->count();
        $notBaptized = Member::where('is_baptized', false)->count();
        $needsConfirmation = Member::where('is_baptized', true)->where('is_confirmed', false)->count();
        $confirmed = Member::where('is_confirmed', true)->count();

        return [
            'datasets' => [[
                'label' => 'Members',
                'data' => [$baptized, $notBaptized, $confirmed, $needsConfirmation],
                'backgroundColor' => ['#D4A853', '#8A96B3', '#4CAF50', '#C1495A'],
            ]],
            'labels' => ['Baptized', 'Not Baptized', 'Confirmed', 'Needs Confirmation'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}