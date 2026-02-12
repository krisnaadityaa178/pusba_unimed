<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegistrationResource\Pages;
use App\Filament\Resources\RegistrationResource\RelationManagers;
use App\Models\Registration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;

class RegistrationResource extends Resource
{
    protected static ?string $model = Registration::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Test Management';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Registration Information')
                    ->schema([
                        Forms\Components\TextInput::make('registration_number')
                            ->disabled()
                            ->dehydrated(false)
                            ->label('Registration Number'),
                        
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->label('User'),
                        
                        Forms\Components\Select::make('service_id')
                            ->relationship('service', 'name')
                            ->required()
                            ->native(false)
                            ->preload()
                            ->label('Service'),
                        
                        Forms\Components\Select::make('test_schedule_id')
                            ->relationship('testSchedule', 'test_date')
                            ->getOptionLabelFromRecordUsing(fn ($record) => 
                                $record->service->name . ' - ' . 
                                $record->test_date->format('d M Y') . ' (' . 
                                $record->start_time->format('H:i') . ')'
                            )
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->label('Test Schedule'),
                        
                        Forms\Components\Select::make('status')
                            ->options(Registration::statuses())
                            ->required()
                            ->native(false)
                            ->label('Status'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Participant Information')
                    ->schema([
                        Forms\Components\TextInput::make('full_name')
                            ->required()
                            ->maxLength(255)
                            ->label('Full Name'),
                        
                        Forms\Components\Select::make('id_type')
                            ->options(Registration::idTypes())
                            ->required()
                            ->native(false)
                            ->label('ID Type'),
                        
                        Forms\Components\TextInput::make('id_number')
                            ->required()
                            ->maxLength(255)
                            ->label('ID Number'),
                        
                        Forms\Components\DatePicker::make('id_validity_period')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->label('ID Validity Period'),
                        
                        Forms\Components\TextInput::make('mobile_number')
                            ->tel()
                            ->required()
                            ->maxLength(255)
                            ->label('Mobile Number'),
                        
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->label('Email'),
                        
                        Forms\Components\Select::make('study_level')
                            ->options(Registration::studyLevels())
                            ->required()
                            ->native(false)
                            ->label('Current Level of Study'),
                        
                        Forms\Components\Textarea::make('test_reason')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('Reason for Taking Test'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Status Tracking')
                    ->schema([
                        Forms\Components\Toggle::make('profile_completed')
                            ->label('Profile Completed')
                            ->disabled()
                            ->dehydrated(false),
                        
                        Forms\Components\Toggle::make('documents_uploaded')
                            ->label('Documents Uploaded')
                            ->disabled()
                            ->dehydrated(false),
                        
                        Forms\Components\Toggle::make('payment_confirmed')
                            ->label('Payment Confirmed')
                            ->disabled()
                            ->dehydrated(false),
                        
                        Forms\Components\Toggle::make('card_printed')
                            ->label('Card Printed')
                            ->disabled()
                            ->dehydrated(false),
                        
                        Forms\Components\Toggle::make('test_completed')
                            ->label('Test Completed'),
                        
                        Forms\Components\Toggle::make('certificate_downloaded')
                            ->label('Certificate Downloaded')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Admin Notes')
                    ->schema([
                        Forms\Components\Textarea::make('admin_notes')
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('Admin Notes'),
                        
                        Forms\Components\Textarea::make('rejection_reason')
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('Rejection Reason')
                            ->visible(fn ($get) => $get('status') === Registration::STATUS_REJECTED),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('registration_number')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable()
                    ->label('Reg. Number'),
                
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable()
                    ->sortable()
                    ->label('Name'),
                
                Tables\Columns\TextColumn::make('user.email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('User Email'),
                
                Tables\Columns\TextColumn::make('service.name')
                    ->sortable()
                    ->searchable()
                    ->label('Service'),
                
                Tables\Columns\TextColumn::make('testSchedule.test_date')
                    ->date('d M Y')
                    ->sortable()
                    ->label('Test Date')
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => Registration::STATUS_PENDING,
                        'info' => Registration::STATUS_AWAITING_PAYMENT,
                        'primary' => Registration::STATUS_PAYMENT_SUBMITTED,
                        'success' => [
                            Registration::STATUS_PAYMENT_VERIFIED,
                            Registration::STATUS_APPROVED,
                            Registration::STATUS_COMPLETED,
                        ],
                        'danger' => [
                            Registration::STATUS_REJECTED,
                            Registration::STATUS_CANCELLED,
                        ],
                    ])
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('payment_confirmed')
                    ->boolean()
                    ->label('Paid')
                    ->toggleable(),
                
                Tables\Columns\IconColumn::make('documents_uploaded')
                    ->boolean()
                    ->label('Docs')
                    ->toggleable(),
                
                Tables\Columns\IconColumn::make('card_printed')
                    ->boolean()
                    ->label('Card')
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\IconColumn::make('test_completed')
                    ->boolean()
                    ->label('Test Done')
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Registered At'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('service_id')
                    ->relationship('service', 'name')
                    ->label('Service'),
                
                Tables\Filters\SelectFilter::make('status')
                    ->options(Registration::statuses())
                    ->multiple(),
                
                Tables\Filters\TernaryFilter::make('payment_confirmed')
                    ->label('Payment Status')
                    ->placeholder('All registrations')
                    ->trueLabel('Paid')
                    ->falseLabel('Unpaid'),
                
                Tables\Filters\TernaryFilter::make('documents_uploaded')
                    ->label('Documents Status')
                    ->placeholder('All registrations')
                    ->trueLabel('Uploaded')
                    ->falseLabel('Not uploaded'),
                
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('Registered From'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Registered Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    
                    Tables\Actions\Action::make('approve')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->visible(fn ($record) => $record->status === Registration::STATUS_PAYMENT_VERIFIED)
                        ->action(function ($record) {
                            $record->approve(auth()->id());
                            
                            Notification::make()
                                ->title('Registration Approved')
                                ->success()
                                ->send();
                        }),
                    
                    Tables\Actions\Action::make('reject')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->form([
                            Forms\Components\Textarea::make('rejection_reason')
                                ->required()
                                ->label('Rejection Reason'),
                        ])
                        ->action(function ($record, array $data) {
                            $record->reject($data['rejection_reason'], auth()->id());
                            
                            Notification::make()
                                ->title('Registration Rejected')
                                ->danger()
                                ->send();
                        }),
                    
                    Tables\Actions\Action::make('view_payment')
                        ->icon('heroicon-o-currency-dollar')
                        ->color('info')
                        ->url(fn ($record) => $record->payment 
                            ? route('filament.admin.resources.payments.view', $record->payment) 
                            : null)
                        ->visible(fn ($record) => $record->payment !== null),
                    
                    Tables\Actions\Action::make('view_documents')
                        ->icon('heroicon-o-document-text')
                        ->color('warning')
                        ->url(fn ($record) => $record->documents 
                            ? route('filament.admin.resources.participant-documents.view', $record->documents) 
                            : null)
                        ->visible(fn ($record) => $record->documents !== null),
                    
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('approve_selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if ($record->status === Registration::STATUS_PAYMENT_VERIFIED) {
                                    $record->approve(auth()->id());
                                }
                            }
                            
                            Notification::make()
                                ->title('Selected registrations approved')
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
            RelationManagers\PaymentRelationManager::class,
            RelationManagers\DocumentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRegistrations::route('/'),
            'create' => Pages\CreateRegistration::route('/create'),
            'view' => Pages\ViewRegistration::route('/{record}'),
            'edit' => Pages\EditRegistration::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', Registration::STATUS_PAYMENT_SUBMITTED)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user', 'service', 'testSchedule', 'payment', 'documents']);
    }
}