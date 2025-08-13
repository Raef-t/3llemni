<?php

namespace App\Filament\Resources\PointsTypes\Pages;

use App\Filament\Resources\PointsTypes\PointsTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPointsTypes extends ListRecords
{
    protected static string $resource = PointsTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
