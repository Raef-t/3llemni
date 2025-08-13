<?php

namespace App\Filament\Resources\SubjectExams\Pages;

use App\Filament\Resources\SubjectExams\SubjectExamResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSubjectExam extends ViewRecord
{
    protected static string $resource = SubjectExamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
