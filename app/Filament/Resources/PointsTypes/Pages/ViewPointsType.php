<?php

namespace App\Filament\Resources\PointsTypes\Pages;

use App\Filament\Resources\PointsTypes\PointsTypeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPointsType extends ViewRecord
{
    protected static string $resource = PointsTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
