<?php

namespace App\Services;


class MultipleAnswerEvaluatorService
{
    /**
     * معالجة نتائج التصحيح للأسئلة من نوع MCQ التي قد تحتوي على أكثر من إجابة صحيحة.
     *
     * @param array $corrections مصفوفة من نتائج التصحيح بصيغة:
     * [
     *   [
     *     "is_correct" => bool,
     *     "correct_answer_id" => int|null,
     *     "question_id" => int,
     *     "answer_id" => int|null,
     *     "type" => string,
     *     "student_answer" => mixed|null,
     *   ],
     *   ...
     * ]
     *
     * @return array مصفوفة معدلة تجمع نتائج نفس السؤال MCQ في سجل واحد مع توحيد الحالة النهائية.
     */
    public function evaluate(array $corrections): array
    {
        // تجميع نتائج mcq حسب question_id
        $grouped = [];
        $others = []; // للأنواع الأخرى

        foreach ($corrections as $item) {
            if ($item['type'] === 'mcq') {
                $grouped[$item['question_id']][] = $item;
            } else {
                $others[] = $item; // غير mcq نتركهم كما هم
            }
        }

        $results = [];

        foreach ($grouped as $questionId => $items) {
            // هل كل الإجابات المختارة صحيحة؟
            $allCorrect = collect($items)->every(fn($i) => $i['is_correct'] === true);

            // قائمة كل الإجابات الصحيحة للسؤال (correct_answer_id)
            $correctAnswerIds = collect($items)->pluck('correct_answer_id')->unique()->values()->all();

            // قائمة كل إجابات الطالب (answer_id)
            $selectedAnswerIds = collect($items)->pluck('answer_id')->unique()->values()->all();

            // هل جميع الإجابات المختارة موجودة ضمن الإجابات الصحيحة؟
            $allSelectedAreCorrect = empty(array_diff($selectedAnswerIds, $correctAnswerIds));

            // هل كل الإجابات الصحيحة مختارة؟ (يمكن تعديله حسب متطلباتك)
            $allCorrectAreSelected = empty(array_diff($correctAnswerIds, $selectedAnswerIds));

            // القرار النهائي لحالة السؤال
            $finalIsCorrect = $allCorrect && $allSelectedAreCorrect && $allCorrectAreSelected;

            $results[] = [
                'question_id' => $questionId,
                'type' => 'mcq',
                'is_correct' => $finalIsCorrect,
                'correct_answer_id' => count($correctAnswerIds) === 1 ? $correctAnswerIds[0] : $correctAnswerIds,
                'answer_id' => count($selectedAnswerIds) === 1 ? $selectedAnswerIds[0] : $selectedAnswerIds,
                'student_answer' => null,
            ];
        }

        // دمج النتائج مع باقي أنواع الأسئلة بدون تعديل
        return array_merge($results, $others);
    }

}
