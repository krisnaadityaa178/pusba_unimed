<?php

namespace App\Filament\Resources\PaymentResource\Pages;

use App\Filament\Resources\PaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class ViewPayment extends ViewRecord
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            
            Actions\Action::make('verify')
                ->label('Verify Payment')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Verifikasi Pembayaran')
                ->modalDescription('Setelah diverifikasi, Kartu peserta akan otomatis di generate dan bisa dicetak oleh peserta.')
                ->visible(fn ($record) => $record->status === \App\Models\Payment::STATUS_SUBMITTED)
                ->form([
                    \Filament\Forms\Components\Textarea::make('verification_notes')
                        ->label('Catatan Verifikasi')
                        ->rows(3),
                ])
                ->action(function ($record, array $data) {
                    $record->verify(auth()->id(), $data['verification_notes'] ?? null);
                    $registration = $record->registration;
                    $registration->update([
                        'status'                => \App\Models\Registration::STATUS_APPROVED,
                        'payment_confirmed'     => true,
                        'approved_at'           => now(),
                        'approved_by'           => auth()->id(),
                    ]);

                    $testCard = $registration->testCard;
                    if (!$testCard) {
                        $testCard = $registration->testCard()->create([
                            'card_number'   => 'TC_' . $registration->registration_number,
                            'generated_at'  => now(),
                            'generated_by'  => auth()->id(),
                            'is_active'     => true,
                        ]);
                    }
                    
                    try {
                        $qrContent = json_encode([
                            'card'         => $testCard->card_number,
                            'registration' => $registration->registration_number,
                            'name'         => $registration->full_name,
                            'service'      => $registration->service->name,
                            'test_date'    => $registration->testSchedule?->test_date?->format('Y-m-d'),
                        ]);
            
                        $qrDirectory = storage_path('app/public/qrcodes');
                        if (!file_exists($qrDirectory)) {
                            mkdir($qrDirectory, 0755, true);
                        }
            
                        $qrFilename = 'qr-' . $testCard->card_number . '.png';
                        $qrPath     = $qrDirectory . '/' . $qrFilename;
            
                        \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                            ->size(200)
                            ->generate($qrContent, $qrPath);
            
                        $testCard->update(['qr_code' => 'qrcodes/' . $qrFilename]);
                    } catch (\Exception $e) {
                        // QR gagal generate, tidak masalah
                    }
            
                    \Filament\Notifications\Notification::make()
                        ->title('Pembayaran Terverifikasi!')
                        ->body('Kartu peserta otomatis digenerate. Peserta sudah bisa mencetak kartu ujian.')
                        ->success()
                        ->send();
                }),
            
            Actions\Action::make('reject')
                ->label('Reject Payment')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn ($record) => $record->status === \App\Models\Payment::STATUS_SUBMITTED)
                ->form([
                    \Filament\Forms\Components\Textarea::make('rejection_reason')
                        ->label('Rejection Reason')
                        ->required()
                        ->rows(3),
                ])
                ->action(function ($record, array $data) {
                    $record->reject($data['rejection_reason'], auth()->id());
                    $this->notify('success', 'Payment rejected.');
                }),
                
            Actions\Action::make('print_receipt')
                ->label('Print Receipt')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->visible(fn ($record) => $record->status === \App\Models\Payment::STATUS_VERIFIED)
                ->url(fn ($record) => route('payment.receipt', $record))
                ->openUrlInNewTab(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Payment Information')
                    ->schema([
                        TextEntry::make('payment_code')
                            ->label('Payment Code')
                            ->weight('bold')
                            ->copyable(),
                        TextEntry::make('registration.registration_number')
                            ->label('Registration Number')
                            ->copyable(),
                        TextEntry::make('registration.full_name')
                            ->label('Participant Name'),
                        TextEntry::make('amount')
                            ->label('Amount')
                            ->money('IDR')
                            ->weight('bold'),
                        TextEntry::make('payment_method')
                            ->label('Payment Method')
                            ->badge(),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'submitted' => 'info',
                                'verified' => 'success',
                                'rejected' => 'danger',
                                default => 'gray',
                            }),
                    ])
                    ->columns(2),

                Section::make('Bank Details')
                    ->schema([
                        TextEntry::make('bank_name')
                            ->label('Bank Name')
                            ->default('-'),
                        TextEntry::make('account_name')
                            ->label('Account Name')
                            ->default('-'),
                        TextEntry::make('account_number')
                            ->label('Account Number')
                            ->default('-'),
                        TextEntry::make('payment_date')
                            ->label('Payment Date')
                            ->date('d F Y')
                            ->default('-'),
                    ])
                    ->columns(2),

                Section::make('Payment Proof')
                    ->schema([
                        ImageEntry::make('proof_image')
                            ->label('Payment Proof Image')
                            ->visible(fn ($record) => $record->proof_image !== null)
                            ->columnSpanFull(),
                    ])
                    ->visible(fn ($record) => $record->proof_image !== null),

                Section::make('Verification Details')
                    ->schema([
                        TextEntry::make('receipt_number')
                            ->label('Receipt Number')
                            ->copyable()
                            ->visible(fn ($record) => $record->receipt_number !== null),
                        TextEntry::make('verified_at')
                            ->label('Verified At')
                            ->dateTime('d F Y H:i')
                            ->visible(fn ($record) => $record->verified_at !== null),
                        TextEntry::make('verifier.name')
                            ->label('Verified By')
                            ->visible(fn ($record) => $record->verified_by !== null),
                        TextEntry::make('verification_notes')
                            ->label('Verification Notes')
                            ->default('No notes')
                            ->columnSpanFull()
                            ->visible(fn ($record) => $record->verification_notes !== null),
                        TextEntry::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->color('danger')
                            ->columnSpanFull()
                            ->visible(fn ($record) => $record->rejection_reason !== null),
                    ])
                    ->columns(2)
                    ->visible(fn ($record) => $record->status !== \App\Models\Payment::STATUS_PENDING),
            ]);
    }
}