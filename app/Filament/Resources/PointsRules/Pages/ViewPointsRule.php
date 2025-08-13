<?php

namespace App\Filament\Resources\PointsRules\Pages;

use App\Filament\Resources\PointsRules\PointsRuleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPointsRule extends ViewRecord
{
    protected static string $resource = PointsRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
