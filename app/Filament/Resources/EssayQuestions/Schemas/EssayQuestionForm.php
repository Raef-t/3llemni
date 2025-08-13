<?php

namespace App\Filament\Resources\EssayQuestions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class EssayQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('question_id')
                    ->label('Question')
                    ->options(\App\Models\Question::where('type', 'essay')->pluck('id', 'id'))
                    ->required(),

                Select::make('question_id')
                    ->label('questionText')
                    ->relationship('question', 'question_text')
                    ->required()
                    ->disabled(),

                Textarea::make('sample_answer')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('max_score')
                    ->required()
                    ->numeric(),
            ]);
    }
}
