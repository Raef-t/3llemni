<?php

namespace App\Filament\Resources\EssayQuestions\Pages;

use App\Filament\Resources\EssayQuestions\EssayQuestionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEssayQuestion extends CreateRecord
{
    protected static string $resource = EssayQuestionResource::class;
}
