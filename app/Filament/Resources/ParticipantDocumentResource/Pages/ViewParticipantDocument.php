<?php

namespace App\Filament\Resources\ParticipantDocumentResource\Pages;

use App\Filament\Resources\ParticipantDocumentResource;
use App\Models\Registration;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;

class ViewParticipantDocument extends ViewRecord
{
    protected static string $resource = ParticipantDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Verify Photo
            Actions\Action::make('verify_photo')
                ->label('Verify Photo')
                ->icon('heroicon-o-camera')
                ->color('info')
                ->requiresConfirmation()
                ->visible(fn ($record) => !empty($record->photo) && !$record->photo_verified)
                ->action(function ($record) {
                    $record->update(['photo_verified' => true]);
                    $this->refreshFormData(['photo_verified']);
                    \Filament\Notifications\Notification::make()
                        ->title('Foto berhasil diverifikasi!')
                        ->success()->send();
                }),

            // Verify Ijazah + Aktifkan Diskon
            Actions\Action::make('verify_ijazah')
                ->label('Verify Ijazah + Diskon 9%')
                ->icon('heroicon-o-academic-cap')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Verifikasi Ijazah & Aktifkan Diskon Alumni 9%')
                ->modalDescription(function ($record) {
                    $base = $record->registration->service->price;
                    $final = $base * 0.91;
                    return "Diskon 9% akan aktif. Harga berubah dari Rp " .
                        number_format($base, 0, ',', '.') .
                        " → Rp " .
                        number_format($final, 0, ',', '.');
                })
                ->visible(fn ($record) =>
                    $record->registration->is_alumni &&
                    !empty($record->ijazah) &&
                    !$record->ijazah_verified
                )
                ->action(function ($record) {
                    $record->update(['ijazah_verified' => true]);

                    $registration = $record->registration;
                    $basePrice    = $registration->service->price;
                    $finalPrice   = $basePrice * (1 - Registration::ALUMNI_DISCOUNT / 100);

                    $registration->update([
                        'alumni_verified'     => true,
                        'discount_percentage' => Registration::ALUMNI_DISCOUNT,
                        'final_price'         => $finalPrice,
                    ]);

                    if ($registration->payment) {
                        $registration->payment->update(['amount' => $finalPrice]);
                    }

                    \Filament\Notifications\Notification::make()
                        ->title('Ijazah Terverifikasi! Diskon aktif.')
                        ->success()->send();
                }),

