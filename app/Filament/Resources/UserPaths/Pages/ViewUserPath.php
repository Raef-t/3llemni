<?php

namespace App\Filament\Resources\UserPaths\Pages;

use App\Filament\Resources\UserPaths\UserPathResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUserPath extends ViewRecord
{
    protected static string $resource = UserPathResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
