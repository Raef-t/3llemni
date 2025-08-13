<?php

namespace App\Filament\Resources\StudentExams\Pages;

use App\Filament\Resources\StudentExams\StudentExamResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentExam extends ViewRecord
{
    protected static string $resource = StudentExamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
