<?php

namespace App\Filament\Resources\FillBlankSegments;

use App\Filament\Resources\FillBlankSegments\Pages\CreateFillBlankSegment;
use App\Filament\Resources\FillBlankSegments\Pages\EditFillBlankSegment;
use App\Filament\Resources\FillBlankSegments\Pages\ListFillBlankSegments;
use App\Filament\Resources\FillBlankSegments\Pages\ViewFillBlankSegment;
use App\Filament\Resources\FillBlankSegments\Schemas\FillBlankSegmentForm;
use App\Filament\Resources\FillBlankSegments\Schemas\FillBlankSegmentInfolist;
use App\Filament\Resources\FillBlankSegments\Tables\FillBlankSegmentsTable;
use App\Models\FillBlankSegment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FillBlankSegmentResource extends Resource
{
    protected static ?string $model = FillBlankSegment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    // تنظيم المورد ضمن مجموعة "الأسئلة"
    public static function getNavigationGroup(): ?string
    {
        return 'الأسئلة';
    }

    // أيقونة المورد في القائمة
    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-rectangle-stack';
    }

    // عرض شارة عدد السجلات بجانب اسم المورد
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    // لون الشارة (info = أزرق)
    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Schema $schema): Schema
    {
        return FillBlankSegmentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FillBlankSegmentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FillBlankSegmentsTable::configure($table);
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
            'index' => ListFillBlankSegments::route('/'),
            'create' => CreateFillBlankSegment::route('/create'),
            'view' => ViewFillBlankSegment::route('/{record}'),
            'edit' => EditFillBlankSegment::route('/{record}/edit'),
        ];
    }
}
