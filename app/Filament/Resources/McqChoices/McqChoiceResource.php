<?php

namespace App\Filament\Resources\McqChoices;

use App\Filament\Resources\McqChoices\Pages\CreateMcqChoice;
use App\Filament\Resources\McqChoices\Pages\EditMcqChoice;
use App\Filament\Resources\McqChoices\Pages\ListMcqChoices;
use App\Filament\Resources\McqChoices\Pages\ViewMcqChoice;
use App\Filament\Resources\McqChoices\Schemas\McqChoiceForm;
use App\Filament\Resources\McqChoices\Schemas\McqChoiceInfolist;
use App\Filament\Resources\McqChoices\Tables\McqChoicesTable;
use App\Models\McqChoice;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class McqChoiceResource extends Resource
{
    protected static ?string $model = McqChoice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    // تصنيف المورد ضمن مجموعة "الأسئلة"
    public static function getNavigationGroup(): ?string
    {
        return 'الأسئلة';
    }

    // تخصيص الأيقونة في القائمة الجانبية
    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-check-circle';
    }

    // عرض شارة عدد السجلات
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
        return McqChoiceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return McqChoiceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return McqChoicesTable::configure($table);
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
            'index' => ListMcqChoices::route('/'),
            'create' => CreateMcqChoice::route('/create'),
            'view' => ViewMcqChoice::route('/{record}'),
            'edit' => EditMcqChoice::route('/{record}/edit'),
        ];
    }
}
