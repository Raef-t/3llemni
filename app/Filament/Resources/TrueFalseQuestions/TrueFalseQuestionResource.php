<?php

namespace App\Filament\Resources\TrueFalseQuestions;

use App\Filament\Resources\TrueFalseQuestions\Pages\CreateTrueFalseQuestion;
use App\Filament\Resources\TrueFalseQuestions\Pages\EditTrueFalseQuestion;
use App\Filament\Resources\TrueFalseQuestions\Pages\ListTrueFalseQuestions;
use App\Filament\Resources\TrueFalseQuestions\Pages\ViewTrueFalseQuestion;
use App\Filament\Resources\TrueFalseQuestions\Schemas\TrueFalseQuestionForm;
use App\Filament\Resources\TrueFalseQuestions\Schemas\TrueFalseQuestionInfolist;
use App\Filament\Resources\TrueFalseQuestions\Tables\TrueFalseQuestionsTable;
use App\Models\TrueFalseQuestion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TrueFalseQuestionResource extends Resource
{
    protected static ?string $model = TrueFalseQuestion::class;

    // استخدام أيقونة صحيحة من Heroicons
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    public static function getNavigationGroup(): ?string
    {
        return 'الأسئلة';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Schema $schema): Schema
    {
        return TrueFalseQuestionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TrueFalseQuestionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrueFalseQuestionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTrueFalseQuestions::route('/'),
            'create' => CreateTrueFalseQuestion::route('/create'),
            'view' => ViewTrueFalseQuestion::route('/{record}'),
            'edit' => EditTrueFalseQuestion::route('/{record}/edit'),
        ];
    }
}
