<?php

namespace App\Filament\Resources\MatchingPairs;

use App\Filament\Resources\MatchingPairs\Pages\CreateMatchingPair;
use App\Filament\Resources\MatchingPairs\Pages\EditMatchingPair;
use App\Filament\Resources\MatchingPairs\Pages\ListMatchingPairs;
use App\Filament\Resources\MatchingPairs\Pages\ViewMatchingPair;
use App\Filament\Resources\MatchingPairs\Schemas\MatchingPairForm;
use App\Filament\Resources\MatchingPairs\Schemas\MatchingPairInfolist;
use App\Filament\Resources\MatchingPairs\Tables\MatchingPairsTable;
use App\Models\MatchingPair;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MatchingPairResource extends Resource
{
    protected static ?string $model = MatchingPair::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    // تصنيف المورد ضمن مجموعة "الأسئلة"
    public static function getNavigationGroup(): ?string
    {
        return 'الأسئلة';
    }

    // تخصيص الأيقونة المناسبة للقائمة الجانبية
    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-link';
    }

    // عرض شارة بعدد السجلات
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    // تحديد لون الشارة
    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return MatchingPairForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MatchingPairInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MatchingPairsTable::configure($table);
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
            'index' => ListMatchingPairs::route('/'),
            'create' => CreateMatchingPair::route('/create'),
            'view' => ViewMatchingPair::route('/{record}'),
            'edit' => EditMatchingPair::route('/{record}/edit'),
        ];
    }
}
