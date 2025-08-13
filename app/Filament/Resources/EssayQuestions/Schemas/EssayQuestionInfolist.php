<?php

namespace App\Filament\Resources\EssayQuestions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EssayQuestionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Question ID
                TextEntry::make('question_id')
                    ->label('Question ID')
                    ->numeric(),

                // Question Text (through relation)
                TextEntry::make('question.question_text')
                    ->label('Question Text')
                    ->wrap()
                    ->columnSpanFull(),

                // Answer Text
                TextEntry::make('sample_answer')
                    ->label('Answer Text')
                    ->wrap()
                    ->columnSpanFull(),

                // Max Score
                TextEntry::make('max_score')
                    ->label('Max Score')
                    ->numeric(),

                // Created At
                TextEntry::make('created_at')
                    ->label('Created At')
                    ->dateTime(),

                // Updated At
                TextEntry::make('updated_at')
                    ->label('Updated At')
                    ->dateTime(),
            ]);
    }
}
