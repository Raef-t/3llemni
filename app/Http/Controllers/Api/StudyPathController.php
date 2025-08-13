<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SelectPathRequest;
use App\Models\StudyPath;
use App\Models\UserPath;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Repositories\Interfaces\UserPathRepositoryInterface;
use App\Services\UserPathActionBuilder;

class StudyPathController extends Controller
{
    public function __construct(
        protected UserPathRepositoryInterface $userPaths
    ) {}

    /**
     * Return fixed types of study paths.
     *
     * This endpoint returns the available study path categories, such as 'academic' and 'general'.
     *
     * @group Study Paths
     * @unauthenticated
     *
     * @response 200 [
     *   {"id": "academic", "name": "Academic"},
     *   {"id": "general", "name": "General"}
     * ]
     */
    public function index()
    {
        return response()->json([
            ['id' => 'academic', 'name' => 'Academic'],
            ['id' => 'general', 'name' => 'General'],
        ]);
    }

    /**
     * List study paths by type.
     *
     * Returns a list of study paths filtered by the specified type ('academic' or 'general').
     *
     * @group Study Paths
     * @unauthenticated
     *
     * @queryParam type string required The type of study paths to retrieve. Allowed values: academic, general. Example: academic
     *
     * @response 200 [
     *   {
     *     "id": 1,
     *     "name": "Science",
     *     "type": "academic",
     *     "created_at": "2025-01-01T12:00:00.000000Z",
     *     "updated_at": "2025-01-01T12:00:00.000000Z"
     *   }
     * ]
     *
     * @response 422 {
     *   "message": "The type field is required."
     * }
     */
    public function listStudyPathsByType(Request $request)
    {
        $request->validate([
            'type' => ['required', Rule::in(['academic', 'general'])],
        ]);

        $studyPaths = StudyPath::where('type', $request->type)->get();

        return response()->json($studyPaths);
    }

    /**
     * Save user's selected study path.
     *
     * Saves the study path selection for the authenticated user and returns the selected path details.
     *
     * @group Study Paths
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @bodyParam study_path_id integer required The ID of the study path to select. Example: 3
     *
     * @response 200 {
     *   "message": "Study path selected successfully.",
     *   "study_path": {
     *     "id": 3,
     *     "name": "Science",
     *     "type": "academic"
     *   }
     * }
     *
     * @response 422 {
     *   "message": "The study_path_id field is required."
     * }
     */
    public function select(SelectPathRequest $request)
    {
        $userId = $request->user()->id;
        $studyPathId = $request->study_path_id;

        // Save the user's selected study path
        $this->userPaths->assignPathToUser($userId, $studyPathId);

        // Retrieve the latest activated user path with relation to studyPath
        $userPath = UserPath::with('studyPath')
            ->where('user_id', $userId)
            ->latest('activated_at')
            ->first();

        $studyPath = $userPath->studyPath;

        return response()->json([
            'message' => 'Study path selected successfully.',
            'study_path' => [
                'id' => $studyPath->id,
                'name' => $studyPath->name,
                'type' => $studyPath->type,
            ],
        ]);
    }
}
