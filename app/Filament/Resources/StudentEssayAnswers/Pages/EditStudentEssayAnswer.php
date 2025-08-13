<?php

namespace App\Filament\Resources\StudentEssayAnswers\Pages;

use App\Filament\Resources\StudentEssayAnswers\StudentEssayAnswerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentEssayAnswer extends EditRecord
{
    protected static string $resource = StudentEssayAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
