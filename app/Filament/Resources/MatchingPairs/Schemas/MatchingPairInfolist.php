<?php

namespace App\Filament\Resources\MatchingPairs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MatchingPairInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('question_id')
                    ->numeric(),
                TextEntry::make('left_text'),
                TextEntry::make('right_text'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
