<?php

namespace App\Repositories\Interfaces;

interface SubjectRepositoryInterface
{
    public function getSubjectsByPath($pathId);
    public function assignSubjectToUser($userId, $subjectId);
    public function getPathIdBySubject(int $subjectId): ?int;
    public function findById(int $id);
    public function checkUserHasPath(int $userId, int $pathId): bool;
}
