<?php

namespace App\Filament\Resources\PointsRules;

use App\Filament\Resources\PointsRules\Pages\CreatePointsRule;
use App\Filament\Resources\PointsRules\Pages\EditPointsRule;
use App\Filament\Resources\PointsRules\Pages\ListPointsRules;
use App\Filament\Resources\PointsRules\Pages\ViewPointsRule;
use App\Filament\Resources\PointsRules\Schemas\PointsRuleForm;
use App\Filament\Resources\PointsRules\Schemas\PointsRuleInfolist;
use App\Filament\Resources\PointsRules\Tables\PointsRulesTable;
use App\Models\PointsRule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class PointsRuleResource extends Resource
{
    protected static ?string $model = PointsRule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

 public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->can('super edit');
    }

    // تنظيم المورد ضمن مجموعة "نظام النقاط"
    public static function getNavigationGroup(): ?string
    {
        return 'نظام النقاط';
    }

    // أيقونة مناسبة لمورد نظام النقاط
    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-currency-dollar';
    }

    // شارة تعرض عدد القواعد
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    // لون الشارة (اخترت هنا اللون الأخضر)
    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return PointsRuleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PointsRuleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PointsRulesTable::configure($table);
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
            'index' => ListPointsRules::route('/'),
            'create' => CreatePointsRule::route('/create'),
            'view' => ViewPointsRule::route('/{record}'),
            'edit' => EditPointsRule::route('/{record}/edit'),
        ];
    }
}
