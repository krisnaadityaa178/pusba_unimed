<?php

namespace App\Filament\Resources\RegistrationResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Payment;

class PaymentRelationManager extends RelationManager
{
    protected static string $relationship = 'payment';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('payment_code')
                    ->disabled()
                    ->label('Payment Code'),
                
                Forms\Components\TextInput::make('amount')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled()
                    ->label('Amount'),
                
                Forms\Components\Select::make('payment_method')
                    ->options(Payment::paymentMethods())
                    ->disabled()
                    ->label('Payment Method'),
                
                Forms\Components\TextInput::make('bank_name')
                    ->disabled()
                    ->label('Bank Name'),
                
                Forms\Components\DateTimePicker::make('payment_date')
                    ->disabled()
                    ->label('Payment Date'),
                
                Forms\Components\Select::make('status')
                    ->options(Payment::statuses())
                    ->required()
                    ->native(false),
                
                Forms\Components\FileUpload::make('proof_image')
                    ->image()
                    ->disabled()
                    ->label('Proof Image'),
                
                Forms\Components\Textarea::make('verification_notes')
                    ->rows(3)
                    ->label('Verification Notes'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('payment_code')
            ->columns([
                Tables\Columns\TextColumn::make('payment_code')
                    ->label('Code'),
                
                Tables\Columns\TextColumn::make('amount')
                    ->money('IDR'),
                
                Tables\Columns\TextColumn::make('payment_method')
                    ->badge(),
                
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'secondary' => Payment::STATUS_PENDING,
                        'info' => Payment::STATUS_SUBMITTED,
                        'success' => Payment::STATUS_VERIFIED,
                        'danger' => Payment::STATUS_REJECTED,
                    ]),
                
                Tables\Columns\TextColumn::make('payment_date')
                    ->dateTime(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                //
            ]);
    }
}