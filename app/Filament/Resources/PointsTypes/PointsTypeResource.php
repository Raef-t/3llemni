<?php

namespace App\Filament\Resources\PointsTypes;

use App\Filament\Resources\PointsTypes\Pages\CreatePointsType;
use App\Filament\Resources\PointsTypes\Pages\EditPointsType;
use App\Filament\Resources\PointsTypes\Pages\ListPointsTypes;
use App\Filament\Resources\PointsTypes\Pages\ViewPointsType;
use App\Filament\Resources\PointsTypes\Schemas\PointsTypeForm;
use App\Filament\Resources\PointsTypes\Schemas\PointsTypeInfolist;
use App\Filament\Resources\PointsTypes\Tables\PointsTypesTable;
use App\Models\PointsType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
class PointsTypeResource extends Resource
{
    protected static ?string $model = PointsType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


     public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->can('super edit');
    }
    public static function getNavigationGroup(): ?string
    {
        return 'أنواع النقاط';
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
        return PointsTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PointsTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PointsTypesTable::configure($table);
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
            'index' => ListPointsTypes::route('/'),
            'create' => CreatePointsType::route('/create'),
            'view' => ViewPointsType::route('/{record}'),
            'edit' => EditPointsType::route('/{record}/edit'),
        ];
    }
}
