<?php

namespace App\Filament\Resources\McqChoices\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class McqChoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
                ->components([
                Select::make('question_id')
                    ->label('السؤال')
                    ->options(
                        \App\Models\Question::where('type', 'mcq')->pluck('id', 'id')
                    )
                    ->required(),

                Select::make('question_id')
                    ->label('نص السؤال')
                    ->relationship('question', 'question_text')
                    ->required()
                    ->disabled(),

                TextInput::make('answer_text')
                    ->label('نص الخيار')
                    ->required(),

                Toggle::make('is_correct')
                    ->label('إجابة صحيحة؟')
                    ->required(),
            ]);
    }
}
