<?php

namespace App\Services;

use App\Repositories\Interfaces\SubjectExamRepositoryInterface;

class SubjectExamService
{
    public function __construct(
        protected SubjectExamRepositoryInterface $subjectExamRepository
    ) {}

    public function getActiveExam(int $pathId, int $subjectId)
    {
        return $this->subjectExamRepository->getActiveExamByPathAndSubject($pathId, $subjectId);
    }
}
