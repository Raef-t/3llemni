<?php

namespace App\Filament\Resources\UserPointsBalances;

use App\Filament\Resources\UserPointsBalances\Pages\CreateUserPointsBalance;
use App\Filament\Resources\UserPointsBalances\Pages\EditUserPointsBalance;
use App\Filament\Resources\UserPointsBalances\Pages\ListUserPointsBalances;
use App\Filament\Resources\UserPointsBalances\Pages\ViewUserPointsBalance;
use App\Filament\Resources\UserPointsBalances\Schemas\UserPointsBalanceForm;
use App\Filament\Resources\UserPointsBalances\Schemas\UserPointsBalanceInfolist;
use App\Filament\Resources\UserPointsBalances\Tables\UserPointsBalancesTable;
use App\Models\UserPointsBalance;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
class UserPointsBalanceResource extends Resource
{
    protected static ?string $model = UserPointsBalance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

     public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->can('super edit');
    }
    public static function getNavigationGroup(): ?string
    {
        return 'نقاط المستخدمين';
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
        return UserPointsBalanceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserPointsBalanceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserPointsBalancesTable::configure($table);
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
            'index' => ListUserPointsBalances::route('/'),
            'create' => CreateUserPointsBalance::route('/create'),
            'view' => ViewUserPointsBalance::route('/{record}'),
            'edit' => EditUserPointsBalance::route('/{record}/edit'),
        ];
    }
}
