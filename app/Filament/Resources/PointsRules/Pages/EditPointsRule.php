<?php

namespace App\Filament\Resources\PointsRules\Pages;

use App\Filament\Resources\PointsRules\PointsRuleResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPointsRule extends EditRecord
{
    protected static string $resource = PointsRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
