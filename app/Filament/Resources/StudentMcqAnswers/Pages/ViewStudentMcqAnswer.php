<?php

namespace App\Filament\Resources\StudentMcqAnswers\Pages;

use App\Filament\Resources\StudentMcqAnswers\StudentMcqAnswerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentMcqAnswer extends ViewRecord
{
    protected static string $resource = StudentMcqAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
