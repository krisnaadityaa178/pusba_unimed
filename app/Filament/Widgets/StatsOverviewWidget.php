<?php

namespace App\Filament\Widgets;

use App\Models\Registration;
use App\Models\Payment;
use App\Models\Service;
use App\Models\TestSchedule;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalRegistrations = Registration::count();
        $pendingRegistrations = Registration::where('status', Registration::STATUS_PENDING)->count();
        $completedRegistrations = Registration::where('status', Registration::STATUS_COMPLETED)->count();
        
        $totalPayments = Payment::sum('amount');
        $pendingPayments = Payment::where('status', Payment::STATUS_SUBMITTED)->count();
        $verifiedPayments = Payment::where('status', Payment::STATUS_VERIFIED)->count();
        
        $activeServices = Service::where('is_active', true)->count();
        $upcomingSchedules = TestSchedule::upcoming()->available()->count();
        
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();

        return [
            Stat::make('Total Registrations', $totalRegistrations)
                ->description($pendingRegistrations . ' pending approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color('primary')
                ->chart([7, 12, 16, 14, 18, 21, $totalRegistrations]),
            
            Stat::make('Completed Tests', $completedRegistrations)
                ->description('Successfully completed')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([3, 5, 8, 10, 12, 14, $completedRegistrations]),
            
            Stat::make('Total Revenue', 'Rp ' . number_format($totalPayments, 0, ',', '.'))
                ->description($verifiedPayments . ' verified payments')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->chart([100000, 250000, 300000, 400000, 500000, 600000, $totalPayments]),
            
            Stat::make('Pending Payments', $pendingPayments)
                ->description('Awaiting verification')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->url(route('filament.admin.resources.payments.index', [
                    'tableFilters' => ['status' => ['values' => [Payment::STATUS_SUBMITTED]]]
                ])),
            
            Stat::make('Active Services', $activeServices)
                ->description('Available services')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('info'),
            
            Stat::make('Upcoming Schedules', $upcomingSchedules)
                ->description('Available test schedules')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info')
                ->url(route('filament.admin.resources.test-schedules.index')),
            
            Stat::make('Active Users', $activeUsers)
                ->description($totalUsers . ' total users')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
        ];
    }
}