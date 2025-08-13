<?php

namespace App\Filament\Resources\StudentEssayAnswers;

use App\Filament\Resources\StudentEssayAnswers\Pages\CreateStudentEssayAnswer;
use App\Filament\Resources\StudentEssayAnswers\Pages\EditStudentEssayAnswer;
use App\Filament\Resources\StudentEssayAnswers\Pages\ListStudentEssayAnswers;
use App\Filament\Resources\StudentEssayAnswers\Pages\ViewStudentEssayAnswer;
use App\Filament\Resources\StudentEssayAnswers\Schemas\StudentEssayAnswerForm;
use App\Filament\Resources\StudentEssayAnswers\Schemas\StudentEssayAnswerInfolist;
use App\Filament\Resources\StudentEssayAnswers\Tables\StudentEssayAnswersTable;
use App\Models\StudentEssayAnswer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
class StudentEssayAnswerResource extends Resource
{
    protected static ?string $model = StudentEssayAnswer::class;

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
        return StudentEssayAnswerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StudentEssayAnswerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentEssayAnswersTable::configure($table);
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
            'index' => ListStudentEssayAnswers::route('/'),
            'create' => CreateStudentEssayAnswer::route('/create'),
            'view' => ViewStudentEssayAnswer::route('/{record}'),
            'edit' => EditStudentEssayAnswer::route('/{record}/edit'),
        ];
    }
}
