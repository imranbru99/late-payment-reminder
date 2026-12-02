<?php

namespace App\Filament\DeskWidgets;

use App\Models\LatePing;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Late pay', (string) LatePing::query()->count())
                ->description('Lateping records')
                ->color('primary'),
        ];
    }
}
