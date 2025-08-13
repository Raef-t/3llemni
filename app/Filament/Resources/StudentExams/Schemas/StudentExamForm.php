<?php

namespace App\Filament\Resources\StudentExams\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StudentExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('unit_test_id')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('started_at')
                    ->required(),
                DateTimePicker::make('completed_at'),
                TextInput::make('duration_seconds')
                    ->required()
                    ->numeric(),
                TextInput::make('score')
                    ->required()
                    ->numeric(),
                Toggle::make('passed')
                    ->required(),
                Select::make('status')
                    ->options(['in_progress' => 'In progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'])
                    ->required(),
            ]);
    }
}
