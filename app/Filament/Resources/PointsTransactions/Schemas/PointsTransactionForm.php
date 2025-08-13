<?php

namespace App\Filament\Resources\PointsTransactions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PointsTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('points_rule_id')
                    ->required()
                    ->numeric(),
                TextInput::make('points')
                    ->required()
                    ->numeric(),
                TextInput::make('points_type_id')
                    ->required()
                    ->numeric(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
