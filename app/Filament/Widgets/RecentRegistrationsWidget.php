<?php

namespace App\Filament\Widgets;

use App\Models\Registration;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RecentRegistrationsWidget extends ChartWidget
{
    protected static ?string $heading = 'Registration Trends';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $pollingInterval = '30s';

    protected function getData(): array
    {
        $data = $this->getRegistrationsPerMonth();

        return [
            'datasets' => [
                [
                    'label' => 'Total Registrations',
                    'data' => $data['totals'],
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'fill' => true,
                ],
                [
                    'label' => 'Completed',
                    'data' => $data['completed'],
                    'backgroundColor' => 'rgba(34, 197, 94, 0.1)',
                    'borderColor' => 'rgb(34, 197, 94)',
                    'fill' => true,
                ],
                [
                    'label' => 'Pending',
                    'data' => $data['pending'],
                    'backgroundColor' => 'rgba(251, 191, 36, 0.1)',
                    'borderColor' => 'rgb(251, 191, 36)',
                    'fill' => true,
                ],
            ],
            'labels' => $data['months'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    private function getRegistrationsPerMonth(): array
    {
        $now = Carbon::now();
        $months = [];
        $totals = [];
        $completed = [];
        $pending = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = $now->copy()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();
            
            $totals[] = Registration::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            
            $completed[] = Registration::whereBetween('created_at', [$monthStart, $monthEnd])
                ->where('status', Registration::STATUS_COMPLETED)
                ->count();
            
            $pending[] = Registration::whereBetween('created_at', [$monthStart, $monthEnd])
                ->whereIn('status', [
                    Registration::STATUS_PENDING,
                    Registration::STATUS_AWAITING_PAYMENT,
                    Registration::STATUS_PAYMENT_SUBMITTED,
                ])
                ->count();
        }

        return [
            'months' => $months,
            'totals' => $totals,
            'completed' => $completed,
            'pending' => $pending,
        ];
    }
}