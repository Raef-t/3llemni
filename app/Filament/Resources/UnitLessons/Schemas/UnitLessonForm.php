<?php

namespace App\Filament\Resources\UnitLessons\Schemas;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class UnitLessonForm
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
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('order')
                    ->required()
                    ->numeric(),
            ]);
    }
}
