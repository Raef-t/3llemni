<?php

namespace App\Filament\Resources\StudentMatchingAnswers\Pages;

use App\Filament\Resources\StudentMatchingAnswers\StudentMatchingAnswerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentMatchingAnswer extends EditRecord
{
    protected static string $resource = StudentMatchingAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
