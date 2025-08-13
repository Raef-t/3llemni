<?php

namespace App\Filament\Resources\TrueFalseQuestions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Models\Question;

class TrueFalseQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('question_id')
                    ->label('السؤال')
                    ->options(
                        Question::where('type', 'true_false')->pluck('id', 'id')
                    )
                    ->required(),

                Select::make('question_id')
                    ->label('نص السؤال')
                    ->relationship('question', 'question_text')
                    ->required()
                    ->disabled(),

                Toggle::make('is_true')
                    ->label('هل العبارة صحيحة؟')
                    ->required(),
            ]);
    }
}
