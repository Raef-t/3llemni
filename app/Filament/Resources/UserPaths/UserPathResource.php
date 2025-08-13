<?php

namespace App\Filament\Resources\UserPaths;

use App\Filament\Resources\UserPaths\Pages\CreateUserPath;
use App\Filament\Resources\UserPaths\Pages\EditUserPath;
use App\Filament\Resources\UserPaths\Pages\ListUserPaths;
use App\Filament\Resources\UserPaths\Pages\ViewUserPath;
use App\Filament\Resources\UserPaths\Schemas\UserPathForm;
use App\Filament\Resources\UserPaths\Schemas\UserPathInfolist;
use App\Filament\Resources\UserPaths\Tables\UserPathsTable;
use App\Models\UserPath;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserPathResource extends Resource
{
    protected static ?string $model = UserPath::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getNavigationGroup(): ?string
    {
        return 'المسارات الدراسية';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return UserPathForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserPathInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserPathsTable::configure($table);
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
            'index' => ListUserPaths::route('/'),
            'create' => CreateUserPath::route('/create'),
            'view' => ViewUserPath::route('/{record}'),
            'edit' => EditUserPath::route('/{record}/edit'),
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
