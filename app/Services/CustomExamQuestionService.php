<?php

namespace App\Services;

use App\Models\ExamQuestion;
use App\Repositories\Interfaces\CustomExamQuestionRepositoryInterface;
use Illuminate\Support\Collection;

class CustomExamQuestionService
{
    /**
     * Calculate the total score for a given exam based on the student's corrections.
     *
     * This method iterates over the corrections array, which contains
     * the student's answers with their correctness status and question types.
     * It fetches the assigned marks for each question from the database and calculates
     * the total score by summing full or partial marks depending on the question type.
     *
     * Supported question types and scoring logic:
     * - mcq (Multiple Choice Questions) and essay:
     *     Full mark awarded if the answer is correct, otherwise zero.
     * - fill_blank, true_false, and match:
     *     Partial scoring is applied by dividing the question's total mark equally among its parts,
     *     then awarding partial marks for each correct part.
     *
     * @param array $corrections An array of student's answer corrections.
     *   Each element should be an associative array with keys:
     *   - 'question_id' (int): The ID of the question.
     *   - 'type' (string): The question type ('mcq', 'essay', 'fill_blank', 'true_false', 'match').
     *   - 'is_correct' (bool): Whether the student's answer is correct.
     *
     * @param int $examId The ID of the exam (subject exam) for which the score is calculated.
     *
     * @return float The total calculated score based on the correctness of answers.
     */
    public function calculateScore(array $corrections, int $examId): float
    {
        $totalScore = 0;
        $validTypes = ['mcq', 'essay', 'fill_blank', 'true_false', 'match'];

        // تصفية التصحيحات بحيث تبقى فقط ذات الأنواع الصحيحة
        $filteredCorrections = collect($corrections)
            ->filter(fn($correction) => in_array($correction['type'], $validTypes))
            ->values()
            ->all();
        // نحسب عدد مرات ظهور كل question_id
        $questionCounts = collect($filteredCorrections)
            ->groupBy('question_id')
            ->map(fn($group) => $group->count());

        foreach ($corrections as $correction) {
            $questionId = $correction['question_id'];

            $examQuestion = ExamQuestion::where('subject_exam_id', $examId)
                ->where('question_id', $questionId)
                ->first();

            $questionScore = $examQuestion->mark ?? 0;

            switch ($correction['type']) {
                case 'mcq':
                case 'essay':
                    $totalScore += $correction['is_correct'] ? $questionScore : 0;
                    break;

                case 'fill_blank':
                case 'true_false':
                case 'match':
                    // نأخذ عدد الأجزاء لهذا السؤال
                    $partsCount = $questionCounts[$questionId] ?? 1;

                    // نحسب العلامة لكل جزء
                    $partialScore = $questionScore / $partsCount;

                    // نضيف العلامة إذا كانت صحيحة
                    $totalScore += $correction['is_correct'] ? $partialScore : 0;
                    break;
            }   
        }

        return $totalScore;
    }
}
