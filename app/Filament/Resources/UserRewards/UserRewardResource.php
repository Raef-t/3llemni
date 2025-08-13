<?php

namespace App\Filament\Resources\UserRewards;

use App\Filament\Resources\UserRewards\Pages\CreateUserReward;
use App\Filament\Resources\UserRewards\Pages\EditUserReward;
use App\Filament\Resources\UserRewards\Pages\ListUserRewards;
use App\Filament\Resources\UserRewards\Pages\ViewUserReward;
use App\Filament\Resources\UserRewards\Schemas\UserRewardForm;
use App\Filament\Resources\UserRewards\Schemas\UserRewardInfolist;
use App\Filament\Resources\UserRewards\Tables\UserRewardsTable;
use App\Models\UserReward;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
class UserRewardResource extends Resource
{
    protected static ?string $model = UserReward::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

 public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->can('super edit');
    }

    public static function getNavigationGroup(): ?string
    {
        return 'نظام النقاط والجوائز';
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
        return UserRewardForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserRewardInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserRewardsTable::configure($table);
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
            'index' => ListUserRewards::route('/'),
            'create' => CreateUserReward::route('/create'),
            'view' => ViewUserReward::route('/{record}'),
            'edit' => EditUserReward::route('/{record}/edit'),
        ];
    }
}
