<?php

namespace App\Filament\Resources\StudentTrueFalseAnswers;

use App\Filament\Resources\StudentTrueFalseAnswers\Pages\CreateStudentTrueFalseAnswer;
use App\Filament\Resources\StudentTrueFalseAnswers\Pages\EditStudentTrueFalseAnswer;
use App\Filament\Resources\StudentTrueFalseAnswers\Pages\ListStudentTrueFalseAnswers;
use App\Filament\Resources\StudentTrueFalseAnswers\Pages\ViewStudentTrueFalseAnswer;
use App\Filament\Resources\StudentTrueFalseAnswers\Schemas\StudentTrueFalseAnswerForm;
use App\Filament\Resources\StudentTrueFalseAnswers\Schemas\StudentTrueFalseAnswerInfolist;
use App\Filament\Resources\StudentTrueFalseAnswers\Tables\StudentTrueFalseAnswersTable;
use App\Models\StudentTrueFalseAnswer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
class StudentTrueFalseAnswerResource extends Resource
{
    protected static ?string $model = StudentTrueFalseAnswer::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';


     public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->can('super edit');
    }
    public static function getNavigationGroup(): ?string
    {
        return 'الإجابات';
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
        return StudentTrueFalseAnswerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StudentTrueFalseAnswerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentTrueFalseAnswersTable::configure($table);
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
            'index' => ListStudentTrueFalseAnswers::route('/'),
            'create' => CreateStudentTrueFalseAnswer::route('/create'),
            'view' => ViewStudentTrueFalseAnswer::route('/{record}'),
            'edit' => EditStudentTrueFalseAnswer::route('/{record}/edit'),
        ];
    }
}
