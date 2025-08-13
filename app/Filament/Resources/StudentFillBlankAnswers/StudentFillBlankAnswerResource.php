<?php

namespace App\Filament\Resources\StudentFillBlankAnswers;

use App\Filament\Resources\StudentFillBlankAnswers\Pages\CreateStudentFillBlankAnswer;
use App\Filament\Resources\StudentFillBlankAnswers\Pages\EditStudentFillBlankAnswer;
use App\Filament\Resources\StudentFillBlankAnswers\Pages\ListStudentFillBlankAnswers;
use App\Filament\Resources\StudentFillBlankAnswers\Pages\ViewStudentFillBlankAnswer;
use App\Filament\Resources\StudentFillBlankAnswers\Schemas\StudentFillBlankAnswerForm;
use App\Filament\Resources\StudentFillBlankAnswers\Schemas\StudentFillBlankAnswerInfolist;
use App\Filament\Resources\StudentFillBlankAnswers\Tables\StudentFillBlankAnswersTable;
use App\Models\StudentFillBlankAnswer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
class StudentFillBlankAnswerResource extends Resource
{
    protected static ?string $model = StudentFillBlankAnswer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

 public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->can('super edit');
    }

    public static function getNavigationGroup(): ?string
    {
        return 'الإجابات';
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-document-text';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'secondary';
    }

    public static function form(Schema $schema): Schema
    {
        return StudentFillBlankAnswerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StudentFillBlankAnswerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentFillBlankAnswersTable::configure($table);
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
            'index' => ListStudentFillBlankAnswers::route('/'),
            'create' => CreateStudentFillBlankAnswer::route('/create'),
            'view' => ViewStudentFillBlankAnswer::route('/{record}'),
            'edit' => EditStudentFillBlankAnswer::route('/{record}/edit'),
        ];
    }
}
