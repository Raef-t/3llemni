<?php

namespace App\Filament\Resources\QuestionOptions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class QuestionOptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('question_id')
                    ->required()
                    ->numeric(),
                Textarea::make('option_text')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('media_type')
                    ->options(['none' => 'None', 'image' => 'Image', 'audio' => 'Audio'])
                    ->default('none')
                    ->required(),
                TextInput::make('media_url')
                    ->default(null),
                Toggle::make('is_correct')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric(),
            ]);
    }
}
