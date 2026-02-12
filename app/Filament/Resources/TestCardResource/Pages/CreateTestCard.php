<?php

namespace App\Filament\Resources\TestCardResource\Pages;

use App\Filament\Resources\TestCardResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTestCard extends CreateRecord
{
    protected static string $resource = TestCardResource::class;
}
