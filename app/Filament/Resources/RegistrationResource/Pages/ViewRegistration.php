<?php

namespace App\Filament\Resources\RegistrationResource\Pages;

use App\Filament\Resources\RegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class ViewRegistration extends ViewRecord
{
    protected static string $resource = RegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            
            Actions\Action::make('approve')
                ->label('Approve Registration')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn ($record) => $record->status === \App\Models\Registration::STATUS_PAYMENT_VERIFIED)
                ->action(function ($record) {
                    $record->approve(auth()->id());
                    $this->notify('success', 'Registration approved successfully!');
                }),
            
            Actions\Action::make('reject')
                ->label('Reject Registration')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->form([
                    \Filament\Forms\Components\Textarea::make('rejection_reason')
                        ->label('Rejection Reason')
                        ->required()
                        ->rows(3),
                ])
                ->action(function ($record, array $data) {
                    $record->reject($data['rejection_reason'], auth()->id());
                    $this->notify('success', 'Registration rejected.');
                }),
                
            Actions\Action::make('print_card')
                ->label('Print Test Card')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->visible(fn ($record) => $record->canPrintCard())
                ->url(fn ($record) => route('test-card.print', $record->testCard))
                ->openUrlInNewTab(),
            
                Actions\Action::make('mark_test_completed')
                ->label('Tandai Test Selesai')
                ->icon('heroicon-o-academic-cap')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Tandai Test Telah Selesai')
                ->modalDescription('Peserta akan bisa mengisi testimoni mulai besok (H+1 setelah test)')
                ->visible(fn ($record)=>
                    $record->status === \App\Models\Registration::STATUS_APPROVED &&
                    !$record->test_completed &&
                    $record->isTestDatePassed()
                )
                ->action(function ($record) {
                    $record->update([
                        'test_completed'    => true,
                        'test_completed_at' => now(),
                        'status'            => \App\Models\Registration::STATUS_COMPLETED,
                    ]);
    
                    \Filament\Notifications\Notification::make()
                        ->title('Test ditandai Selesai!')
                        ->body('Peserta bisa mengisi testimoni mulai besok.')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Registration Information')
                    ->schema([
                        TextEntry::make('registration_number')
                            ->label('Registration Number')
                            ->weight('bold')
                            ->copyable(),
                        TextEntry::make('user.name')
                            ->label('User'),
                        TextEntry::make('service.name')
                            ->label('Service')
                            ->badge()
                            ->color('info'),
                        TextEntry::make('testSchedule.test_date')
                            ->label('Test Date')
                            ->date('d F Y'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'awaiting_payment' => 'info',
                                'payment_submitted' => 'primary',
                                'payment_verified', 'approved', 'completed' => 'success',
                                'rejected', 'cancelled' => 'danger',
                                default => 'gray',
                            }),
                    ])
                    ->columns(2),

                Section::make('Participant Information')
                    ->schema([
                        TextEntry::make('full_name')
                            ->label('Full Name')
                            ->weight('bold'),
                        TextEntry::make('id_type')
                            ->label('ID Type'),
                        TextEntry::make('id_number')
                            ->label('ID Number'),
                        TextEntry::make('id_validity_period')
                            ->label('ID Validity')
                            ->date('d F Y'),
                        TextEntry::make('mobile_number')
                            ->label('Mobile Number'),
                        TextEntry::make('email')
                            ->label('Email'),
                        TextEntry::make('study_level')
                            ->label('Study Level'),
                        TextEntry::make('test_reason')
                            ->label('Test Reason')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Status Tracking')
                    ->schema([
                        TextEntry::make('profile_completed')
                            ->label('Profile Completed')
                            ->badge()
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No'),
                        TextEntry::make('documents_uploaded')
                            ->label('Documents Uploaded')
                            ->badge()
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No'),
                        TextEntry::make('payment_confirmed')
                            ->label('Payment Confirmed')
                            ->badge()
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No'),
                        TextEntry::make('card_printed')
                            ->label('Card Printed')
                            ->badge()
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No'),
                        TextEntry::make('test_completed')
                            ->label('Test Completed')
                            ->badge()
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No'),
                        TextEntry::make('certificate_downloaded')
                            ->label('Certificate Downloaded')
                            ->badge()
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No'),
                    ])
                    ->columns(3),

                Section::make('Admin Notes')
                    ->schema([
                        TextEntry::make('admin_notes')
                            ->label('Admin Notes')
                            ->default('No notes')
                            ->columnSpanFull(),
                        TextEntry::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->visible(fn ($record) => $record->rejection_reason !== null)
                            ->color('danger')
                            ->columnSpanFull(),
                        TextEntry::make('approvedBy.name')
                            ->label('Approved By')
                            ->visible(fn ($record) => $record->approved_by !== null),
                        TextEntry::make('approved_at')
                            ->label('Approved At')
                            ->dateTime('d F Y H:i')
                            ->visible(fn ($record) => $record->approved_at !== null),
                    ])
                    ->columns(2)
                    ->visible(fn ($record) => $record->admin_notes || $record->rejection_reason),
            ]);
    }
}