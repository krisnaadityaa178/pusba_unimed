<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Registration;
use App\Models\Payment;
use App\Models\TestSchedule;

class ReportsWidget extends Widget
{
    protected static string $view = 'filament.widgets.reports-widget';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    public function getQuickStats(): array
    {
        return [
            [
                'label' => 'Pending Approvals',
                'value' => Registration::where('status', Registration::STATUS_PAYMENT_VERIFIED)->count(),
                'icon' => 'heroicon-o-clock',
                'color' => 'warning',
                'url' => route('filament.admin.resources.registrations.index', [
                    'tableFilters' => ['status' => ['values' => [Registration::STATUS_PAYMENT_VERIFIED]]]
                ]),
            ],
            [
                'label' => 'Pending Payments',
                'value' => Payment::where('status', Payment::STATUS_SUBMITTED)->count(),
                'icon' => 'heroicon-o-banknotes',
                'color' => 'warning',
                'url' => route('filament.admin.resources.payments.index', [
                    'tableFilters' => ['status' => ['values' => [Payment::STATUS_SUBMITTED]]]
                ]),
            ],
            [
                'label' => 'Documents to Verify',
                'value' => \App\Models\ParticipantDocument::where('all_verified', false)
                    ->whereNotNull('photo')
                    ->whereNotNull('id_card')
                    ->count(),
                'icon' => 'heroicon-o-document-text',
                'color' => 'info',
                'url' => route('filament.admin.resources.participant-documents.index'),
            ],
            [
                'label' => 'Upcoming Tests',
                'value' => TestSchedule::upcoming()->available()->count(),
                'icon' => 'heroicon-o-calendar-days',
                'color' => 'success',
                'url' => route('filament.admin.resources.test-schedules.index'),
            ],
        ];
    }
}