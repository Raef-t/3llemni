<?php

namespace App\Filament\Resources\UserPointsBalances\Pages;

use App\Filament\Resources\UserPointsBalances\UserPointsBalanceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserPointsBalances extends ListRecords
{
    protected static string $resource = UserPointsBalanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
