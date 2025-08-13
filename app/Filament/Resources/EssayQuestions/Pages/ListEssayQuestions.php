<?php

namespace App\Filament\Resources\EssayQuestions\Pages;

use App\Filament\Resources\EssayQuestions\EssayQuestionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEssayQuestions extends ListRecords
{
    protected static string $resource = EssayQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
