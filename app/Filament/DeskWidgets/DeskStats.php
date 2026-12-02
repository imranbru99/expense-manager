<?php

namespace App\Filament\DeskWidgets;

use App\Models\ExpenseRow;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Expenses', (string) ExpenseRow::query()->count())
                ->description('Outflow records')
                ->color('primary'),
        ];
    }
}
