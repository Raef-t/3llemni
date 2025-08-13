<?php

namespace App\Filament\Resources\TrueFalseQuestions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TrueFalseQuestionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('question_id')
                    ->label('question'),
                TextEntry::make('question.question_text')
                    ->numeric(),
                IconEntry::make('is_true')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
