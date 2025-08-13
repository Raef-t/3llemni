<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\UnitLesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\StudyPathService;
use Illuminate\Support\Facades\Storage;

class LessonBrowserController extends Controller
{
    /**
     * Get the list of units for the current user's active subject.
     *
     * Returns the subject name and its units with id, title, and order.
     *
     * @group Study Content
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @response 200 {
     *   "subject": "Mathematics",
     *   "units": [
     *     {"id": 1, "title": "Algebra", "order": 1},
     *     {"id": 2, "title": "Geometry", "order": 2}
     *   ]
     * }
     *
     * @response 404 {
     *   "message": "No active subject found for this user."
     * }
     */
    public function getUnits()
    {
        $user = Auth::user();
        $subject = StudyPathService::getCurrentSubjectFor($user);

        if (! $subject) {
            return response()->json(['message' => 'No active subject found for this user.'], 404);
        }

        $units = $subject->units()->select('id', 'title', 'order')->get();

        return response()->json([
            'subject' => $subject->name,
            'units' => $units
        ]);
    }

    /**
     * Get lessons belonging to a specific unit.
     *
     * Retrieves the lessons under a given unit by unit ID.
     *
     * @group Study Content
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @urlParam unitId integer required The ID of the unit. Example: 1
     *
     * @response 200 {
     *   "unit": "Algebra",
     *   "lessons": [
     *     {"id": 1, "title": "Linear Equations", "order": 1},
     *     {"id": 2, "title": "Quadratic Equations", "order": 2}
     *   ]
     * }
     *
     * @response 404 {
     *   "message": "No query results for model [App\Models\Unit]."
     * }
     */
    public function getLessons($unitId)
    {
        $unit = Unit::findOrFail($unitId);

        $lessons = $unit->lessons()->select('id', 'title', 'order')->get();

        return response()->json([
            'unit' => $unit->title,
            'lessons' => $lessons
        ]);
    }

    /**
     * Get content resources for a specific lesson.
     *
     * Returns resources such as PDFs or videos related to the lesson.
     *
     * @group Study Content
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @urlParam lessonId integer required The ID of the lesson. Example: 1
     *
     * @response 200 {
     *   "lesson": "Linear Equations",
     *   "contents": [
     *     {
     *       "id": 1,
     *       "title": "Introduction PDF",
     *       "file_url": "https://yourdomain.com/storage/lesson-materials/abc123.pdf",
     *       "type": "pdf"
     *     },
     *     {
     *       "id": 2,
     *       "title": "Video Explanation",
     *       "file_url": "https://yourdomain.com/storage/lesson-materials/xyz456.mp4",
     *       "type": "video"
     *     }
     *   ]
     * }
     *
     * @response 404 {
     *   "message": "No query results for model [App\Models\UnitLesson]."
     * }
     */
    public function getLessonContent($lessonId)
    {
        $lesson = UnitLesson::with('resources')->findOrFail($lessonId);

        $resources = $lesson->resources->map(function ($resource) {
            $resource->file_url = Storage::url($resource->file_url);
            return $resource;
        });

        return response()->json([
            'lesson' => $lesson->title,
            'contents' => $resources
        ]);
    }
}
