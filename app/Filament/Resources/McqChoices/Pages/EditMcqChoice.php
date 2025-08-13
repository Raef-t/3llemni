<?php

namespace App\Filament\Resources\McqChoices\Pages;

use App\Filament\Resources\McqChoices\McqChoiceResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMcqChoice extends EditRecord
{
    protected static string $resource = McqChoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
