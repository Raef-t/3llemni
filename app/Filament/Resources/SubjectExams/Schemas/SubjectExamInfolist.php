<?php

namespace App\Filament\Resources\SubjectExams\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SubjectExamInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('study_path_id')
                    ->numeric(),
                TextEntry::make('subject_id')
                    ->numeric(),
                TextEntry::make('name'),
                TextEntry::make('duration')
                    ->numeric(),
                TextEntry::make('question_count')
                    ->numeric(),

                TextEntry::make('questions_count')
                    ->label('Number of Related Questions')
                    ->state(fn($record) => $record->examQuestions()->count()),

                TextEntry::make('total_marks')
                    ->label('Total Marks of Questions  ')
                    ->state(fn($record) => $record->examQuestions()->sum('mark')),
                TextEntry::make('total_score')
                    ->numeric(),
                TextEntry::make('pass_score')
                    ->numeric(),
                IconEntry::make('randomize_questions')
                    ->boolean(),
                TextEntry::make('start_at')
                    ->dateTime(),
                TextEntry::make('end_at')
                    ->dateTime(),
                TextEntry::make('max_attempts')
                    ->numeric(),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
