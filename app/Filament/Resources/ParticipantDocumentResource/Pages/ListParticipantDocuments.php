<?php

namespace App\Filament\Resources\ParticipantDocumentResource\Pages;

use App\Filament\Resources\ParticipantDocumentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListParticipantDocuments extends ListRecords
{
    protected static string $resource = ParticipantDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
