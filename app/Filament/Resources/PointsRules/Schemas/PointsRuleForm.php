<?php

namespace App\Filament\Resources\PointsRules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PointsRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required(),
                TextInput::make('description')
                    ->required(),
                TextInput::make('points')
                    ->required()
                    ->numeric(),
                TextInput::make('max_per_day')
                    ->numeric()
                    ->default(null),
                Select::make('type')
                    ->options(['earn' => 'Earn', 'spend' => 'Spend'])
                    ->required(),
                Toggle::make('active')
                    ->required(),
                TextInput::make('points_type_id')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
