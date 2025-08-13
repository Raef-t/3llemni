<?php

namespace App\Filament\Resources\StudyPaths\Pages;

use App\Filament\Resources\StudyPaths\StudyPathResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudyPaths extends ListRecords
{
    protected static string $resource = StudyPathResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
