<?php

namespace App\Filament\Resources\StudyPaths\Pages;

use App\Filament\Resources\StudyPaths\StudyPathResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStudyPath extends ViewRecord
{
    protected static string $resource = StudyPathResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
