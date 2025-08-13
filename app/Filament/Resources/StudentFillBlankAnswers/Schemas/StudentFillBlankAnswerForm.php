<?php

namespace App\Filament\Resources\StudentFillBlankAnswers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StudentFillBlankAnswerForm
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
                TextInput::make('part_index')
                    ->required()
                    ->numeric(),
                TextInput::make('answer_text')
                    ->required(),
                Toggle::make('is_correct')
                    ->required(),
                DateTimePicker::make('answered_at')
                    ->required(),
            ]);
    }
}
