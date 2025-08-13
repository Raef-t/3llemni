<?php

namespace App\Filament\Resources\PointsTransactions\Pages;

use App\Filament\Resources\PointsTransactions\PointsTransactionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPointsTransactions extends ListRecords
{
    protected static string $resource = PointsTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
