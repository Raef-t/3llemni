<?php

namespace App\Filament\Resources\Rewards\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RewardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('points_cost')
                    ->required()
                    ->numeric(),
                Select::make('reward_type')
                    ->options([
            'subscription' => 'Subscription',
            'discount' => 'Discount',
            'voucher' => 'Voucher',
            'other' => 'Other',
        ])
                    ->required(),
                Textarea::make('details')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
