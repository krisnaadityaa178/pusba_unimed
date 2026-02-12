<?php

namespace App\Filament\Resources\TestScheduleResource\Pages;

use App\Filament\Resources\TestScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTestSchedule extends EditRecord
{
    protected static string $resource = TestScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
