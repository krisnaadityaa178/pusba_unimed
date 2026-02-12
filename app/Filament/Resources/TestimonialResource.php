<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Testimonial Information')
                    ->schema([
                        Forms\Components\Select::make('registration_id')
                            ->relationship('registration', 'registration_number')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->label('Registration'),
                        
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->label('User'),
                        
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Display Name'),
                        
                        Forms\Components\TextInput::make('service_taken')
                            ->required()
                            ->maxLength(255)
                            ->label('Service Taken'),
                        
                        Forms\Components\Select::make('rating')
                            ->options([
                                1 => '⭐ (1 Star)',
                                2 => '⭐⭐ (2 Stars)',
                                3 => '⭐⭐⭐ (3 Stars)',
                                4 => '⭐⭐⭐⭐ (4 Stars)',
                                5 => '⭐⭐⭐⭐⭐ (5 Stars)',
                            ])
                            ->required()
                            ->native(false)
                            ->default(5),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Testimonial Content')
                    ->schema([
                        Forms\Components\Textarea::make('testimonial')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull()
                            ->label('Testimonial Text'),
                        
                        Forms\Components\FileUpload::make('photo')
                            ->image()
                            ->directory('testimonials')
                            ->imageEditor()
                            ->columnSpanFull()
                            ->label('Photo (Optional)'),
                    ]),

                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\Toggle::make('is_approved')
                            ->label('Approved')
                            ->default(false),
                        
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Featured')
                            ->default(false)
                            ->helperText('Featured testimonials will be shown on homepage'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name)),
                
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->label('Name'),
                
                Tables\Columns\TextColumn::make('service_taken')
                    ->searchable()
                    ->label('Service'),
                
                Tables\Columns\TextColumn::make('rating')
                    ->formatStateUsing(fn ($state) => str_repeat('⭐', $state))
                    ->label('Rating'),
                
                Tables\Columns\TextColumn::make('testimonial')
                    ->limit(50)
                    ->wrap()
                    ->label('Testimonial'),
                
                Tables\Columns\IconColumn::make('is_approved')
                    ->boolean()
                    ->label('Approved'),
                
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Approval Status')
                    ->placeholder('All testimonials')
                    ->trueLabel('Approved only')
                    ->falseLabel('Pending only'),
                
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured Status')
                    ->placeholder('All testimonials')
                    ->trueLabel('Featured only')
                    ->falseLabel('Not featured'),
                
                Tables\Filters\SelectFilter::make('rating')
                    ->options([
                        5 => '5 Stars',
                        4 => '4 Stars',
                        3 => '3 Stars',
                        2 => '2 Stars',
                        1 => '1 Star',
                    ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    
                    Tables\Actions\Action::make('approve')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->visible(fn ($record) => !$record->is_approved)
                        ->action(function ($record) {
                            $record->approve();
                            
                            Notification::make()
                                ->title('Testimonial Approved')
                                ->success()
                                ->send();
                        }),
                    
                    Tables\Actions\Action::make('toggle_featured')
                        ->icon('heroicon-o-star')
                        ->color('warning')
                        ->label(fn ($record) => $record->is_featured ? 'Remove from Featured' : 'Add to Featured')
                        ->action(function ($record) {
                            $record->toggleFeatured();
                            
                            Notification::make()
                                ->title($record->is_featured ? 'Added to Featured' : 'Removed from Featured')
                                ->success()
                                ->send();
                        }),
                    
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('approve_selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->approve();
                            }
                            
                            Notification::make()
                                ->title('Selected testimonials approved')
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'view' => Pages\ViewTestimonial::route('/{record}'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_approved', false)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}