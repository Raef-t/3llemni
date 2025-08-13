<?php

namespace App\Repositories\Eloquent;

use App\Models\UserPath;
use App\Repositories\Interfaces\UserPathRepositoryInterface;

class UserPathRepository implements UserPathRepositoryInterface
{
    public function assignPathToUser(int $userId, int $studyPathId): void
    {
        UserPath::updateOrCreate(
            ['user_id' => $userId],
            [
                'path_id' => $studyPathId,

                'activated_at' => now(),
            ]
        );
    }
}
