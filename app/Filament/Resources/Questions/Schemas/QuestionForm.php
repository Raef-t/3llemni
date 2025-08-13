<?php

namespace App\Filament\Resources\Questions\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;

class QuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('unit_lessons_id')
                    ->numeric()
                    ->default(null)
                    ->disabled(),

                Select::make('unit_lessons_id')
                    ->label('UnitLesson')
                    ->relationship('lesson', 'title')
                    ->required(),

                Select::make('type')
                    ->options([
                        'mcq' => 'Mcq',
                        'true_false' => 'True false',
                        'match' => 'Match',
                        'fill_blank' => 'Fill blank',
                        'essay' => 'Essay',
                        'image_match' => 'Image match',
                        'drag_drop' => 'Drag drop',
                    ])
                    ->required(),

                Toggle::make('allows-multiple-answers')
                    ->label('Allow multiple correct answers')
                    ->helperText('Enable if the question allows more than one correct choice.'),


                Textarea::make('question_text')
                    ->required()
                    ->columnSpanFull(),

                Select::make('media_type')
                    ->options([
                        'none' => 'None',
                        'image' => 'Image',
                        'video' => 'Video',
                        'audio' => 'Audio',
                        'html' => 'Html',
                    ])
                    ->default('none')
                    ->required()
                    ->reactive(),

                FileUpload::make('media_url')
                    ->label('Upload Image')
                    ->image()
                    ->directory('questions/images')
                    ->disk('public')
                    ->visible(fn($get) => $get('media_type') === 'image'),

                TextInput::make('media_url')
                    ->default(null)
                    ->visible(fn($get) => $get('media_type') !== 'image'),

                Select::make('source_type')
                    ->options([
                        'information_bank' => 'Information bank',
                        'lesson' => 'Lesson',
                        'exam' => 'Exam',
                        'course' => 'Course',
                    ])
                    ->required(),
            ]);
    }
}
