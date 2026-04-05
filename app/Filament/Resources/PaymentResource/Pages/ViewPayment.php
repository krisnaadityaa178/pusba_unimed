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
            ->modalDescription('Pembayaran akan diverifikasi, registrasi di-approve, dan kartu digenerate.')
            ->visible(fn ($record) => $record->status === \App\Models\Payment::STATUS_SUBMITTED)
            ->form([
                \Filament\Forms\Components\Textarea::make('verification_notes')
                    ->label('Catatan Verifikasi')
                    ->rows(3),
            ])
            ->action(function ($record, array $data) {
                try {
                    // Panggil method verify yang sudah handle SEMUA
                    $record->verify(auth()->id(), $data['verification_notes'] ?? null);

                    \Filament\Notifications\Notification::make()
                        ->title('✅ Pembayaran Terverifikasi!')
                        ->body('Status registrasi: APPROVED. Kartu peserta sudah bisa dicetak.')
                        ->success()
                        ->send();
                        
                } catch (\Exception $e) {
                    \Filament\Notifications\Notification::make()
                        ->title('❌ Error!')
                        ->body('Gagal verifikasi: ' . $e->getMessage())
                        ->danger()
                        ->send();
                }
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

                    \Filament\Notifications\Notification::make()
                        ->title('Pembayaran Ditolak')
                        ->warning()
                        ->send();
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
                                'pending'   => 'warning',
                                'submitted' => 'info',
                                'verified'  => 'success',
                                'rejected'  => 'danger',
                                default     => 'gray',
                            }),
                    ])
                    ->columns(2),

                    Section::make('Bank Details')
                    ->schema([
                        TextEntry::make('bank_name')->label('Bank Name')->default('-'),
                        TextEntry::make('account_name')->label('Account Name')->default('-'),
                        TextEntry::make('account_number')->label('Account Number')->default('-'),
                        TextEntry::make('payment_date')->label('Payment Date')->date('d F Y')->default('-'),
                    ])
                    ->columns(2),

                Section::make('Payment Proof')
                    ->schema([
                        ImageEntry::make('proof_image')
                            ->label('Payment Proof Image')
                            ->columnSpanFull(),
                    ])
                    ->visible(fn ($record) => !empty($record->proof_image)),

                Section::make('Verification Details')
                    ->schema([
                        TextEntry::make('receipt_number')->label('Receipt Number')->copyable(),
                        TextEntry::make('verified_at')->label('Verified At')->dateTime('d F Y H:i'),
                        TextEntry::make('verifier.name')->label('Verified By'),
                        TextEntry::make('verification_notes')->label('Notes')->default('-')->columnSpanFull(),
                        TextEntry::make('rejection_reason')->label('Rejection Reason')->color('danger')->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->visible(fn ($record) => $record->status !== \App\Models\Payment::STATUS_PENDING),
            ]);
    }
}