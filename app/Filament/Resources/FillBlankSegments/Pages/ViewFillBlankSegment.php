<?php

namespace App\Filament\Resources\FillBlankSegments\Pages;

use App\Filament\Resources\FillBlankSegments\FillBlankSegmentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFillBlankSegment extends ViewRecord
{
    protected static string $resource = FillBlankSegmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
