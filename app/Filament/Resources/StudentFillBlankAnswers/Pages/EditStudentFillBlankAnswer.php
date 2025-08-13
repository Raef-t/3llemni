<?php

namespace App\Filament\Resources\StudentFillBlankAnswers\Pages;

use App\Filament\Resources\StudentFillBlankAnswers\StudentFillBlankAnswerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentFillBlankAnswer extends EditRecord
{
    protected static string $resource = StudentFillBlankAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
