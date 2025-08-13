<?php

namespace App\Filament\Resources\UserPaths\Pages;

use App\Filament\Resources\UserPaths\UserPathResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserPaths extends ListRecords
{
    protected static string $resource = UserPathResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
