<?php

namespace App\Services;

use Illuminate\Support\Collection;
use App\Models\McqChoice;
use App\Models\TrueFalseQuestion;
use App\Models\FillBlankSegment;
use App\Models\EssayQuestion;

/**
 * خدمة تصحيح إجابات الطلاب في الامتحانات.
 *
 * تدعم أنواع الأسئلة التالية:
 * - mcq: اختيار من متعدد (مع دعم الإجابة المفردة والمتعددة)
 * - true_false: صح أو خطأ
 * - fill_blank: إكمال الفراغات
 * - essay: أسئلة مقالية
 * - match: أسئلة المطابقة
 *
 * آلية العمل:
 * - تستقبل مجموعة من إجابات الطلاب (Collection) حيث يحتوي كل عنصر على:
 *     - question_id (int): معرف السؤال
 *     - type (string): نوع السؤال (mcq, true_false, fill_blank, essay, match)
 *     - answer_id (int|array|null): معرف الإجابة أو مصفوفة المعرفات (لـ MCQ متعددة الإجابات)
 *     - student_answer (mixed|null): إجابة الطالب (نص، صحيح/خطأ، مصفوفة، إلخ)
 *     - مفاتيح أخرى حسب نوع السؤال (مثلاً left_id, right_id للمطابقة)
 * - لكل إجابة يتم استدعاء دالة تصحيح متخصصة حسب نوع السؤال.
 * - ترجع مصفوفة من نتائج التصحيح لكل سؤال تحتوي على:
 *     - question_id (int)
 *     - type (string)
 *     - student_answer (mixed)
 *     - is_correct (bool): هل الإجابة صحيحة
 *     - correct_answer_id (int|array|null): معرف/معرفات الإجابة الصحيحة
 *     - status (string) (اختياري): مثل 'unsupported' للأسئلة غير المدعومة
 *
 * ملاحظات هامة:
 * - الأسئلة من نوع MCQ تدعم الآن الإجابة المفردة والمتعددة.
 * - الإجابة المتعددة تعني أن student_answer أو answer_id يكون مصفوفة من معرفات الإجابة.
 * - لكل نوع سؤال طريقة تصحيح مختلفة ملائمة لطبيعة السؤال.
 */
class ExamCorrectorService
{
    /**
     * تصحيح مجموعة إجابات طلابية.
     *
     * @param Collection $userAnswers مجموعة من الإجابات. كل عنصر يحتوي على المفاتيح التالية:
     *    - question_id (int): معرف السؤال
     *    - type (string): نوع السؤال ('mcq', 'true_false', 'fill_blank', 'essay', 'match')
     *    - answer_id (int|array|null): معرف أو مصفوفة معرفات الإجابة (تطبق لـ MCQ)
     *    - student_answer (mixed|null): إجابة الطالب
     *    - مفاتيح إضافية حسب نوع السؤال (مثلاً left_id, right_id)
     *
     * @return array مصفوفة نتائج التصحيح، كل عنصر منها يحتوي على:
     *    - question_id (int)
     *    - type (string)
     *    - student_answer (mixed)
     *    - is_correct (bool)
     *    - correct_answer_id (int|array|null)
     *    - status (string) (اختياري، موجودة للأسئلة غير المدعومة)
     */
    public function correct(Collection $userAnswers): array
    {
        $results = [];

        // جلب إعدادات السماح بالإجابات المتعددة لكل سؤال دفعة واحدة لتقليل الاستعلامات
        $questionIds = $userAnswers->pluck('question_id')->unique();
        $questionsWithMultipleAnswers = \App\Models\Question::whereIn('id', $questionIds)
            ->pluck('allows_multiple_answers', 'id');

        foreach ($userAnswers as $answer) {
            $type = $answer['type'];
            $questionId = $answer['question_id'];

            $hasMultiple = $questionsWithMultipleAnswers[$questionId] ?? false;

            if ($type === 'mcq' && $hasMultiple) {
                $result = $this->correctMcqMultiple($questionId, $answer);
            } else {
                $method = 'correct' . str_replace('_', '', ucwords($type, '_'));

                if (method_exists($this, $method)) {
                    $result = $this->{$method}($questionId, $answer);
                } else {
                    $result = [
                        'is_correct' => false,
                        'status' => 'unsupported',
                        'correct_answer_id' => null,
                    ];
                }
            }

            $results[] = array_merge($result, [
                'question_id' => $questionId,
                'type' => $type,
                'student_answer' => $answer['student_answer'] ?? $answer['answer_id'] ?? null,
            ]);
        }

        return $results;
    }

