<?php

namespace App\Filament\Resources\StudentMatchingAnswers\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StudentMatchingAnswerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('student_exam_id')
                    ->numeric(),
                TextEntry::make('question_id')
                    ->numeric(),
                TextEntry::make('left_text'),
                TextEntry::make('matched_right_text'),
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
