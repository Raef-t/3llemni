<?php

namespace App\Filament\Resources\StudyPaths;

use App\Filament\Resources\StudyPaths\Pages\CreateStudyPath;
use App\Filament\Resources\StudyPaths\Pages\EditStudyPath;
use App\Filament\Resources\StudyPaths\Pages\ListStudyPaths;
use App\Filament\Resources\StudyPaths\Pages\ViewStudyPath;
use App\Filament\Resources\StudyPaths\Schemas\StudyPathForm;
use App\Filament\Resources\StudyPaths\Schemas\StudyPathInfolist;
use App\Filament\Resources\StudyPaths\Tables\StudyPathsTable;
use App\Models\StudyPath;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
class StudyPathResource extends Resource
{
    protected static ?string $model = StudyPath::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

 public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->can('super edit');
    }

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
        return StudyPathForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StudyPathInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudyPathsTable::configure($table);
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
            'index' => ListStudyPaths::route('/'),
            'create' => CreateStudyPath::route('/create'),
            'view' => ViewStudyPath::route('/{record}'),
            'edit' => EditStudyPath::route('/{record}/edit'),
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
