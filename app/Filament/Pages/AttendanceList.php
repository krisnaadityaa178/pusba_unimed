<?php

namespace App\Filament\Pages;

use App\Models\TestSchedule;
use App\Models\Registration;
use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;

class AttendanceList extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon  = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Daftar Hadir';
    protected static ?string $navigationGroup = 'Test Management';
    protected static ?int    $navigationSort  = 6;
    protected static ?string $title           = 'Cetak Daftar Hadir Peserta';
    protected static string  $view            = 'filament.pages.attendance-list';

    public ?int $selectedScheduleId = null;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('selectedScheduleId')
                    ->label('Pilih Jadwal Ujian')
                    ->options(function () {
                        return TestSchedule::with('service')
                            ->orderByDesc('test_date')
                            ->get()
                            ->mapWithKeys(fn ($s) =>
                                [$s->id => $s->service->name . ' — ' .
                                    \Carbon\Carbon::parse($s->test_date)->format('d F Y') .
                                    ' — ' . $s->registered . ' peserta']
                            );
                    })
                    ->searchable()
                    ->placeholder('-- Pilih jadwal --')
                    ->reactive()
                    ->afterStateUpdated(fn () => $this->dispatch('scheduleSelected')),
            ]);
    }

    public function getSchedule(): ?TestSchedule
    {
        if (!$this->selectedScheduleId) return null;
        return TestSchedule::with('service')->find($this->selectedScheduleId);
    }

    public function getParticipants()
    {
        if (!$this->selectedScheduleId) return collect();

        return Registration::where('test_schedule_id', $this->selectedScheduleId)
            ->whereIn('status', [
                'approved',
                'completed',
                'payment_verified',
            ])
            ->with(['service'])
            ->orderBy('full_name')
            ->get();
    }
}