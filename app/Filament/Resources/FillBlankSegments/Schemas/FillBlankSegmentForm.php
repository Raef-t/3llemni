<?php

namespace App\Filament\Resources\FillBlankSegments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;

use Filament\Schemas\Schema;


class FillBlankSegmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('question_id')
                    ->label('question')
                    ->options(\App\Models\Question::where('type', 'fill_blank')->pluck('id', 'id'))
                    ->required(),

                Select::make('question_id')
                    ->label('questionText')
                    ->relationship('question', 'question_text')
                    ->required()
                    ->disabled(),




                // باقي الحقول
                TextInput::make('part_index')
                    ->label('Part Index')
                    ->required()
                    ->numeric(),

                TextInput::make('text')
                    ->label('Segment Text'),

                Toggle::make('is_blank')
                    ->label('Is Blank?')
                    ->required(),

                TextInput::make('correct_answer')
                    ->label('Correct Answer'),
            ]);
    }
}
