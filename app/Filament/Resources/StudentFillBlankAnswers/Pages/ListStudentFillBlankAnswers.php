<?php

namespace App\Filament\Resources\StudentFillBlankAnswers\Pages;

use App\Filament\Resources\StudentFillBlankAnswers\StudentFillBlankAnswerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentFillBlankAnswers extends ListRecords
{
    protected static string $resource = StudentFillBlankAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
