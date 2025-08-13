<?php

namespace App\Filament\Resources\McqChoices\Pages;

use App\Filament\Resources\McqChoices\McqChoiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMcqChoices extends ListRecords
{
    protected static string $resource = McqChoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
