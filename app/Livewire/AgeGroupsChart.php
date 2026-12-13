<?php

namespace App\Livewire;

use Filament\Widgets\ChartWidget;

class AgeGroupsChart extends ChartWidget
{
    protected ?string $heading = 'Age Groups Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
