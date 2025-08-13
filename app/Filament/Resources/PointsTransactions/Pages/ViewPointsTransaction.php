<?php

namespace App\Filament\Resources\PointsTransactions\Pages;

use App\Filament\Resources\PointsTransactions\PointsTransactionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPointsTransaction extends ViewRecord
{
    protected static string $resource = PointsTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
