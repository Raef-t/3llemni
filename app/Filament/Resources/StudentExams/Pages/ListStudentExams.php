<?php

namespace App\Filament\Resources\StudentExams\Pages;

use App\Filament\Resources\StudentExams\StudentExamResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentExams extends ListRecords
{
    protected static string $resource = StudentExamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
