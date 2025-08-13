<?php

namespace App\Filament\Resources\UnitLessons;

use App\Filament\Resources\UnitLessons\Pages\CreateUnitLesson;
use App\Filament\Resources\UnitLessons\Pages\EditUnitLesson;
use App\Filament\Resources\UnitLessons\Pages\ListUnitLessons;
use App\Filament\Resources\UnitLessons\Pages\ViewUnitLesson;
use App\Filament\Resources\UnitLessons\Schemas\UnitLessonForm;
use App\Filament\Resources\UnitLessons\Schemas\UnitLessonInfolist;
use App\Filament\Resources\UnitLessons\Tables\UnitLessonsTable;
use App\Models\UnitLesson;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UnitLessonResource extends Resource
{
    protected static ?string $model = UnitLesson::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getNavigationGroup(): ?string
    {
        return 'الوحدات الدراسية';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return UnitLessonForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UnitLessonInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UnitLessonsTable::configure($table);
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
            'index' => ListUnitLessons::route('/'),
            'create' => CreateUnitLesson::route('/create'),
            'view' => ViewUnitLesson::route('/{record}'),
            'edit' => EditUnitLesson::route('/{record}/edit'),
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
