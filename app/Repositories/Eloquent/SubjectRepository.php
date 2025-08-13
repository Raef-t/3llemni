<?php

namespace App\Repositories\Eloquent;

use App\Models\Subject;
use App\Models\User;
use App\Models\UserPath;
use App\Models\UserSubject;
use App\Repositories\Interfaces\SubjectRepositoryInterface;

class SubjectRepository implements SubjectRepositoryInterface
{
    public function getSubjectsByPath($pathId)
    {
        return Subject::where('path_id', $pathId)->get();
    }

    

    public function assignSubjectToUser($userId, $subjectId)
    {

        // dd($subjectId);

        UserSubject::where('user_id', $userId)->delete();

        UserSubject::create([
            'user_id' => $userId,
            'subject_id' => $subjectId,
        ]);
    }

    public function findById(int $id)
    {
        return Subject::find($id);
    }

    public function getPathIdBySubject(int $subjectId): ?int
    {
        return Subject::find($subjectId)?->path_id;
    }

    public function checkUserHasPath(int $userId, int $pathId): bool
    {
        return UserPath::where('user_id', $userId)
            ->where('path_id', $pathId)
            ->whereNull('deleted_at')
            ->exists();
    }
}
