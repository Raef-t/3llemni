<?php

namespace App\Filament\Resources\MatchingPairs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
class MatchingPairForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
               ->components([
                Select::make('question_id')
                    ->label('السؤال')
                    ->options(\App\Models\Question::where('type', 'match')->pluck('id', 'id'))
                    ->required(),

                Select::make('question_id')
                    ->label('نص السؤال')
                    ->relationship('question', 'question_text')
                    ->required()
                    ->disabled(),

                TextInput::make('left_text')
                    ->label('النص الأيسر')
                    ->required(),

                TextInput::make('right_text')
                    ->label('النص الأيمن')
                    ->required(),
            ]);
    }
}
