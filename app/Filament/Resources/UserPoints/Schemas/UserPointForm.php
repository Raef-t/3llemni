<?php

namespace App\Filament\Resources\UserPoints\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class UserPointForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('rule_id')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('earned_at')
                    ->required(),
                Textarea::make('extra_info')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
