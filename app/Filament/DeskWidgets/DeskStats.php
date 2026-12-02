<?php

namespace App\Filament\DeskWidgets;

use App\Models\LeaveRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Leave', (string) LeaveRequest::query()->count())
                ->description('Leavelog records')
                ->color('primary'),
        ];
    }
}
