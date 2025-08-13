<?php

namespace App\Filament\Resources\StudentMatchingAnswers;

use App\Filament\Resources\StudentMatchingAnswers\Pages\CreateStudentMatchingAnswer;
use App\Filament\Resources\StudentMatchingAnswers\Pages\EditStudentMatchingAnswer;
use App\Filament\Resources\StudentMatchingAnswers\Pages\ListStudentMatchingAnswers;
use App\Filament\Resources\StudentMatchingAnswers\Pages\ViewStudentMatchingAnswer;
use App\Filament\Resources\StudentMatchingAnswers\Schemas\StudentMatchingAnswerForm;
use App\Filament\Resources\StudentMatchingAnswers\Schemas\StudentMatchingAnswerInfolist;
use App\Filament\Resources\StudentMatchingAnswers\Tables\StudentMatchingAnswersTable;
use App\Models\StudentMatchingAnswer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
class StudentMatchingAnswerResource extends Resource
{
    protected static ?string $model = StudentMatchingAnswer::class;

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
        return StudentMatchingAnswerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StudentMatchingAnswerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentMatchingAnswersTable::configure($table);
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
            'index' => ListStudentMatchingAnswers::route('/'),
            'create' => CreateStudentMatchingAnswer::route('/create'),
            'view' => ViewStudentMatchingAnswer::route('/{record}'),
            'edit' => EditStudentMatchingAnswer::route('/{record}/edit'),
        ];
    }
}
