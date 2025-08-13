<?php

namespace App\Filament\Resources\UserRewards\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserRewardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('reward_id')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('redeemed_at')
                    ->required(),
                Select::make('status')
                    ->options(['active' => 'Active', 'used' => 'Used', 'expired' => 'Expired'])
                    ->required(),
            ]);
    }
}