            // Verify All
            Actions\Action::make('verify_all')
                ->label('Verify All Documents')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn ($record) => !$record->all_verified && $record->isComplete())
                ->form([
                    Forms\Components\Textarea::make('verification_notes')
                        ->label('Catatan Verifikasi')
                        ->rows(3),
                ])
                ->action(function ($record, array $data) {
                    $record->verifyAll(auth()->id(), $data['verification_notes'] ?? null);
                    \Filament\Notifications\Notification::make()
                        ->title('Semua dokumen terverifikasi!')
                        ->success()->send();
                }),

            Actions\EditAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Peserta')
                    ->schema([
                        TextEntry::make('registration.registration_number')
                            ->label('No. Registrasi')->copyable(),
                        TextEntry::make('registration.full_name')
                            ->label('Nama Peserta')->weight('bold'),
                        TextEntry::make('registration.service.name')
                            ->label('Layanan')->badge()->color('info'),
                        TextEntry::make('registration.is_alumni')
                            ->label('Status Alumni')
                            ->formatStateUsing(fn (bool $state) => $state ? '✅ Alumni UNIMED' : '❌ Non-Alumni')
                            ->badge()
                            ->color(fn (bool $state) => $state ? 'success' : 'gray'),
                    ])
                    ->columns(2),

                // Alumni Discount Info
                Section::make('Informasi Diskon Alumni')
                    ->schema([
                        TextEntry::make('registration.service.price')
                            ->label('Harga Normal')
                            ->money('IDR'),
                        TextEntry::make('registration.discount_percentage')
                            ->label('Diskon')
                            ->formatStateUsing(fn ($state) => $state > 0 ? $state . '%' : 'Tidak ada diskon')
                            ->badge()
                            ->color(fn ($state) => $state > 0 ? 'success' : 'gray'),
                        TextEntry::make('registration.final_price')
                            ->label('Harga Setelah Diskon')
                            ->money('IDR')
                            ->weight('bold')
                            ->color('success'),
                        TextEntry::make('registration.alumni_verified')
                            ->label('Diskon Aktif')
                            ->formatStateUsing(fn (bool $state) => $state ? 'Ya - Diskon Aktif' : 'Belum Diverifikasi')
                            ->badge()
                            ->color(fn (bool $state) => $state ? 'success' : 'warning'),
                    ])
                    ->columns(2)
                    ->visible(fn ($record) => $record->registration->is_alumni),

                // Dokumen
                Section::make('Dokumen Peserta')
                    ->schema([
                        // Foto
                        Section::make('📷 Foto Terbaru (Pas Foto)')
                            ->schema([
                                ImageEntry::make('photo')
                                    ->label('Foto')
                                    ->visible(fn ($record) => !empty($record->photo))
                                    ->height(200),
                                IconEntry::make('photo_verified')
                                    ->label('Status Foto')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-badge')
                                    ->falseIcon('heroicon-o-clock')
                                    ->trueColor('success')
                                    ->falseColor('warning'),
                                TextEntry::make('photo_status')
                                    ->label('Keterangan')
                                    ->getStateUsing(fn ($record) => $record->photo_verified
                                        ? 'Foto telah diverifikasi'
                                        : ($record->photo ? 'Menunggu verifikasi admin' : 'Belum diupload'))
                                    ->badge()
                                    ->color(fn ($record) => $record->photo_verified
                                        ? 'success'
                                        : ($record->photo ? 'warning' : 'danger')),
                            ])
                            ->columns(2),

                        // Ijazah Alumni
                        Section::make('🎓 Ijazah UNIMED (Alumni)')
                            ->schema([
                                ImageEntry::make('ijazah')
                                    ->label('Ijazah')
                                    ->visible(fn ($record) => !empty($record->ijazah))
                                    ->height(200),
                                IconEntry::make('ijazah_verified')
                                    ->label('Status Ijazah')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-badge')
                                    ->falseIcon('heroicon-o-clock')
                                    ->trueColor('success')
                                    ->falseColor('warning'),
                                TextEntry::make('ijazah_status')
                                    ->label('Keterangan')
                                    ->getStateUsing(fn ($record) => $record->ijazah_verified
                                        ? 'Ijazah terverifikasi - Diskon 9% AKTIF!'
                                        : ($record->ijazah ? 'Menunggu verifikasi admin' : 'Belum diupload'))
                                    ->badge()
                                    ->color(fn ($record) => $record->ijazah_verified
                                        ? 'success'
                                        : ($record->ijazah ? 'warning' : 'danger')),
                            ])
                            ->columns(2)
                            ->visible(fn ($record) => $record->registration->is_alumni),

                        // Kartu Mahasiswa
                        Section::make('🪪 Kartu Mahasiswa (Opsional)')
                            ->schema([
                                ImageEntry::make('student_card')
                                    ->label('Kartu Mahasiswa')
                                    ->visible(fn ($record) => !empty($record->student_card)),
                                TextEntry::make('student_card_status')
                                    ->label('Status')
                                    ->getStateUsing(fn ($record) => $record->student_card ? 'Diupload' : 'Tidak diupload')
                                    ->badge()
                                    ->color(fn ($record) => $record->student_card ? 'info' : 'gray'),
                            ])
                            ->columns(2),
                    ]),

                // Status Keseluruhan
                Section::make('Status Verifikasi')
                    ->schema([
                        IconEntry::make('all_verified')
                            ->label('Semua Dokumen Terverifikasi')
                            ->boolean()
                            ->trueColor('success')
                            ->falseColor('danger'),
                        TextEntry::make('verified_at')
                            ->label('Waktu Verifikasi')
                            ->dateTime('d F Y H:i')
                            ->visible(fn ($record) => $record->verified_at !== null),
                        TextEntry::make('verifier.name')
                            ->label('Diverifikasi Oleh')
                            ->visible(fn ($record) => $record->verified_by !== null),
                        TextEntry::make('verification_notes')
                            ->label('Catatan')
                            ->columnSpanFull()
                            ->visible(fn ($record) => !empty($record->verification_notes)),
                    ])
                    ->columns(2),
            ]);
    }
}