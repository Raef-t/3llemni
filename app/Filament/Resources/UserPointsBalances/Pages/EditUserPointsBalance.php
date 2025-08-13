<?php

namespace App\Filament\Resources\UserPointsBalances\Pages;

use App\Filament\Resources\UserPointsBalances\UserPointsBalanceResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditUserPointsBalance extends EditRecord
{
    protected static string $resource = UserPointsBalanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
