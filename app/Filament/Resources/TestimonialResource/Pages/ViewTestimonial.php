<?php

namespace App\Filament\Resources\TestimonialResource\Pages;

use App\Filament\Resources\TestimonialResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;

class ViewTestimonial extends ViewRecord
{
    protected static string $resource = TestimonialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Approve - tampilkan di homepage
                Actions\Action::make('approve')
                ->label('Approve')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Approve Testimoni')
                ->modalDescription('Testimoni ini akan disetujui dan bisa ditampilkan di homepage.')
                ->visible(fn ($record) => !$record->is_approved)
                ->action(function ($record) {
                    $record->approve(auth()->id());

                    \Filament\Notifications\Notification::make()
                        ->title('Testimoni Disetujui!')
                        ->body('Testimoni sudah di-approve. Klik "Tampilkan di Homepage" untuk menampilkan.')
                        ->success()
                        ->send();
                }),

            // Tampilkan di Homepage (Feature)
                Actions\Action::make('feature')
                ->label('Tampilkan di Homepage')
                ->icon('heroicon-o-star')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Tampilkan di Homepage?')
                ->modalDescription('Testimoni ini akan muncul di slider homepage.')
                ->visible(fn ($record) => $record->is_approved && !$record->is_featured)
                ->action(function ($record) {
                    try {
                        $record->feature();

                        \Filament\Notifications\Notification::make()
                            ->title('Ditampilkan di Homepage!')
                            ->body('Testimoni sekarang muncul di slider homepage.')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        \Filament\Notifications\Notification::make()
                            ->title('Error')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            // Hapus dari Homepage
                Actions\Action::make('unfeature')
                ->label('Hapus dari Homepage')
                ->icon('heroicon-o-star')
                ->color('gray')
                ->requiresConfirmation()
                ->modalHeading('Hapus dari Homepage?')
                ->visible(fn ($record) => $record->is_featured)
                ->action(function ($record) {
                    $record->unfeature();

                    \Filament\Notifications\Notification::make()
                        ->title('Dihapus dari Homepage')
                        ->warning()
                        ->send();
                }),


            // Reject
            Actions\Action::make('reject')
            ->label('Reject')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('Tolak Testimoni?')
            ->modalDescription('Testimoni akan ditolak dan tidak ditampilkan.')
            ->visible(fn ($record) => $record->is_approved)
            ->action(function ($record) {
                $record->reject();

                \Filament\Notifications\Notification::make()
                    ->title('Testimoni Ditolak')
                    ->warning()
                    ->send();
            }),

        Actions\EditAction::make(),
        Actions\DeleteAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('Informasi Peserta')
                ->schema([
                    TextEntry::make('name')->label('Nama')->weight('bold'),
                    TextEntry::make('service_taken')->label('Layanan')->badge()->color('info'),
                    TextEntry::make('registration.registration_number')->label('No. Registrasi'),
                    TextEntry::make('created_at')->label('Tanggal Submit')->dateTime('d F Y H:i'),
                ])
                ->columns(2),

            Section::make('Isi Testimoni')
                ->schema([
                    TextEntry::make('rating')
                        ->label('Rating')
                        ->formatStateUsing(fn ($state) => str_repeat('★', $state) . str_repeat('☆', 5 - $state) . " ($state/5)")
                        ->color('warning'),
                    TextEntry::make('testimonial')
                        ->label('Testimoni')
                        ->columnSpanFull()
                        ->prose(),
                    ImageEntry::make('photo')
                        ->label('Foto')
                        ->visible(fn ($record) => !empty($record->photo)),
                ]),

            Section::make('Status')
                ->schema([
                    IconEntry::make('is_approved')
                        ->label('Disetujui')->boolean(),
                    IconEntry::make('is_featured')
                        ->label('Tampil di Homepage')->boolean(),
                    TextEntry::make('display_order')
                        ->label('Urutan Tampil')
                        ->visible(fn ($record) => $record->is_featured),
                    TextEntry::make('approved_at')
                        ->label('Waktu Approve')->dateTime('d F Y H:i')
                        ->visible(fn ($record) => $record->approved_at !== null),
                ])
                ->columns(2),
        ]);
    }
}