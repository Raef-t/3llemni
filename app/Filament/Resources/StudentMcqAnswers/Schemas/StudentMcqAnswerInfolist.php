<?php

namespace App\Filament\Resources\StudentMcqAnswers\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StudentMcqAnswerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('student_exam_id')
                    ->numeric(),
                TextEntry::make('question_id')
                    ->numeric(),
                TextEntry::make('selected_answer_id')
                    ->numeric(),
                IconEntry::make('is_correct')
                    ->boolean(),
                TextEntry::make('answered_at')
                    ->dateTime(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
