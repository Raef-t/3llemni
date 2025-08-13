<?php

namespace App\Filament\Resources\UnitLessons\Pages;

use App\Filament\Resources\UnitLessons\UnitLessonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUnitLessons extends ListRecords
{
    protected static string $resource = UnitLessonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
