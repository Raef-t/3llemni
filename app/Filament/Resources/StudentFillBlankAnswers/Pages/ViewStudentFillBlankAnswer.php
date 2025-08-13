<?php

namespace App\Filament\Resources\StudentFillBlankAnswers\Pages;

use App\Filament\Resources\StudentFillBlankAnswers\StudentFillBlankAnswerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentFillBlankAnswer extends ViewRecord
{
    protected static string $resource = StudentFillBlankAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
