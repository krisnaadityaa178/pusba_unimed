<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Test Management';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Payment Information')
                    ->schema([
                        Forms\Components\TextInput::make('payment_code')
                            ->disabled()
                            ->dehydrated(false)
                            ->label('Payment Code'),
                        
                        Forms\Components\Select::make('registration_id')
                            ->relationship('registration', 'registration_number')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->label('Registration'),
                        
                        Forms\Components\TextInput::make('amount')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->label('Amount'),
                        
                        Forms\Components\Select::make('payment_method')
                            ->options(Payment::paymentMethods())
                            ->required()
                            ->native(false)
                            ->label('Payment Method'),
                        
                        Forms\Components\TextInput::make('bank_name')
                            ->maxLength(255)
                            ->label('Bank Name'),
                        
                        Forms\Components\TextInput::make('account_name')
                            ->maxLength(255)
                            ->label('Account Name'),
                        
                        Forms\Components\TextInput::make('account_number')
                            ->maxLength(255)
                            ->label('Account Number'),
                        
                        Forms\Components\DateTimePicker::make('payment_date')
                            ->native(false)
                            ->label('Payment Date'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Payment Proof')
                    ->schema([
                        Forms\Components\FileUpload::make('proof_image')
                            ->image()
                            ->directory('payment-proofs')
                            ->imageEditor()
                            ->columnSpanFull()
                            ->label('Payment Proof Image'),
                    ]),

                Forms\Components\Section::make('Verification')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options(Payment::statuses())
                            ->required()
                            ->native(false)
                            ->label('Status'),
                        
                        Forms\Components\TextInput::make('receipt_number')
                            ->disabled()
                            ->dehydrated(false)
                            ->label('Receipt Number'),
                        
                        Forms\Components\Textarea::make('verification_notes')
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('Verification Notes'),
                        
                        Forms\Components\Textarea::make('rejection_reason')
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('Rejection Reason')
                            ->visible(fn ($get) => $get('status') === Payment::STATUS_REJECTED),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('payment_code')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable()
                    ->label('Payment Code'),
                
                Tables\Columns\TextColumn::make('registration.registration_number')
                    ->searchable()
                    ->sortable()
                    ->label('Registration')
                    ->url(fn ($record) => route('filament.admin.resources.registrations.view', $record->registration)),
                
                Tables\Columns\TextColumn::make('registration.full_name')
                    ->searchable()
                    ->label('Name'),
                
                Tables\Columns\TextColumn::make('amount')
                    ->money('IDR')
                    ->sortable()
                    ->label('Amount'),
                
                Tables\Columns\TextColumn::make('payment_method')
                    ->badge()
                    ->colors([
                        'primary' => Payment::METHOD_BANK_TRANSFER,
                        'success' => Payment::METHOD_CASH,
                        'warning' => Payment::METHOD_OTHER,
                    ])
                    ->label('Method'),
                
                Tables\Columns\ImageColumn::make('proof_image')
                    ->label('Proof')
                    ->size(50)
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'secondary' => Payment::STATUS_PENDING,
                        'info' => Payment::STATUS_SUBMITTED,
                        'success' => Payment::STATUS_VERIFIED,
                        'danger' => Payment::STATUS_REJECTED,
                    ])
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('payment_date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->label('Payment Date'),
                
                Tables\Columns\TextColumn::make('receipt_number')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Receipt No.'),
                
                Tables\Columns\TextColumn::make('verified_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Verified At'),
                
                Tables\Columns\TextColumn::make('verifier.name')
                    ->label('Verified By')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(Payment::statuses())
                    ->multiple(),
                
                Tables\Filters\SelectFilter::make('payment_method')
                    ->options(Payment::paymentMethods())
                    ->label('Payment Method'),
                
                Tables\Filters\Filter::make('payment_date')
                    ->form([
                        Forms\Components\DatePicker::make('payment_from')
                            ->label('Payment From'),
                        Forms\Components\DatePicker::make('payment_until')
                            ->label('Payment Until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['payment_from'], fn ($query, $date) => $query->whereDate('payment_date', '>=', $date))
                            ->when($data['payment_until'], fn ($query, $date) => $query->whereDate('payment_date', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    
                    Tables\Actions\Action::make('verify')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->visible(fn ($record) => $record->status === Payment::STATUS_SUBMITTED)
                        ->form([
                            Forms\Components\Textarea::make('verification_notes')
                                ->label('Verification Notes (Optional)')
                                ->rows(3),
                        ])
                        ->action(function ($record, array $data) {
                            $record->verify(auth()->id(), $data['verification_notes'] ?? null);
                            
                            Notification::make()
                                ->title('Payment Verified')
                                ->body('Receipt number: ' . $record->receipt_number)
                                ->success()
                                ->send();
                        }),
                    
                    Tables\Actions\Action::make('reject')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn ($record) => $record->status === Payment::STATUS_SUBMITTED)
                        ->form([
                            Forms\Components\Textarea::make('rejection_reason')
                                ->required()
                                ->label('Rejection Reason'),
                        ])
                        ->action(function ($record, array $data) {
                            $record->reject($data['rejection_reason'], auth()->id());
                            
                            Notification::make()
                                ->title('Payment Rejected')
                                ->danger()
                                ->send();
                        }),
                    
                    Tables\Actions\Action::make('print_receipt')
                        ->icon('heroicon-o-printer')
                        ->color('info')
                        ->visible(fn ($record) => $record->status === Payment::STATUS_VERIFIED)
                        ->url(fn ($record) => route('payment.receipt', $record->id))
                        ->openUrlInNewTab(),
                    
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('verify_selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if ($record->status === Payment::STATUS_SUBMITTED) {
                                    $record->verify(auth()->id());
                                }
                            }
                            
                            Notification::make()
                                ->title('Selected payments verified')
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
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'view' => Pages\ViewPayment::route('/{record}'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', Payment::STATUS_SUBMITTED)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}