<?php

namespace App\Filament\Resources\PointsTypes\Pages;

use App\Filament\Resources\PointsTypes\PointsTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPointsType extends EditRecord
{
    protected static string $resource = PointsTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
