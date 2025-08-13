<?php

namespace App\Filament\Resources\QuestionPairs\Pages;

use App\Filament\Resources\QuestionPairs\QuestionPairResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditQuestionPair extends EditRecord
{
    protected static string $resource = QuestionPairResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
