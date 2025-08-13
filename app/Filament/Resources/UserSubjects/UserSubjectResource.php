<?php

namespace App\Filament\Resources\UserSubjects;

use App\Filament\Resources\UserSubjects\Pages\ListUserSubjects;
use App\Filament\Resources\UserSubjects\Schemas\UserSubjectForm;
use App\Filament\Resources\UserSubjects\Schemas\UserSubjectInfolist;
use App\Filament\Resources\UserSubjects\Tables\UserSubjectsTable;
use App\Models\UserSubject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserSubjectResource extends Resource
{
    protected static ?string $model = UserSubject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getNavigationGroup(): ?string
    {
        return 'المواد';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return UserSubjectForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserSubjectInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserSubjectsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUserSubjects::route('/'),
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
