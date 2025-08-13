<?php

namespace App\Services;

use App\Models\SubjectExam;
use Illuminate\Database\Eloquent\Collection;

class ExamReportBuilder
{
   
public function build(SubjectExam $exam, float $score, array $corrections): array
{
    $correctionsCollection = collect($corrections);

    $totalScore = $exam->total_score ?? 100;
    $passScore = $exam->pass_score ?? 50;

    $correctCount = $correctionsCollection->where('is_correct', true)->count();
    $wrongCount = $correctionsCollection->where('is_correct', false)->count();

    $percentage = $totalScore > 0 ? ($score / $totalScore) * 100 : 0;
    $status = $score >= $passScore ? 'passed' : 'failed';

    return [
        'score' => round($score, 2),
        'total_score' => $totalScore,
        'pass_score' => $passScore,
        'percentage' => round($percentage, 2),
        'status' => $status,
        'correct_count' => $correctCount,
        'wrong_count' => $wrongCount,
        'corrections' => $corrections,
    ];
}
}
