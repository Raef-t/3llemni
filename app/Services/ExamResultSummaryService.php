<?php

namespace App\Services;

/**
 * خدمة تحليل نتائج الامتحان
 *
 * تُستخدم لتوليد ملخص إحصائي من بيانات نتائج الإجابات الخاصة بالطالب.
 * هذه الخدمة لا تقوم بتصحيح الإجابات، بل تتوقع استقبال نتائج جاهزة توضح إن كانت كل إجابة صحيحة أم لا.
 */
class ExamResultSummaryService
{
    /**
     * تحليل نتائج إجابات الطالب وإرجاع ملخص إحصائي
     *
     * كل عنصر في المصفوفة يجب أن يحتوي على:
     * - question_id: int    → معرّف السؤال
     * - is_correct: bool    → هل كانت إجابة الطالب صحيحة؟
     * - type: string        → نوع السؤال (مثلاً: mcq, true_false, essay ...)
     *
     * @param array<int, array{question_id: int, is_correct: bool, type: string}> $answers
     *
     * @return array{
     *     total: int,
     *     correct: int,
     *     wrong: int,
     *     by_type: array<string, array{correct: int, wrong: int}>,
     *     accuracy_percentage: float
     * }
     */
    public function summarize(array $answers): array
    {
        $total = count($answers);
        $correct = 0;
        $wrong = 0;
        $byType = [];

        foreach ($answers as $answer) {
            $type = $answer['type'];
            $isCorrect = $answer['is_correct'];

            if (!isset($byType[$type])) {
                $byType[$type] = [
                    'correct' => 0,
                    'wrong' => 0,
                ];
            }

            if ($isCorrect) {
                $correct++;
                $byType[$type]['correct']++;
            } else {
                $wrong++;
                $byType[$type]['wrong']++;
            }
        }

        $accuracy = $total > 0 ? round(($correct / $total) * 100, 2) : 0;

        return [
            'total' => $total,
            'correct' => $correct,
            'wrong' => $wrong,
            'by_type' => $byType,
            'accuracy_percentage' => $accuracy,
        ];
    }
}
