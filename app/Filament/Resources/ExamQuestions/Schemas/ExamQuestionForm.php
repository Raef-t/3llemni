<?php

namespace App\Filament\Resources\ExamQuestions\Schemas;

use App\Models\Question;
use App\Models\SubjectExam;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExamQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('subject_exam_id')
                    ->label('الامتحان')
                    ->relationship('SubjectExam', 'name') 
                    ->getOptionLabelFromRecordUsing(function ($record) {
                        return "{$record->id} - {$record->description}";
                    })

                    ->required(),


                Select::make('question_id')
                    ->label('السؤال')   
                    ->options(function () {
                        return Question::pluck('question_text', 'id')
                            ->mapWithKeys(fn($question_text, $id) => [$id => "{$id} - {$question_text}"]);
                    })


                    
                    ->searchable()
                    ->required(),
                    
                TextInput::make('mark')
                    ->required()
                    ->numeric(),
                TextInput::make('order')
                    ->required()
                    ->numeric()
                    ->default(1),
            ]);
    }
}
