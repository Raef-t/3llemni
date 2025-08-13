<?php

namespace App\Filament\Resources\StudentMcqAnswers\Pages;

use App\Filament\Resources\StudentMcqAnswers\StudentMcqAnswerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentMcqAnswer extends EditRecord
{
    protected static string $resource = StudentMcqAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
