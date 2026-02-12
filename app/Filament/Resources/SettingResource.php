<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'System';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Section::make('Setting Information')
                ->schema([
                    Forms\Components\TextInput::make('key')
                        ->label('Setting Key')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->disabled(fn ($record) => $record !== null),
                    
                    Forms\Components\Select::make('group')
                        ->label('Group')
                        ->options([
                            Setting::GROUP_GENERAL => 'General',
                            Setting::GROUP_CONTACT => 'Contact',
                            Setting::GROUP_PAYMENT => 'Payment',
                            Setting::GROUP_SOCIAL => 'Social Media',
                            Setting::GROUP_SEO => 'SEO',
                        ])
                        ->required(),
                    
                    Forms\Components\Select::make('type')
                        ->label('Type')
                        ->options([
                            Setting::TYPE_TEXT => 'Text',
                            Setting::TYPE_TEXTAREA => 'Textarea',
                            Setting::TYPE_IMAGE => 'Image',
                            Setting::TYPE_BOOLEAN => 'Boolean',
                            Setting::TYPE_NUMBER => 'Number',
                        ])
                        ->required()
                        ->reactive(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Setting Value')
                ->schema(function (Forms\Get $get) {
                    $type = $get('type');
                    
                    return match($type) {
                        Setting::TYPE_TEXT => [
                            Forms\Components\TextInput::make('value')
                                ->label('Value')
                                ->maxLength(65535),
                        ],
                        Setting::TYPE_TEXTAREA => [
                            Forms\Components\Textarea::make('value')
                                ->label('Value')
                                ->rows(5)
                                ->maxLength(65535),
                        ],
                        Setting::TYPE_IMAGE => [
                            Forms\Components\FileUpload::make('value')
                                ->label('Image')
                                ->image()
                                ->directory('settings')
                                ->visibility('public')
                                ->maxSize(2048)
                                ->columnSpanFull(),
                        ],
                        Setting::TYPE_BOOLEAN => [
                            Forms\Components\Toggle::make('value')
                                ->label('Value')
                                ->inline(false),
                        ],
                        Setting::TYPE_NUMBER => [
                            Forms\Components\TextInput::make('value')
                                ->label('Value')
                                ->numeric()
                                ->step(0.01),
                        ],
                        default => [
                            Forms\Components\TextInput::make('value')
                                ->label('Value'),
                        ],
                    };
                })
                ->columns(1),
        ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable()
                    ->label('Key'),
                
                Tables\Columns\TextColumn::make('group')
                    ->badge()
                    ->colors([
                        'primary' => Setting::GROUP_GENERAL,
                        'success' => Setting::GROUP_CONTACT,
                        'warning' => Setting::GROUP_PAYMENT,
                        'info' => Setting::GROUP_SOCIAL,
                        'danger' => Setting::GROUP_SEO,
                    ])
                    ->sortable()
                    ->label('Group'),
                
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->label('Type'),
                
                Tables\Columns\TextColumn::make('value')
                    ->limit(50)
                    ->formatStateUsing(function ($record, $state) {
                        if ($record->type === Setting::TYPE_IMAGE) {
                            return 'Image: ' . basename($state);
                        }
                        if ($record->type === Setting::TYPE_BOOLEAN) {
                            return $state ? 'Yes' : 'No';
                        }
                        return $state;
                    })
                    ->label('Value'),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->label('Last Updated'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->options(Setting::groups()),
                
                Tables\Filters\SelectFilter::make('type')
                    ->options(Setting::types()),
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
            ->defaultSort('group', 'asc');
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
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}