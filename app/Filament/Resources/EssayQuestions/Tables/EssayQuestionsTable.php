<?php

namespace App\Filament\Resources\EssayQuestions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;

class EssayQuestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Question ID
                TextColumn::make('question_id')
                    ->label('Question ID')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Question Text (through relation)
                TextColumn::make('question.question_text')
                    ->label('Question Text')
                    ->wrap()
                    ->limit(100)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Answer Text
                TextColumn::make('sample_answer')
                    ->label('Answer Text')
                    ->wrap()
                    ->limit(100)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Max Score
                TextColumn::make('max_score')
                    ->label('Max Score')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Created At
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Updated At
                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
               Filter::make('created_at')
    ->label('Created Today')
    ->query(fn ($query) => $query->whereDate('created_at', today()))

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
