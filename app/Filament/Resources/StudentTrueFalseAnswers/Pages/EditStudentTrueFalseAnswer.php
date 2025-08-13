<?php

namespace App\Filament\Resources\StudentTrueFalseAnswers\Pages;

use App\Filament\Resources\StudentTrueFalseAnswers\StudentTrueFalseAnswerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentTrueFalseAnswer extends EditRecord
{
    protected static string $resource = StudentTrueFalseAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
