<?php

namespace App\Repositories\Eloquent;

use App\Models\Question;
use App\Repositories\Interfaces\ExamQuestionRepositoryInterface;
use Illuminate\Support\Collection;

class ExamQuestionRepository implements ExamQuestionRepositoryInterface
{
    /**
     * جلب أسئلة عشوائية مرتبطة بمادة معيّنة عبر subject_id
     */
    public function getRandomQuestionsBySubjectId(int $subjectId, int $limit): Collection
    {
        return Question::with([
            'mcqChoices',
            'trueFalse',
            'matchingPairs',
            'fillBlankSegments',
            'essayQuestion'
        ])
            ->whereHas('lesson.unit', function ($query) use ($subjectId) {
                $query->where('subject_id', $subjectId);
            })
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    /**
     * جلب أسئلة بنك المعلومات المرتبطة بالمادة
     */
    public function getRandomInformationBankQuestions(int $subjectId, int $limit): Collection
    {
        return Question::with([
            'mcqChoices',
            'trueFalse',
            'matchingPairs',
            'fillBlankSegments',
            'essayQuestion'
        ])
            ->where('source_type', 'information_bank')
            ->whereHas('lesson.unit', function ($query) use ($subjectId) {
                $query->where('subject_id', $subjectId);
            })
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }



    /**
     * جلب أسئلة مرتبطة بوحدة معيّنة
     *
     * @param int $unitId
     * @return Collection
     */
    public function getRandomQuestionsByUnitId(int $unitId, int $limit): Collection
    {
        return Question::with([
            'mcqChoices',
            'trueFalse',
            'matchingPairs',
            'fillBlankSegments',
            'essayQuestion'
        ])
            ->whereHas('lesson', function ($query) use ($unitId) {
                $query->where('unit_id', $unitId);
            })
            ->get();
    }

    /**
     * جلب أسئلة مرتبطة بـدرس معيّن
     *
     * @param int $lessonId
     * @return Collection
     */
    public function getRandomQuestionsByLessonId(int $lessonId): Collection
    {
        return Question::with([
            'mcqChoices',
            'trueFalse',
            'matchingPairs',
            'fillBlankSegments',
            'essayQuestion'
        ])
            ->where('unit_lessons_id', $lessonId)
            ->get();
    }
}
