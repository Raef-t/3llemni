<?php

namespace App\Filament\Resources\QuestionPairs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class QuestionPairForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('question_id')
                    ->required()
                    ->numeric(),
                Textarea::make('left_label')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('left_media_url')
                    ->default(null),
                Textarea::make('right_label')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('right_media_url')
                    ->default(null),
            ]);
    }
}
