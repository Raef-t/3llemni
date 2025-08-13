<?php

namespace App\Filament\Resources\UserRewards\Pages;

use App\Filament\Resources\UserRewards\UserRewardResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUserReward extends ViewRecord
{
    protected static string $resource = UserRewardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
