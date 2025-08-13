<?php

namespace App\Filament\Resources\SubjectExams\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Subject;
use App\Models\StudyPath;

class SubjectExamsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('studyPath.name')
                    ->label('Study Path')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('subject.name')
                    ->label('Subject')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('name')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('duration')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('question_count')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('total_score')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),


                TextColumn::make('pass_score')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('randomize_questions')
                    ->boolean()
                    ->toggleable(),

                TextColumn::make('start_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('end_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('max_attempts')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('is_active')
                    ->boolean()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
