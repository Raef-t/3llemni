<?php

namespace App\Filament\Resources\StudyPaths\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudyPathForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('type')
                    ->options(['general' => 'General', 'academic' => 'Academic'])
                    ->required(),
                TextInput::make('min_age')
                    ->required()
                    ->numeric(),
            ]);
    }
}
