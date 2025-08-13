<?php
namespace App\Http\Controllers\Api;

use App\Services\SubjectExamService;
use App\Http\Controllers\Controller;
use App\Models\UserSubject;
use Illuminate\Http\Request;

class SubjectExamController extends Controller
{
    protected SubjectExamService $examService;

    public function __construct(SubjectExamService $examService)
    {
        $this->examService = $examService;
    }

        /**
     * Get Active Exam for the Current User's Selected Subject
     *
     * Returns the currently active exam for the subject selected by the authenticated user.
     *
     * @group Subject Management
     * @authenticated
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @response 200 scenario="Success" {
     *   "id": 12,
     *   "title": "Level Test - Chemistry",
     *   "duration": 30,
     *   "subject_id": 4,
     *   "path_id": 2,
     *   "is_active": true,
     *   "created_at": "2025-07-27T09:00:00.000000Z"
     * }
     *
     * @response 404 scenario="Subject Not Selected" {
     *   "message": "No subject selected yet."
     * }
     *
     * @response 404 scenario="Subject Not Found" {
     *   "message": "Subject not found."
     * }
     *
     * @response 404 scenario="No Active Exam" {
     *   "message": "No active exam available."
     * }
     *
     * @return \Illuminate\Http\JsonResponse
     */

    public function getActiveExam(Request $request)
    {
        $userId = $request->user()->id;

        // جلب المادة المختارة للمستخدم
        $userSubject = UserSubject::where('user_id', $userId)->first();

        if (!$userSubject) {
            return response()->json(['message' => 'لم يتم اختيار مادة بعد.'], 404);
        }

        $subjectId = $userSubject->subject_id;

        // جلب معرف المسار المرتبط بالمادة (مثلاً العلاقة في موديل Subject)
        $subject = $userSubject->subject()->first();

        if (!$subject) {
            return response()->json(['message' => 'المادة غير موجودة.'], 404);
        }

        $pathId = $subject->path_id;

        // جلب الاختبار النشط باستخدام الخدمة
        $exam = $this->examService->getActiveExam($pathId, $subjectId);

        if (!$exam) {
            return response()->json(['message' => 'لا يوجد اختبار مفعل حالياً'], 404);
        }

        return response()->json($exam);
    }
}
