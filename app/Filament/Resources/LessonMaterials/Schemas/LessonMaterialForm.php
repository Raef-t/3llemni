<?php

namespace App\Filament\Resources\LessonMaterials\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use App\Models\Subject;
use App\Models\Unit;
use App\Models\UnitLesson;
use Illuminate\Support\Facades\Storage;

class LessonMaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('subject_id')
                    ->label('Subject and Study Path')
                    ->options(Subject::with('studyPath')->get()->mapWithKeys(fn($subject) => [
                        $subject->id => $subject->name . ' - ' . ($subject->studyPath->name ?? '')
                    ]))
                    ->searchable()
                    ->reactive()
                    ->required(),

                Select::make('unit_id')
                    ->label('Unit')
                    ->options(fn($get) => $get('subject_id') 
                        ? Unit::where('subject_id', $get('subject_id'))->pluck('title', 'id')
                        : [])
                    ->reactive()
                    ->required(),

                Select::make('lesson_id')
                    ->label('Lesson')
                    ->options(fn($get) => $get('unit_id') 
                        ? UnitLesson::where('unit_id', $get('unit_id'))->pluck('title', 'id')
                        : [])
                    ->required(),

                TextInput::make('title')
                    ->label('File Title')
                    ->required(),

                Select::make('type')
                    ->label('File Type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                        'pdf' => 'PDF',
                        'audio' => 'Audio',
                        'ppt' => 'Presentation',
                        'text' => 'Text',
                    ])
                    ->required(),

                FileUpload::make('file_url')
                    ->label('Upload File')
                    ->directory('lesson-materials')
                    ->disk('public')
                    ->visibility('public')
                    ->acceptedFileTypes([
                        'image/*',
                        'video/*',
                        'audio/*',
                        'application/pdf',
                        'application/vnd.ms-powerpoint',
                        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                        'text/plain',
                    ])
                    ->required()
                    ->reactive(),
            ]);
    }
}
