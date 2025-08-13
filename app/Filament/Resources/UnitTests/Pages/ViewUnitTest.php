<?php

namespace App\Filament\Resources\UnitTests\Pages;

use App\Filament\Resources\UnitTests\UnitTestResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUnitTest extends ViewRecord
{
    protected static string $resource = UnitTestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
