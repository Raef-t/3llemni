<?php

namespace App\Filament\Resources\SubjectExams\Pages;

use App\Filament\Resources\SubjectExams\SubjectExamResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\SubjectExams\Widgets\ExamStats;

class ListSubjectExams extends ListRecords
{
    protected static string $resource = SubjectExamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
    protected function getHeaderWidgets(): array
    {
        return [
            ExamStats::class,
        ];
    }
}
