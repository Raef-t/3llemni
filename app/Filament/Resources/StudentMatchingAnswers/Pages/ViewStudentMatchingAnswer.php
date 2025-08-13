<?php

namespace App\Filament\Resources\StudentMatchingAnswers\Pages;

use App\Filament\Resources\StudentMatchingAnswers\StudentMatchingAnswerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentMatchingAnswer extends ViewRecord
{
    protected static string $resource = StudentMatchingAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
