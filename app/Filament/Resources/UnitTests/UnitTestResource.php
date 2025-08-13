<?php

namespace App\Filament\Resources\UnitTests;

use App\Filament\Resources\UnitTests\Pages\CreateUnitTest;
use App\Filament\Resources\UnitTests\Pages\EditUnitTest;
use App\Filament\Resources\UnitTests\Pages\ListUnitTests;
use App\Filament\Resources\UnitTests\Pages\ViewUnitTest;
use App\Filament\Resources\UnitTests\Schemas\UnitTestForm;
use App\Filament\Resources\UnitTests\Schemas\UnitTestInfolist;
use App\Filament\Resources\UnitTests\Tables\UnitTestsTable;
use App\Models\UnitTest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UnitTestResource extends Resource
{
    protected static ?string $model = UnitTest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getNavigationGroup(): ?string
    {
        return 'اختبارات الوحدات';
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
        return UnitTestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UnitTestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UnitTestsTable::configure($table);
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
            'index' => ListUnitTests::route('/'),
            'create' => CreateUnitTest::route('/create'),
            'view' => ViewUnitTest::route('/{record}'),
            'edit' => EditUnitTest::route('/{record}/edit'),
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
