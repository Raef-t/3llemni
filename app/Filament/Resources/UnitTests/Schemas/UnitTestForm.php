<?php

namespace App\Filament\Resources\UnitTests\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
class UnitTestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('unit_id')
                    ->required()
                    ->numeric()
                     ->disabled(),
                     Select::make('unit_id')
                    ->label('UnitTitle')
                    ->relationship('Unit', 'title')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('passing_score')
                    ->required()
                    ->numeric(),
                TextInput::make('duration_minutes')
                    ->required()
                    ->numeric(),
                TextInput::make('question_count')
                    ->required()
                    ->numeric(),
                Toggle::make('randomize_questions')
                    ->required(),
                Toggle::make('randomize_answers')
                    ->required(),
                Toggle::make('show_score_immediately')
                    ->required(),
                Toggle::make('allow_review')
                    ->required(),
                TextInput::make('max_attempts')
                    ->numeric()
                    ->default(null),
                DateTimePicker::make('available_from'),
                DateTimePicker::make('available_to'),
                Toggle::make('published')
                    ->required(),
            ]);
    }
}
