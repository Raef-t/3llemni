<?php

namespace App\Filament\Resources\TrueFalseQuestions\Pages;

use App\Filament\Resources\TrueFalseQuestions\TrueFalseQuestionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrueFalseQuestions extends ListRecords
{
    protected static string $resource = TrueFalseQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
