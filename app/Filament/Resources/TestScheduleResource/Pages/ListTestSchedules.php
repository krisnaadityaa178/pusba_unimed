<?php

namespace App\Filament\Resources\TestScheduleResource\Pages;

use App\Filament\Resources\TestScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTestSchedules extends ListRecords
{
    protected static string $resource = TestScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
