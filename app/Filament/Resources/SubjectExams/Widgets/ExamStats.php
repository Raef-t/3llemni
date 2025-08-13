<?php

namespace App\Filament\Resources\SubjectExams\Widgets;

use App\Models\ExamQuestion;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ExamStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalQuestions = ExamQuestion::count();

        return [
            Stat::make('عدد أسئلة الامتحانات', $totalQuestions)
                ->description('إجمالي عدد الأسئلة المرتبطة بجميع الامتحانات')
                ->descriptionIcon('heroicon-o-clipboard-document-list')
                ->color('primary'),
        ];
    }
}
