<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestScheduleResource\Pages;
use App\Models\TestSchedule;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestScheduleResource extends Resource
{
    protected static ?string $model = TestSchedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Test Management';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Schedule Information')
                    ->schema([
                        Forms\Components\Select::make('service_id')
                            ->relationship('service', 'name')
                            ->required()
                            ->native(false)
                            ->preload()
                            ->searchable(),
                        
                        Forms\Components\DatePicker::make('test_date')
                            ->required()
                            ->native(false)
                            ->minDate(now())
                            ->displayFormat('d/m/Y'),
                        
                        Forms\Components\TimePicker::make('start_time')
                            ->required()
                            ->native(false)
                            ->seconds(false),
                        
                        Forms\Components\TimePicker::make('end_time')
                            ->required()
                            ->native(false)
                            ->seconds(false)
                            ->after('start_time'),
                        
                        Forms\Components\TextInput::make('location')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        
                        Forms\Components\TextInput::make('quota')
                            ->required()
                            ->numeric()
                            ->default(50)
                            ->minValue(1)
                            ->maxValue(500),
                        
                        Forms\Components\TextInput::make('registered')
                            ->numeric()
                            ->default(0)
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Registration Period')
                    ->schema([
                        Forms\Components\DatePicker::make('registration_open')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->label('Registration Opens'),
                        
                        Forms\Components\DatePicker::make('registration_close')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->label('Registration Closes')
                            ->after('registration_open'),
                        
                        Forms\Components\Toggle::make('is_available')
                            ->label('Available for Registration')
                            ->default(true)
                            ->inline(false),
                        
                        Forms\Components\Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('service.name')
                    ->sortable()
                    ->searchable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('test_date')
                    ->date('d M Y')
                    ->sortable()
                    ->label('Test Date'),
                
                Tables\Columns\TextColumn::make('start_time')
                    ->time('H:i')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('end_time')
                    ->time('H:i')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('location')
                    ->searchable()
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('registered')
                    ->label('Participants')
                    ->formatStateUsing(fn ($record) => $record->registered . ' / ' . $record->quota)
                    ->badge()
                    ->color(fn ($record) => $record->isFull() ? 'danger' : 'success'),
                
                Tables\Columns\IconColumn::make('is_available')
                    ->boolean()
                    ->label('Available'),
                
                Tables\Columns\TextColumn::make('registration_open')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('registration_close')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('service_id')
                    ->relationship('service', 'name')
                    ->label('Service'),
                
                Tables\Filters\TernaryFilter::make('is_available')
                    ->label('Availability')
                    ->placeholder('All schedules')
                    ->trueLabel('Available only')
                    ->falseLabel('Unavailable only'),
                
                Tables\Filters\Filter::make('upcoming')
                    ->query(fn ($query) => $query->where('test_date', '>=', now()))
                    ->label('Upcoming only'),
                
                Tables\Filters\Filter::make('full')
                    ->query(fn ($query) => $query->whereColumn('registered', '>=', 'quota'))
                    ->label('Full schedules'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('test_date', 'asc');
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
            'index' => Pages\ListTestSchedules::route('/'),
            'create' => Pages\CreateTestSchedule::route('/create'),
            'edit' => Pages\EditTestSchedule::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::upcoming()->available()->count();
    }
}