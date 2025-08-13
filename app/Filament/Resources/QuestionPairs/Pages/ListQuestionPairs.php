<?php

namespace App\Filament\Resources\QuestionPairs\Pages;

use App\Filament\Resources\QuestionPairs\QuestionPairResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListQuestionPairs extends ListRecords
{
    protected static string $resource = QuestionPairResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
