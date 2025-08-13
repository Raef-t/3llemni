<?php

namespace App\Filament\Resources\Questions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class QuestionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('unit_lessons_id')
                    ->numeric(),
                TextEntry::make('question_text'),
                TextEntry::make('type'),
                TextEntry::make('media_type'),
                TextEntry::make('multiple_answers_allowed')
                    ->label('multiple_answers_allowed'),

                TextEntry::make('media_url'),
                TextEntry::make('source_type'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
