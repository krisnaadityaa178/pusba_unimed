<?php

namespace App\Filament\Resources\RegistrationResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'documents';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('photo')
                    ->image()
                    ->disabled()
                    ->label('Photo'),
                
                Forms\Components\FileUpload::make('id_card')
                    ->image()
                    ->disabled()
                    ->label('ID Card'),
                
                Forms\Components\FileUpload::make('student_card')
                    ->image()
                    ->disabled()
                    ->label('Student Card'),
                
                Forms\Components\FileUpload::make('supporting_document')
                    ->image()
                    ->disabled()
                    ->label('Supporting Document'),
                
                Forms\Components\Toggle::make('photo_verified')
                    ->label('Photo Verified'),
                
                Forms\Components\Toggle::make('id_card_verified')
                    ->label('ID Card Verified'),
                
                Forms\Components\Toggle::make('all_verified')
                    ->label('All Verified'),
                
                Forms\Components\Textarea::make('verification_notes')
                    ->rows(3)
                    ->label('Verification Notes'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->size(60),
                
                Tables\Columns\ImageColumn::make('id_card')
                    ->size(60)
                    ->label('ID Card'),
                
                Tables\Columns\IconColumn::make('photo_verified')
                    ->boolean()
                    ->label('Photo OK'),
                
                Tables\Columns\IconColumn::make('id_card_verified')
                    ->boolean()
                    ->label('ID OK'),
                
                Tables\Columns\IconColumn::make('all_verified')
                    ->boolean()
                    ->label('All OK'),
                
                Tables\Columns\TextColumn::make('verified_at')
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