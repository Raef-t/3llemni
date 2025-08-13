<?php
namespace App\Services\Exam\Correction\Contracts;

interface AnswerCorrectorInterface
{
    /**
     * تصحح إجابة الطالب وتعطي النتيجة مع معلومات إضافية.
     *
     * @param array $answer
     * @return array
     */
    public function correct(array $answer): array;
}
