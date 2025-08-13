<?php

namespace App\Filament\Resources\UnitLessons\Pages;

use App\Filament\Resources\UnitLessons\UnitLessonResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUnitLesson extends ViewRecord
{
    protected static string $resource = UnitLessonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
