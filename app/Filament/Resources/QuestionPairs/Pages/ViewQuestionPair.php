<?php

namespace App\Filament\Resources\QuestionPairs\Pages;

use App\Filament\Resources\QuestionPairs\QuestionPairResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewQuestionPair extends ViewRecord
{
    protected static string $resource = QuestionPairResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
