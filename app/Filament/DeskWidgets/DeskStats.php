<?php

namespace App\Filament\DeskWidgets;

use App\Models\SalesQuota;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Quota', (string) SalesQuota::query()->count())
                ->description('Quota records')
                ->color('primary'),
        ];
    }
}
