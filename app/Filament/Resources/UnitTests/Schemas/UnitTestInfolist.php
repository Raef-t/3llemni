<?php

namespace App\Filament\Resources\UnitTests\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UnitTestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('unit_id')
                    ->numeric(),
                      TextEntry::make('unit.title')
                      ->label(' unitTitle'),
                TextEntry::make('title'),
                TextEntry::make('passing_score')
                    ->numeric(),
                TextEntry::make('duration_minutes')
                    ->numeric(),
                TextEntry::make('question_count')
                    ->numeric(),
                IconEntry::make('randomize_questions')
                    ->boolean(),
                IconEntry::make('randomize_answers')
                    ->boolean(),
                IconEntry::make('show_score_immediately')
                    ->boolean(),
                IconEntry::make('allow_review')
                    ->boolean(),
                TextEntry::make('max_attempts')
                    ->numeric(),
                TextEntry::make('available_from')
                    ->dateTime(),
                TextEntry::make('available_to')
                    ->dateTime(),
                IconEntry::make('published')
                    ->boolean(),
                TextEntry::make('deleted_at')
                    ->dateTime(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
