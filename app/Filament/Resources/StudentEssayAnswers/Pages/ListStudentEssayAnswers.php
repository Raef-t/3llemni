<?php

namespace App\Filament\Resources\StudentEssayAnswers\Pages;

use App\Filament\Resources\StudentEssayAnswers\StudentEssayAnswerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentEssayAnswers extends ListRecords
{
    protected static string $resource = StudentEssayAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
