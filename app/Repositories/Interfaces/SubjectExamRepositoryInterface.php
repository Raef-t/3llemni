<?php

namespace App\Repositories\Interfaces;

use App\Models\SubjectExam;
interface SubjectExamRepositoryInterface
{
    public function getActiveExamByPathAndSubject(int $pathId, int $subjectId): ?SubjectExam;
}