<?php
namespace App\Repositories\Interfaces;

interface UserPathRepositoryInterface
{
    public function assignPathToUser(int $userId, int $studyPathId): void;
}
