<?php

namespace App\Filament\Resources\TrueFalseQuestions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TrueFalseQuestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // عرض نص السؤال من العلاقة
                TextColumn::make('question.question_text')
                    ->label('question')
                    ->searchable()
                    ->sortable()
                    ->toggleable(), 

                IconColumn::make('is_true')
                    ->label('is_true')
                    ->boolean()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('آخر تعديل')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // يمكن إضافة فلتر هنا إن رغبت
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
