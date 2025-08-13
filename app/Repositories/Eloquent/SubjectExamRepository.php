<?php
namespace App\Repositories\Eloquent;

use App\Models\Question;
use App\Models\SubjectExam;
use App\Repositories\Interfaces\SubjectExamRepositoryInterface;

class SubjectExamRepository implements SubjectExamRepositoryInterface
{
    public function getActiveExamByPathAndSubject(int $pathId, int $subjectId): ?SubjectExam
    {
        return SubjectExam::where('study_path_id', $pathId)
            ->where('subject_id', $subjectId)
            ->where('is_active', true)
            ->first();
    }


}
