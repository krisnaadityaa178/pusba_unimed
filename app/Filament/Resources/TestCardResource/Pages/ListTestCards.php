<?php

namespace App\Filament\Resources\TestCardResource\Pages;

use App\Filament\Resources\TestCardResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTestCards extends ListRecords
{
    protected static string $resource = TestCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
