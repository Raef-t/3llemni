<?php

namespace App\Filament\Resources\Subjects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('path_id')
                    ->label('studyPath')
                    ->relationship('studyPath', 'name') 
                    ->required(),
                    // ->searchable(),
                TextInput::make('version')
                    ->required()
                    ->numeric(),
            ]);
    }
}
