<?php

namespace App\Filament\Resources\PointsTransactions;

use App\Filament\Resources\PointsTransactions\Pages\CreatePointsTransaction;
use App\Filament\Resources\PointsTransactions\Pages\EditPointsTransaction;
use App\Filament\Resources\PointsTransactions\Pages\ListPointsTransactions;
use App\Filament\Resources\PointsTransactions\Pages\ViewPointsTransaction;
use App\Filament\Resources\PointsTransactions\Schemas\PointsTransactionForm;
use App\Filament\Resources\PointsTransactions\Schemas\PointsTransactionInfolist;
use App\Filament\Resources\PointsTransactions\Tables\PointsTransactionsTable;
use App\Models\PointsTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class PointsTransactionResource extends Resource
{
    protected static ?string $model = PointsTransaction::class;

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

    // أيقونة مناسبة لمورد معاملات النقاط
    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-arrow-path';
    }

    // شارة بعدد السجلات
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    // لون الشارة (اخترت اللون الرمادي، يمكن تغييره)
    public static function getNavigationBadgeColor(): ?string
    {
        return 'secondary';
    }

    public static function form(Schema $schema): Schema
    {
        return PointsTransactionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PointsTransactionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PointsTransactionsTable::configure($table);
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
            'index' => ListPointsTransactions::route('/'),
            'create' => CreatePointsTransaction::route('/create'),
            'view' => ViewPointsTransaction::route('/{record}'),
            'edit' => EditPointsTransaction::route('/{record}/edit'),
        ];
    }
}
