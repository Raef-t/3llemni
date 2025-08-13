<?php

namespace App\Filament\Resources\SubjectExams;

use App\Filament\Resources\SubjectExams\Pages\CreateSubjectExam;
use App\Filament\Resources\SubjectExams\Pages\EditSubjectExam;
use App\Filament\Resources\SubjectExams\Pages\ListSubjectExams;
use App\Filament\Resources\SubjectExams\Pages\ViewSubjectExam;
use App\Filament\Resources\SubjectExams\Schemas\SubjectExamForm;
use App\Filament\Resources\SubjectExams\Schemas\SubjectExamInfolist;
use App\Filament\Resources\SubjectExams\Tables\SubjectExamsTable;
use App\Models\SubjectExam;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\SubjectExams\Widgets\ExamStats;

class SubjectExamResource extends Resource
{
    protected static ?string $model = SubjectExam::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    public static function getNavigationGroup(): ?string
    {
        return 'المواد';
    }
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return SubjectExamForm::configure($schema);
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }
    public static function infolist(Schema $schema): Schema
    {
        return SubjectExamInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubjectExamsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    public static function getWidgets(): array
    {
        return [
            ExamStats::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubjectExams::route('/'),
            'create' => CreateSubjectExam::route('/create'),
            'view' => ViewSubjectExam::route('/{record}'),
            'edit' => EditSubjectExam::route('/{record}/edit'),
        ];
    }
}
