<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParticipantDocumentResource\Pages;
use App\Models\ParticipantDocument;
use App\Models\Registration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ParticipantDocumentResource extends Resource
{
    protected static ?string $model = ParticipantDocument::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';
    protected static ?string $navigationLabel = 'Documents';
    protected static ?string $navigationGroup = 'Registrations';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Registration Info')
                    ->schema([
                        Forms\Components\Select::make('registration_id')
                            ->relationship('registration', 'registration_number')
                            ->searchable()
                            ->required()
                            ->label('Registration'),
                    ]),

                Forms\Components\Section::make('Document Verification')
                    ->schema([
                        // Foto
                        Forms\Components\Group::make([
                            Forms\Components\FileUpload::make('photo')
                                ->label('Passport Photo')
                                ->image()
                                ->directory('documents/photos')
                                ->visibility('public')
                                ->columnSpan(1),
                            Forms\Components\Toggle::make('photo_verified')
                                ->label('Verify Photo')
                                ->onColor('success')
                                ->offColor('danger')
                                ->columnSpan(1),
                        ])->columns(2),

                        Forms\Components\Placeholder::make('photo_divider')
                            ->content('─────────────────────────')
                            ->label(''),

                        // Ijazah (untuk alumni)
                        Forms\Components\Group::make([
                            Forms\Components\FileUpload::make('ijazah')
                                ->label('Ijazah UNIMED (Alumni Only)')
                                ->image()
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
                                ->directory('documents/ijazah')
                                ->visibility('public')
                                ->columnSpan(1)
                                ->visible(fn ($record) => $record?->registration?->is_alumni),
                            Forms\Components\Toggle::make('ijazah_verified')
                                ->label('Verify Ijazah (Alumni Discount)')
                                ->onColor('success')
                                ->offColor('danger')
                                ->columnSpan(1)
                                ->visible(fn ($record) => $record?->registration?->is_alumni)
                                ->helperText('Verifikasi ini akan mengaktifkan diskon 9% untuk alumni'),
                        ])->columns(2),

                        Forms\Components\Placeholder::make('other_divider')
                            ->content('─────────────────────────')
                            ->label(''),

                        // Kartu Mahasiswa
                        Forms\Components\FileUpload::make('student_card')
                            ->label('Student Card (Optional)')
                            ->image()
                            ->directory('documents/student-cards')
                            ->visibility('public'),

                        // Dokumen Pendukung
                        Forms\Components\FileUpload::make('supporting_document')
                            ->label('Supporting Document (Optional)')
                            ->image()
                            ->directory('documents/supporting')
                            ->visibility('public'),

                        Forms\Components\Toggle::make('all_verified')
                            ->label('Mark ALL Documents as Verified')
                            ->onColor('success')
                            ->offColor('danger')
                            ->helperText('Aktifkan ini jika semua dokumen sudah diverifikasi'),

                        Forms\Components\Textarea::make('verification_notes')
                            ->label('Verification Notes')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('registration.registration_number')
                    ->label('Registration #')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('registration.full_name')
                    ->label('Participant Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('registration.service.name')
                    ->label('Service')
                    ->badge()
                    ->color('info'),

                Tables\Columns\IconColumn::make('registration.is_alumni')
                    ->label('Alumni')
                    ->boolean()
                    ->trueIcon('heroicon-o-academic-cap')
                    ->falseIcon('heroicon-o-user')
                    ->trueColor('info')
                    ->falseColor('gray'),

                // Foto
                Tables\Columns\IconColumn::make('photo')
                    ->label('Photo')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->getStateUsing(fn ($record) => !empty($record->photo)),

                Tables\Columns\IconColumn::make('photo_verified')
                    ->label('Photo ✓')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('warning'),

                // Ijazah
                Tables\Columns\IconColumn::make('ijazah')
                    ->label('Ijazah')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->getStateUsing(fn ($record) => !empty($record->ijazah))
                    ->visible(fn ($record) => $record?->registration?->is_alumni ?? true),

                Tables\Columns\IconColumn::make('ijazah_verified')
                    ->label('Ijazah ✓')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('warning'),

                Tables\Columns\IconColumn::make('all_verified')
                    ->label('All Verified')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('verified_at')
                    ->label('Verified At')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('all_verified')
                    ->label('Verification Status')
                    ->placeholder('All Documents')
                    ->trueLabel('Verified')
                    ->falseLabel('Not Verified'),

                Tables\Filters\TernaryFilter::make('registration.is_alumni')
                    ->label('Alumni Status')
                    ->placeholder('All')
                    ->trueLabel('Alumni Only')
                    ->falseLabel('Non-Alumni Only'),
            ])
            ->actions([
                Tables\Actions\Action::make('verify_all')
                    ->label('Verify All')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Semua Dokumen')
                    ->modalDescription('Apakah Anda yakin ingin memverifikasi semua dokumen peserta ini?')
                    ->visible(fn ($record) => !$record->all_verified && $record->isComplete())
                    ->form([
                        Forms\Components\Textarea::make('verification_notes')
                            ->label('Catatan Verifikasi')
                            ->rows(3),
                    ])
                    ->action(function ($record, array $data) {
                        $record->verifyAll(auth()->id(), $data['verification_notes'] ?? null);

                        \Filament\Notifications\Notification::make()
                            ->title('Dokumen Terverifikasi!')
                            ->body('Semua dokumen berhasil diverifikasi.')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('verify_photo')
                    ->label('Verify Photo')
                    ->icon('heroicon-o-camera')
                    ->color('info')
                    ->visible(fn ($record) => !empty($record->photo) && !$record->photo_verified)
                    ->action(function ($record) {
                        $record->update(['photo_verified' => true]);

                        \Filament\Notifications\Notification::make()
                            ->title('Foto Terverifikasi!')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('verify_ijazah')
                    ->label('Verify Ijazah + Diskon')
                    ->icon('heroicon-o-academic-cap')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Ijazah & Aktifkan Diskon Alumni')
                    ->modalDescription(function ($record) {
                        $base = $record->registration->service->price;
                        $final = max(0, $base - App\Models\Registration::ALUMNI_DISCOUNT_AMOUNT);
                        return "Diskon Rp. 50.000 akan aktif. Harga berubah dari Rp " .
                        number_format($base, 0, ',', '.') . "-> Rp " . 
                        number_format($final, 0, ',', '.');
                    })
                    ->visible(fn ($record) => $record->registration->is_alumni && !empty($record->ijazah) && !$record->ijazah_verified)
                    ->action(function ($record) {
                        // Verifikasi ijazah
                        $record->update(['ijazah_verified' => true]);

                        // Aktifkan diskon alumni
                        $registration = $record->registration;
                        $basePrice = $registration->service->price;
                        $finalPrice = max(0, $basePrice - Registration::ALUMNI_DISCOUNT_AMOUNT);

                        $registration->update([
                            'alumni_verified'     => true,
                            'discount_percentage' => 0,
                            'final_price'         => $finalPrice,
                        ]);

                        // Update payment amount
                        if ($registration->payment) {
                            $registration->payment->update(['amount' => $finalPrice]);
                        }

                        \Filament\Notifications\Notification::make()
                            ->title('Ijazah Terverifikasi!')
                            ->body("Diskon Rp 50.000 aktif. Harga final: Rp " . number_format($finalPrice, 0, ',', '.'))
                            ->success()
                            ->send();
                        }),

                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListParticipantDocuments::route('/'),
            'create' => Pages\CreateParticipantDocument::route('/create'),
            'view'   => Pages\ViewParticipantDocument::route('/{record}'),
            'edit'   => Pages\EditParticipantDocument::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('all_verified', false)
            ->whereHas('registration', fn ($q) => $q->whereNotIn('status', ['rejected', 'cancelled']))
            ->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}