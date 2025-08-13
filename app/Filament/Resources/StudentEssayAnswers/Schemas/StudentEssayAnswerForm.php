<?php

namespace App\Filament\Resources\StudentEssayAnswers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StudentEssayAnswerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_exam_id')
                    ->required()
                    ->numeric(),
                TextInput::make('question_id')
                    ->required()
                    ->numeric(),
                Textarea::make('answer_text')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('score')
                    ->required()
                    ->numeric(),
                Toggle::make('reviewed')
                    ->required(),
                DateTimePicker::make('reviewed_at'),
            ]);
    }
}
