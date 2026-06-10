<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\BookingChartWidget;
use App\Filament\Widgets\LowStockItemsWidget;
use App\Filament\Widgets\PendingBookingsWidget;
use App\Filament\Widgets\StatsOverviewWidget;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Dashboard';

    public function getWidgets(): array
    {
        return [
            StatsOverviewWidget::class,
            BookingChartWidget::class,
            PendingBookingsWidget::class,
            LowStockItemsWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
