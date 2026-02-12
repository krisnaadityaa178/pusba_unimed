<?php

namespace App\Filament\Resources\TestimonialResource\Pages;

use App\Filament\Resources\TestimonialResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class ViewTestimonial extends ViewRecord
{
    protected static string $resource = TestimonialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            
            Actions\Action::make('approve')
                ->label('Approve Testimonial')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn ($record) => !$record->is_approved)
                ->action(function ($record) {
                    $record->approve();
                    $this->notify('success', 'Testimonial approved successfully!');
                }),
            
            Actions\Action::make('toggle_featured')
                ->label(fn ($record) => $record->is_featured ? 'Remove from Featured' : 'Mark as Featured')
                ->icon('heroicon-o-star')
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn ($record) => $record->is_approved)
                ->action(function ($record) {
                    $record->toggleFeatured();
                    $action = $record->is_featured ? 'added to' : 'removed from';
                    $this->notify('success', "Testimonial {$action} featured!");
                }),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Testimonial Information')
                    ->schema([
                        TextEntry::make('registration.registration_number')
                            ->label('Registration Number')
                            ->copyable(),
                        TextEntry::make('name')
                            ->label('Participant Name')
                            ->weight('bold'),
                        TextEntry::make('service_taken')
                            ->label('Service')
                            ->badge()
                            ->color('info'),
                        TextEntry::make('rating')
                            ->label('Rating')
                            ->formatStateUsing(fn (int $state): string => str_repeat('⭐', $state) . " ({$state}/5)"),
                    ])
                    ->columns(2),

                Section::make('Testimonial Content')
                    ->schema([
                        TextEntry::make('testimonial')
                            ->label('Testimonial')
                            ->columnSpanFull(),
                        
                        ImageEntry::make('photo')
                            ->label('Photo')
                            ->visible(fn ($record) => $record->photo !== null),
                    ]),

                Section::make('Status')
                    ->schema([
                        TextEntry::make('is_approved')
                            ->label('Approved')
                            ->badge()
                            ->color(fn (bool $state): string => $state ? 'success' : 'warning')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No'),
                        
                        TextEntry::make('is_featured')
                            ->label('Featured')
                            ->badge()
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No'),
                        
                        TextEntry::make('approved_at')
                            ->label('Approved At')
                            ->dateTime('d F Y H:i')
                            ->visible(fn ($record) => $record->approved_at !== null),
                        
                        TextEntry::make('created_at')
                            ->label('Submitted At')
                            ->dateTime('d F Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }
}