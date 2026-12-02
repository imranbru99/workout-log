<?php

namespace App\Filament\DeskWidgets;

use App\Models\WorkoutSet;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Sets', (string) WorkoutSet::query()->count())
                ->description('Setlog records')
                ->color('primary'),
        ];
    }
}
