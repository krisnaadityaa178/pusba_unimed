<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestCardResource\Pages;
use App\Models\TestCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class TestCardResource extends Resource
{
    protected static ?string $model = TestCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Test Management';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Test Cards';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Test Card Information')
                    ->schema([
                        Forms\Components\Select::make('registration_id')
                            ->relationship('registration', 'registration_number')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->label('Registration'),
                        
                        Forms\Components\TextInput::make('card_number')
                            ->disabled()
                            ->dehydrated(false)
                            ->label('Card Number'),
                        
                        Forms\Components\FileUpload::make('qr_code')
                            ->image()
                            ->disabled()
                            ->label('QR Code'),
                        
                        Forms\Components\TextInput::make('print_count')
                            ->numeric()
                            ->disabled()
                            ->default(0)
                            ->label('Print Count'),
                        
                        Forms\Components\DateTimePicker::make('generated_at')
                            ->disabled()
                            ->label('Generated At'),
                        
                        Forms\Components\DateTimePicker::make('printed_at')
                            ->disabled()
                            ->label('Last Printed At'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('card_number')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable()
                    ->label('Card Number'),
                
                Tables\Columns\TextColumn::make('registration.registration_number')
                    ->searchable()
                    ->sortable()
                    ->label('Registration')
                    ->url(fn ($record) => route('filament.admin.resources.registrations.view', $record->registration)),
                
                Tables\Columns\TextColumn::make('registration.full_name')
                    ->searchable()
                    ->label('Participant Name'),
                
                Tables\Columns\TextColumn::make('registration.service.name')
                    ->label('Service'),
                
                Tables\Columns\ImageColumn::make('qr_code')
                    ->size(50)
                    ->label('QR Code'),
                
                Tables\Columns\TextColumn::make('print_count')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray')
                    ->label('Printed'),
                
                Tables\Columns\TextColumn::make('generated_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Generated'),
                
                Tables\Columns\TextColumn::make('printed_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Last Print'),
            ])
            ->filters([
                Tables\Filters\Filter::make('printed')
                    ->query(fn ($query) => $query->where('print_count', '>', 0))
                    ->label('Printed cards only'),
                
                Tables\Filters\Filter::make('not_printed')
                    ->query(fn ($query) => $query->where('print_count', '=', 0))
                    ->label('Not printed yet'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    
                    Tables\Actions\Action::make('generate_qr')
                        ->icon('heroicon-o-qr-code')
                        ->color('info')
                        ->visible(fn ($record) => !$record->qr_code)
                        ->action(function ($record) {
                            $record->generateQRCode();
                            
                            Notification::make()
                                ->title('QR Code Generated')
                                ->success()
                                ->send();
                        }),
                    
                    Tables\Actions\Action::make('print_card')
                        ->icon('heroicon-o-printer')
                        ->color('success')
                        ->url(fn ($record) => route('test-card.print', $record->id))
                        ->openUrlInNewTab()
                        ->action(function ($record) {
                            $record->incrementPrintCount();
                        }),
                    
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('generate_qr_codes')
                        ->icon('heroicon-o-qr-code')
                        ->color('info')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if (!$record->qr_code) {
                                    $record->generateQRCode();
                                }
                            }
                            
                            Notification::make()
                                ->title('QR Codes Generated')
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('generated_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestCards::route('/'),
            'create' => Pages\CreateTestCard::route('/create'),
            'view' => Pages\ViewTestCard::route('/{record}'),
            'edit' => Pages\EditTestCard::route('/{record}/edit'),
        ];
    }
}