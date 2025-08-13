<?php

namespace App\Filament\Resources\QuestionOptions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class QuestionOptionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('question_id')
                    ->numeric(),
                TextEntry::make('media_type'),
                TextEntry::make('media_url'),
                IconEntry::make('is_correct')
                    ->boolean(),
                TextEntry::make('sort_order')
                    ->numeric(),
            ]);
    }
}
