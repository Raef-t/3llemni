<?php

namespace App\Filament\Resources\StudentExams;

use App\Filament\Resources\StudentExams\Pages\CreateStudentExam;
use App\Filament\Resources\StudentExams\Pages\EditStudentExam;
use App\Filament\Resources\StudentExams\Pages\ListStudentExams;
use App\Filament\Resources\StudentExams\Pages\ViewStudentExam;
use App\Filament\Resources\StudentExams\Schemas\StudentExamForm;
use App\Filament\Resources\StudentExams\Schemas\StudentExamInfolist;
use App\Filament\Resources\StudentExams\Tables\StudentExamsTable;
use App\Models\StudentExam;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
class StudentExamResource extends Resource
{
    protected static ?string $model = StudentExam::class;

    // النوع هنا يجب أن يكون string|BackedEnum|null
  protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document';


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
        return 'secondary';
    }

    public static function form(Schema $schema): Schema
    {
        return StudentExamForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StudentExamInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentExamsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudentExams::route('/'),
            'create' => CreateStudentExam::route('/create'),
            'view' => ViewStudentExam::route('/{record}'),
            'edit' => EditStudentExam::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
