<?php

namespace App\Filament\Resources\UserRewards\Pages;

use App\Filament\Resources\UserRewards\UserRewardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserRewards extends ListRecords
{
    protected static string $resource = UserRewardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
