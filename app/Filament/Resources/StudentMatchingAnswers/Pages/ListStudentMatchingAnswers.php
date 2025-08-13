<?php

namespace App\Filament\Resources\StudentMatchingAnswers\Pages;

use App\Filament\Resources\StudentMatchingAnswers\StudentMatchingAnswerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentMatchingAnswers extends ListRecords
{
    protected static string $resource = StudentMatchingAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
