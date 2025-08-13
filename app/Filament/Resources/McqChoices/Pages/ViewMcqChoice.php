<?php

namespace App\Filament\Resources\McqChoices\Pages;

use App\Filament\Resources\McqChoices\McqChoiceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMcqChoice extends ViewRecord
{
    protected static string $resource = McqChoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
