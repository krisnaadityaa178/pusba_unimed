<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament.pages.dashboard';

    protected static ?string $title = 'Dashboard';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\StatsOverviewWidget::class,
            \App\Filament\Widgets\RegistrationChartWidget::class,
            \App\Filament\Widgets\PaymentStatusWidget::class,
            \App\Filament\Widgets\ReportsWidget::class,
            \App\Filament\Widgets\RecentRegistrationsWidget::class,
        ];
    }

    public function getColumns(): int | string | array
    {
        return 12;
    }
}