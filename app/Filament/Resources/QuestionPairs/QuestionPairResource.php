<?php

namespace App\Filament\Resources\QuestionPairs;

use App\Filament\Resources\QuestionPairs\Pages\CreateQuestionPair;
use App\Filament\Resources\QuestionPairs\Pages\EditQuestionPair;
use App\Filament\Resources\QuestionPairs\Pages\ListQuestionPairs;
use App\Filament\Resources\QuestionPairs\Pages\ViewQuestionPair;
use App\Filament\Resources\QuestionPairs\Schemas\QuestionPairForm;
use App\Filament\Resources\QuestionPairs\Schemas\QuestionPairInfolist;
use App\Filament\Resources\QuestionPairs\Tables\QuestionPairsTable;
use App\Models\QuestionPair;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class QuestionPairResource extends Resource
{
    protected static ?string $model = QuestionPair::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    // تصنيف المورد ضمن مجموعة "الأسئلة"
    public static function getNavigationGroup(): ?string
    {
        return 'الأسئلة';
    }

    // أيقونة القائمة الجانبية
    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-link';
    }

    // شارة بعدد السجلات
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    // لون الشارة
    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return QuestionPairForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return QuestionPairInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QuestionPairsTable::configure($table);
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
            'index' => ListQuestionPairs::route('/'),
            'create' => CreateQuestionPair::route('/create'),
            'view' => ViewQuestionPair::route('/{record}'),
            'edit' => EditQuestionPair::route('/{record}/edit'),
        ];
    }
}
