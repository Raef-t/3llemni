<?php

namespace App\Filament\Resources\EssayQuestions\Pages;

use App\Filament\Resources\EssayQuestions\EssayQuestionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditEssayQuestion extends EditRecord
{
    protected static string $resource = EssayQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
