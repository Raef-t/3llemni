<?php

namespace App\Filament\Resources\SubjectExams\Pages;

use App\Filament\Resources\SubjectExams\SubjectExamResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSubjectExam extends EditRecord
{
    protected static string $resource = SubjectExamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
