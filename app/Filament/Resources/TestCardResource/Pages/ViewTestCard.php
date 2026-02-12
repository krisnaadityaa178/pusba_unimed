<?php

namespace App\Filament\Resources\TestCardResource\Pages;

use App\Filament\Resources\TestCardResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTestCard extends ViewRecord 
{
    protected static string $resource = TestCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}