<?php

namespace App\Filament\Resources\EssayQuestions\Pages;

use App\Filament\Resources\EssayQuestions\EssayQuestionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEssayQuestion extends ViewRecord
{
    protected static string $resource = EssayQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
