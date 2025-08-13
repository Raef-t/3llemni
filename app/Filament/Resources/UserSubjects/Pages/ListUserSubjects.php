<?php

namespace App\Filament\Resources\UserSubjects\Pages;

use App\Filament\Resources\UserSubjects\UserSubjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserSubjects extends ListRecords
{
    protected static string $resource = UserSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
