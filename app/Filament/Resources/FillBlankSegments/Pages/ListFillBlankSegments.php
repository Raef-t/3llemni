<?php

namespace App\Filament\Resources\FillBlankSegments\Pages;

use App\Filament\Resources\FillBlankSegments\FillBlankSegmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFillBlankSegments extends ListRecords
{
    protected static string $resource = FillBlankSegmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
