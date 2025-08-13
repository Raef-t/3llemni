<?php
namespace App\Services;

use App\Repositories\Interfaces\SubjectRepositoryInterface;

class SubjectSelectionService
{
    protected $subjects;

    public function __construct(SubjectRepositoryInterface $subjects)
    {
        $this->subjects = $subjects;
    }

    public function canUserSelectSubject($userId, $subjectId)
    {
        $subject = $this->subjects->findById($subjectId);
        if (!$subject) {
            return ['success' => false, 'message' => 'المادة غير موجودة.'];
        }

        if (!$subject->path_id) {
            return ['success' => false, 'message' => 'المادة غير مرتبطة بأي مسار دراسي.'];
        }

        $userHasPath = $this->subjects->checkUserHasPath($userId, $subject->path_id);
        if (!$userHasPath) {
            return ['success' => false, 'message' => 'لا يمكنك اختيار هذه المادة لأنها لا تتبع مسارك الدراسي.'];
        }

        return ['success' => true, 'subject' => $subject];
    }
}
