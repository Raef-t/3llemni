<?php

namespace App\Filament\Resources\UserPointsBalances\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserPointsBalanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('points_type_id')
                    ->required()
                    ->numeric(),
                TextInput::make('points_balance')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
