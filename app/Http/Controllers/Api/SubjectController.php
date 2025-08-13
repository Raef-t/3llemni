<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\SubjectRepositoryInterface;
use App\Services\UserPathActionBuilder;
use App\Services\SubjectSelectionService;
use Illuminate\Http\Request;

/**
 * @group Subject Management
 *
 * APIs for listing and selecting subjects related to study paths
 */
class SubjectController extends Controller
{
    public function __construct(
        protected SubjectRepositoryInterface $subjects,
        protected SubjectSelectionService $subjectSelectionService
    ) {}

    /**
     * Get subjects by study path
     *
     * Retrieve a list of subjects linked to the given path ID.
     *
     * @bodyParam path_id int required The ID of the study path. Example: 1
     *  
     * @response 200 {
     *   [
     *     {
     *       "id": 1,
     *       "name": "Math",
     *       "description": "Basic math for beginners"
     *     },
     *     {
     *       "id": 2,
     *       "name": "Physics",
     *       "description": "Introduction to physics"
     *     }
     *   ]
     * }
     * @authenticated
     */
    
    public function listByPath(Request $request)
    {
        $pathId = $request->input('path_id');

        return response()->json(
            $this->subjects->getSubjectsByPath($pathId)
        );
    }

    /**
     * Select subject for user
     *
     * Assigns a subject to the currently authenticated user after validation.
     *
     * @authenticated
     *
     * @bodyParam subject_id int required The ID of the subject to select. Example: 3
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Subject selected successfully",
     *   "subject_id": 3,
     *   "subject_name": "Biology",
     *   "actions": [
     *     "take_placement_exam",
     *     "start_lessons",
     *     "access_information_bank"
     *   ]
     * }
     *@authenticated
     * @response 400 {
     *   "success": false,
     *   "message": "This subject is not assigned to your path."
     * }
     */
    public function selectSubject(Request $request)
    {
        $userId = $request->user()->id;
        $subjectId = $request->input('subject_id');

        $check = $this->subjectSelectionService->canUserSelectSubject($userId, $subjectId);

        if (! $check['success']) {
            return response()->json([
                'success' => false,
                'message' => $check['message']
            ], 400);
        }

        $this->subjects->assignSubjectToUser($userId, $subjectId);

        $actions = UserPathActionBuilder::forSubject($subjectId);

        return response()->json([
            'success' => true,
            'message' => 'Subject selected successfully',
            'subject_id' => $check['subject']->id,
            'subject_name' => $check['subject']->name,
            'actions' => $actions
        ]);
    }
}
