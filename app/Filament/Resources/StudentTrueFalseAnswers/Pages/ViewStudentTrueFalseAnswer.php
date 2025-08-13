<?php

namespace App\Filament\Resources\StudentTrueFalseAnswers\Pages;

use App\Filament\Resources\StudentTrueFalseAnswers\StudentTrueFalseAnswerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentTrueFalseAnswer extends ViewRecord
{
    protected static string $resource = StudentTrueFalseAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
