<?php

namespace App\Filament\Resources\FillBlankSegments\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FillBlankSegmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('question_id')
                    ->numeric(),
                TextEntry::make('part_index')
                    ->numeric(),
                TextEntry::make('text'),
                IconEntry::make('is_blank')
                    ->boolean(),
                TextEntry::make('correct_answer'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
