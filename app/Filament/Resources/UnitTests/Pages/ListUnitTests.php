<?php

namespace App\Filament\Resources\UnitTests\Pages;

use App\Filament\Resources\UnitTests\UnitTestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUnitTests extends ListRecords
{
    protected static string $resource = UnitTestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
