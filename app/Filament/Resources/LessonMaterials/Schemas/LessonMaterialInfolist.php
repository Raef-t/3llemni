<?php

namespace App\Filament\Resources\LessonMaterials\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LessonMaterialInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('lesson_id')
                    ->numeric(),
                    TextEntry::make('lesson.title')  
                    ->label('lessonName'),
                TextEntry::make('type'),
                TextEntry::make('title'),
                TextEntry::make('file_url'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
