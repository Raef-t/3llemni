<?php

namespace App\Filament\Resources\StudentTrueFalseAnswers\Pages;

use App\Filament\Resources\StudentTrueFalseAnswers\StudentTrueFalseAnswerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentTrueFalseAnswers extends ListRecords
{
    protected static string $resource = StudentTrueFalseAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
