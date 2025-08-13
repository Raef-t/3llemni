<?php

namespace App\Filament\Resources\TrueFalseQuestions\Pages;

use App\Filament\Resources\TrueFalseQuestions\TrueFalseQuestionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTrueFalseQuestion extends EditRecord
{
    protected static string $resource = TrueFalseQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
