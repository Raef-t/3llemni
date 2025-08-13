<?php

namespace App\Filament\Resources\PointsTransactions\Pages;

use App\Filament\Resources\PointsTransactions\PointsTransactionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPointsTransaction extends EditRecord
{
    protected static string $resource = PointsTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
