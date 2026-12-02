<?php

namespace App\Filament\DeskWidgets;

use App\Models\PortalShare;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Portal', (string) PortalShare::query()->count())
                ->description('Clientgate records')
                ->color('primary'),
        ];
    }
}
