<?php

namespace App\Filament\Resources\StudentMcqAnswers\Pages;

use App\Filament\Resources\StudentMcqAnswers\StudentMcqAnswerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentMcqAnswers extends ListRecords
{
    protected static string $resource = StudentMcqAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
