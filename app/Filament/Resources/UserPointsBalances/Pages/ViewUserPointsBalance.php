<?php

namespace App\Filament\Resources\UserPointsBalances\Pages;

use App\Filament\Resources\UserPointsBalances\UserPointsBalanceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUserPointsBalance extends ViewRecord
{
    protected static string $resource = UserPointsBalanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
