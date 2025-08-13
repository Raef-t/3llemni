<?php

namespace App\Services;

use App\Models\User;

class StudyPathService
{
    public static function getCurrentSubjectFor(User $user)
    {
        return $user->userSubjects()
            ->latest('created_at')
            ->first()
            ?->subject;
    }
}
