<?php

namespace App\Filament\Resources\StudentEssayAnswers\Pages;

use App\Filament\Resources\StudentEssayAnswers\StudentEssayAnswerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentEssayAnswer extends ViewRecord
{
    protected static string $resource = StudentEssayAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