    /**
     * تصحيح سؤال اختيار من متعدد بإجابة واحدة.
     *
     * @param int $questionId معرف السؤال
     * @param array $answer بيانات الإجابة (تحتوي على answer_id)
     * @return array نتائج التصحيح
     */
    protected function correctMcq(int $questionId, array $answer): array
    {
        $selectedChoice = McqChoice::find($answer['answer_id']);
        $correctChoice = McqChoice::where('question_id', $questionId)
                        ->where('is_correct', true)
                        ->first();

        return [
            'is_correct' => $selectedChoice && $selectedChoice->is_correct,
            'correct_answer_id' => $correctChoice ? $correctChoice->id : null,
        ];
    }

    /**
     * تصحيح سؤال اختيار من متعدد مع دعم الإجابات المتعددة.
     *
     * @param int $questionId معرف السؤال
     * @param array $answer بيانات الإجابة (تحتوي على answer_id كمصفوفة)
     * @return array نتائج التصحيح
     */
    protected function correctMcqMultiple(int $questionId, array $answer): array
    {
        // جلب المعرفات الصحيحة من قاعدة البيانات
        $correctChoices = McqChoice::where('question_id', $questionId)
            ->where('is_correct', true)
            ->pluck('id')
            ->sort()
            ->values()
            ->toArray();

        // إجابات الطالب (كمصفوفة أرقام)
        $studentChoices = collect($answer['answer_id'] ?? [])
            ->map(fn($id) => (int)$id)
            ->sort()
            ->values()
            ->toArray();

        // صحة الإجابة تتطلب التطابق التام بين مجموعتي الإجابات
        $isCorrect = ($studentChoices === $correctChoices);

        return [
            'is_correct' => $isCorrect,
            'correct_answer_id' => $correctChoices,
        ];
    }

    /**
     * تصحيح سؤال صح أو خطأ.
     *
     * @param int $questionId معرف السؤال
     * @param array $answer بيانات الإجابة (تحتوي على answer_id و student_answer)
     * @return array نتائج التصحيح
     */
    protected function correctTrueFalse(int $questionId, array $answer): array
    {
        $correctAnswer = TrueFalseQuestion::find($answer['answer_id']);

        if (!$correctAnswer) {
            return ['is_correct' => false, 'correct_answer_id' => null];
        }

        return [
            'is_correct' => (bool)$answer['student_answer'] === $correctAnswer->is_true,
            'correct_answer_id' => $correctAnswer->is_true ? 1 : 0,
        ];
    }

    /**
     * تصحيح سؤال إكمال فراغ.
     *
     * @param int $questionId معرف السؤال
     * @param array $answer بيانات الإجابة (تحتوي على answer_id و student_answer)
     * @return array نتائج التصحيح
     */
    protected function correctFillBlank(int $questionId, array $answer): array
    {
        $fillAnswer = FillBlankSegment::find($answer['answer_id']);

        if (!$fillAnswer || !$fillAnswer->is_blank) {
            return ['is_correct' => false, 'correct_answer_id' => null];
        }

        return [
            'is_correct' => trim($fillAnswer->correct_answer) === trim($answer['student_answer']),
            'correct_answer_id' => $fillAnswer->id,
        ];
    }

    /**
     * تصحيح سؤال مقالي.
     *
     * @param int $questionId معرف السؤال
     * @param array $answer بيانات الإجابة (تحتوي على answer_id و student_answer)
     * @return array نتائج التصحيح
     */
    protected function correctEssay(int $questionId, array $answer): array
    {
        $essayAnswer = EssayQuestion::find($answer['answer_id']);

        $isCorrect = $essayAnswer &&
            trim($answer['student_answer']) === trim($essayAnswer->sample_answer);

        return [
            'is_correct' => $isCorrect,
            'correct_answer_id' => $essayAnswer ? $essayAnswer->id : null,
        ];
    }

    /**
     * تصحيح سؤال المطابقة.
     *
     * @param int $questionId معرف السؤال
     * @param array $answer بيانات الإجابة (تحتوي على left_id و right_id)
     * @return array نتائج التصحيح
     */
    protected function correctMatch(int $questionId, array $answer): array
    {
        $leftId = $answer['left_id'] ?? null;
        $rightId = $answer['right_id'] ?? null;

        $isCorrect = ($leftId !== null && $rightId !== null && $leftId === $rightId);

        return [
            'question_id' => $questionId,
            'left_id' => $leftId,
            'right_id' => $rightId,
            'is_correct' => $isCorrect,
            'correct_answer_id' => null, // لا يوجد معرف إجابة صحيح منفرد للمطابقة
        ];
    }
}
