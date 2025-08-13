<?php

namespace App\Filament\Resources\PointsRules\Pages;

use App\Filament\Resources\PointsRules\PointsRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPointsRules extends ListRecords
{
    protected static string $resource = PointsRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
