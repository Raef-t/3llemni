<?php

namespace App\Filament\Resources\PointsRules\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PointsRuleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code'),
                TextEntry::make('description'),
                TextEntry::make('points')
                    ->numeric(),
                TextEntry::make('max_per_day')
                    ->numeric(),
                TextEntry::make('type'),
                IconEntry::make('active')
                    ->boolean(),
                TextEntry::make('points_type_id')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
