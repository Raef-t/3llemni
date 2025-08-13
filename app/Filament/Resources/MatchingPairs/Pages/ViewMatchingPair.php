<?php

namespace App\Filament\Resources\MatchingPairs\Pages;

use App\Filament\Resources\MatchingPairs\MatchingPairResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMatchingPair extends ViewRecord
{
    protected static string $resource = MatchingPairResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
