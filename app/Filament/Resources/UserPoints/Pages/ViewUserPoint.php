<?php

namespace App\Filament\Resources\UserPoints\Pages;

use App\Filament\Resources\UserPoints\UserPointResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUserPoint extends ViewRecord
{
    protected static string $resource = UserPointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
