<?php

namespace App\Services;

use App\Models\Question;

/**
 * Class QuestionFormatterService
 *
 * تقوم هذه الخدمة بتحويل كائن السؤال إلى مصفوفة مرتبة حسب نوع السؤال،
 * مع إلحاق الإجابات أو الخيارات المناسبة لكل نوع.
 *
 *
 * أنواع الأسئلة المدعومة:
 * - mcq         => اختيار من متعدد
 * - true_false  => صح وخطأ
 * - match       => توصيل
 * - image_match => توصيل بالصور
 * - drag_drop   => سحب وإفلات
 * - fill_blank  => املأ الفراغ
 * - essay       => مقالي
 *
 * @package App\Services
 */
class QuestionFormatterService
{
    /**
     * تنسيق كائن السؤال وتحويله إلى مصفوفة مناسبة للعرض أو الإرسال في API.
     *
     * @param Question $question
     * @return array  مصفوفة تحتوي على تفاصيل السؤال والإجابات/الخيارات حسب النوع.
     */
    public static function format(Question $question): array
    {
        $data = [
            'id' => $question->id,
            'type' => $question->type,
            'question_text' => $question->question_text,
            'media_type' => $question->media_type,
            'media_url' => $question->media_url ? asset('storage/' . $question->media_url) : null,
            'source_type' => $question->source_type,
        ];

        switch ($question->type) {
            case 'mcq':
                $data['answers'] = $question->mcqChoices;
                break;
            case 'true_false':
                $data['answers'] = $question->trueFalse;
                break;
            case 'match':
            case 'image_match':
            case 'drag_drop':
                $data['answers'] = $question->matchingPairs;
                break;
            case 'fill_blank':
                $data['answers'] = $question->fillBlankSegments;
                break;
            case 'essay':
                $data['answers'] = $question->essayQuestion;
                break;
            default:
                $data['answers'] = null;
        }

        return $data;
    }
}
