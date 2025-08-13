<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface ExamQuestionRepositoryInterface
{
    /**
     * Retrieve a set of random questions related to a specific subject.
     * The questions are identified through the relationship between subject → unit → lesson.
     *
     * @param int $subjectId ID of the subject
     * @param int $limit Number of questions to retrieve
     * @return Collection List of questions loaded with necessary relationships
     */
    public function getRandomQuestionsBySubjectId(int $subjectId, int $limit): Collection;

    /**
     * Retrieve a set of random information bank questions related to a specific subject.
     *
     * @param int $subjectId ID of the subject
     * @param int $limit Number of questions to retrieve
     * @return Collection List of questions loaded with necessary relationships
     */
    public function getRandomInformationBankQuestions(int $subjectId, int $limit): Collection;

    /**
     * Retrieve a set of random questions related to a specific study unit.
     *
     * @param int $unitId ID of the study unit
     * @param int $limit Number of questions to retrieve
     * @return Collection List of questions loaded with necessary relationships
     */
    public function getRandomQuestionsByUnitId(int $unitId, int $limit): Collection;

    /**
     * Retrieve a set of random questions related to a specific lesson.
     *
     * @param int $lessonId ID of the lesson
     * @param int $limit Number of questions to retrieve
     * @return Collection List of questions loaded with necessary relationships
     */
    public function getRandomQuestionsByLessonId(int $lessonId): Collection;
}
