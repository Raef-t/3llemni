<?php

namespace App\Filament\Resources\UserSubjects\Pages;

use App\Filament\Resources\UserSubjects\UserSubjectResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUserSubject extends ViewRecord
{
    protected static string $resource = UserSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
