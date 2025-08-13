<?php

namespace App\Repositories\Interfaces;

use App\Models\SubjectExam;
use Illuminate\Support\Collection;

interface CustomExamQuestionRepositoryInterface
{
    /**
     * Bring custom tests that contain questions related to a specific subject.
     *
     * @param int $subjectId
     * @return Collection
     */
    public function getCustomExamsWithQuestionsBySubjectId(int $subjectId): Collection;
    /**
     * Retrieve detailed information of a custom exam along with its related questions.
     *
     * @param int $examId
     * @return SubjectExam|null
     */
    public function getCustomExamDetailsWithQuestions(int $examId): ?SubjectExam;

}
