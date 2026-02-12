<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PaymentStatusWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected function getStats(): array
    {
        $today = now()->startOfDay();
        $thisMonth = now()->startOfMonth();

        $todayPayments = Payment::whereDate('created_at', $today)->sum('amount');
        $todayCount = Payment::whereDate('created_at', $today)->count();

        $monthPayments = Payment::whereDate('created_at', '>=', $thisMonth)->sum('amount');
        $monthCount = Payment::whereDate('created_at', '>=', $thisMonth)->count();

        $pendingVerification = Payment::where('status', Payment::STATUS_SUBMITTED)->count();
        $verified = Payment::where('status', Payment::STATUS_VERIFIED)->count();
        $rejected = Payment::where('status', Payment::STATUS_REJECTED)->count();

        return [
            Stat::make('Today\'s Payments', 'Rp ' . number_format($todayPayments, 0, ',', '.'))
                ->description($todayCount . ' payments today')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            
            Stat::make('This Month', 'Rp ' . number_format($monthPayments, 0, ',', '.'))
                ->description($monthCount . ' payments this month')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            
            Stat::make('Pending Verification', $pendingVerification)
                ->description('Awaiting admin action')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->url(route('filament.admin.resources.payments.index', [
                    'tableFilters' => ['status' => ['values' => [Payment::STATUS_SUBMITTED]]]
                ])),
            
            Stat::make('Verified', $verified)
                ->description('Successfully verified')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            
            Stat::make('Rejected', $rejected)
                ->description('Payment rejected')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),
        ];
    }
}