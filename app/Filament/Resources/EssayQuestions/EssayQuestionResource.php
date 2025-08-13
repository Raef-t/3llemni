<?php

namespace App\Filament\Resources\EssayQuestions;

use App\Filament\Resources\EssayQuestions\Pages\CreateEssayQuestion;
use App\Filament\Resources\EssayQuestions\Pages\EditEssayQuestion;
use App\Filament\Resources\EssayQuestions\Pages\ListEssayQuestions;
use App\Filament\Resources\EssayQuestions\Pages\ViewEssayQuestion;
use App\Filament\Resources\EssayQuestions\Schemas\EssayQuestionForm;
use App\Filament\Resources\EssayQuestions\Schemas\EssayQuestionInfolist;
use App\Filament\Resources\EssayQuestions\Tables\EssayQuestionsTable;
use App\Models\EssayQuestion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EssayQuestionResource extends Resource
{
    protected static ?string $model = EssayQuestion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return EssayQuestionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EssayQuestionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EssayQuestionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    ////////////////////////////////
public static function getNavigationGroup(): ?string
    {
        return 'الأسئلة';
    }

public static function getNavigationIcon(): string
    {
        return 'heroicon-o-question-mark-circle';
    }

       public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

       public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }
//////////////////////////////
    public static function getPages(): array
    {
        return [
            'index' => ListEssayQuestions::route('/'),
            'create' => CreateEssayQuestion::route('/create'),
            'view' => ViewEssayQuestion::route('/{record}'),
            'edit' => EditEssayQuestion::route('/{record}/edit'),
        ];
    }
}
