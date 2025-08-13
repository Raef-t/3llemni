<?php

namespace App\Filament\Resources\UserPaths\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserPathForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('path_id')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('activated_at')
                    ->required(),
            ]);
    }
}
