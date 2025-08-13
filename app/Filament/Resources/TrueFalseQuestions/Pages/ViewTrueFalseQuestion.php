<?php

namespace App\Filament\Resources\TrueFalseQuestions\Pages;

use App\Filament\Resources\TrueFalseQuestions\TrueFalseQuestionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTrueFalseQuestion extends ViewRecord
{
    protected static string $resource = TrueFalseQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
