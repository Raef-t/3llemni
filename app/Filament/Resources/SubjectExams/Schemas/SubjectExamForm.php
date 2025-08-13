<?php

namespace App\Filament\Resources\SubjectExams\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Models\StudyPath;
use App\Models\Subject;
use Filament\Forms\Components\Placeholder;

class SubjectExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('study_path_id')
                    ->label('Study Path')
                    ->required()
                    ->options(StudyPath::all()->pluck('name', 'id')->toArray())
                    ->searchable(),

                Select::make('subject_id')
                    ->label('Subject')
                    ->required()
                    ->options(function (callable $get) {
                        $studyPathId = $get('study_path_id');
                        if (!$studyPathId) {
                            return [];
                        }
                        return Subject::where('path_id', $studyPathId)->pluck('name', 'id')->toArray();
                    })
                    ->searchable(),

                TextInput::make('name')
                    ->required(),

                Textarea::make('description')
                    ->nullable()
                    ->columnSpanFull(),

                TextInput::make('duration')
                    ->numeric()
                    ->nullable(),

                TextInput::make('question_count')
                    ->numeric()
                    ->nullable(),

            TextInput::make('total_score')
                // ->label('العلامة الكلية')
                ->numeric()
                ->minValue(0)
                ->nullable(),
                    
                TextInput::make('pass_score')
                    ->numeric()
                    ->nullable(),

                Toggle::make('randomize_questions')
                    ->required(),

                DateTimePicker::make('start_at'),

                DateTimePicker::make('end_at'),

                TextInput::make('max_attempts')
                    ->numeric()
                    ->nullable(),

                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
