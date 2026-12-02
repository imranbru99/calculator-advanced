<?php

namespace App\Filament\DeskWidgets;

use App\Models\CalcNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Calc', (string) CalcNote::query()->count())
                ->description('Calcnote records')
                ->color('primary'),
        ];
    }
}
