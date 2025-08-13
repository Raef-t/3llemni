<?php

namespace App\Filament\Resources\StudentMcqAnswers;

use App\Filament\Resources\StudentMcqAnswers\Pages\CreateStudentMcqAnswer;
use App\Filament\Resources\StudentMcqAnswers\Pages\EditStudentMcqAnswer;
use App\Filament\Resources\StudentMcqAnswers\Pages\ListStudentMcqAnswers;
use App\Filament\Resources\StudentMcqAnswers\Pages\ViewStudentMcqAnswer;
use App\Filament\Resources\StudentMcqAnswers\Schemas\StudentMcqAnswerForm;
use App\Filament\Resources\StudentMcqAnswers\Schemas\StudentMcqAnswerInfolist;
use App\Filament\Resources\StudentMcqAnswers\Tables\StudentMcqAnswersTable;
use App\Models\StudentMcqAnswer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
class StudentMcqAnswerResource extends Resource
{
    protected static ?string $model = StudentMcqAnswer::class;


     public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->can('super edit');
    }
    // استخدام اسم الأيقونة كنص
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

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
        return StudentMcqAnswerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StudentMcqAnswerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentMcqAnswersTable::configure($table);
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
            'index' => ListStudentMcqAnswers::route('/'),
            'create' => CreateStudentMcqAnswer::route('/create'),
            'view' => ViewStudentMcqAnswer::route('/{record}'),
            'edit' => EditStudentMcqAnswer::route('/{record}/edit'),
        ];
    }
}
