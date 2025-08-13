<?php

namespace App\Filament\Resources\FillBlankSegments\Pages;

use App\Filament\Resources\FillBlankSegments\FillBlankSegmentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFillBlankSegment extends EditRecord
{
    protected static string $resource = FillBlankSegmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
