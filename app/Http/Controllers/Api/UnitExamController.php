<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Repositories\Interfaces\ExamQuestionRepositoryInterface;
use App\Services\ExamCorrectorService;
use App\Services\ExamResultSummaryService;
use App\Services\QuestionFormatterService;
use App\Services\WrongAnswersRecorderService;
use App\Http\Requests\StoreStudentExamRequest;
use App\Models\StudentExam;
use App\Services\CorrectionEnrichmentService;

class UnitExamController extends Controller
{
    protected ExamQuestionRepositoryInterface $examQuestionRepository;
    protected CorrectionEnrichmentService $CorrectionEnrichmentService;
    public function __construct(ExamQuestionRepositoryInterface $examQuestionRepository, CorrectionEnrichmentService $CorrectionEnrichmentService)
    {
        $this->CorrectionEnrichmentService = $CorrectionEnrichmentService;
        $this->examQuestionRepository = $examQuestionRepository;
    }

    /**
     * Retrieve a randomized list of questions for a unit.
     *
     * This endpoint returns a formatted collection of questions for the specified unit.
     * Question types may include MCQ, True/False, Matching, etc.
     *
     * Requires authentication via Sanctum token.
     *
     * @group Unit-Exams
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @queryParam unit_id integer required The ID of the unit to get questions for. Example: 5
     * @queryParam limit integer Optional number of questions to retrieve (default is 10). Example: 15
     *
     * @authenticated
     *
     * @bodyParam dummy string No body parameters are required. Example: unused
     *
     * @response 200 {
     *   "questions": [
     *     {
     *       "id": 1,
     *       "type": "mcq",
     *       "question_text": "Sample question?",
     *       "choices": [
     *         {"id": 1, "answer_text": "Option 1"},
     *         {"id": 2, "answer_text": "Option 2"}
     *       ]
     *     }
     *   ]
     * }
     *
     * @response 422 {
     *   "message": "The unit_id field is required."
     * }
     */
    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'unit_id' => 'required|integer|exists:units,id',
            'limit' => 'sometimes|integer|min:1|max:100',
        ]);

        $unitId = $validated['unit_id'];
        $limit = $validated['limit'] ?? 10;

        $questions = $this->examQuestionRepository->getRandomQuestionsByUnitId($unitId, $limit);
        $formatted = $questions->map(fn($q) => QuestionFormatterService::format($q));

        return response()->json([
            'questions' => $formatted
        ]);
    }

    /**
     * Submit a student's completed exam.
     *
     * This endpoint submits all exam answers and saves the student's exam record and result summary.
     *
     * @group Unit-Exams
     * @authenticated
     *@header Authorization string required Example: "Bearer your-access-token"
     * @bodyParam started_at datetime required The datetime when the exam started. Example: 2025-07-28 14:00:00
     * @bodyParam completed_at datetime required The datetime when the exam was completed. Example: 2025-07-28 14:30:00
     * @bodyParam duration_seconds integer required Duration in seconds taken by student. Example: 1800
     * @bodyParam examable_id integer required ID of the related exam entity. Example: 5
     * @bodyParam examable_type string required Morph type of the exam entity. Example: App\Models\Subject
     * @bodyParam answers array required List of submitted answers. Example:
     * [
     *   {
     *     "question_id": 12,
     *     "type": "mcq",
     *     "answer_id": 5
     *   },
     *   {
     *     "question_id": 13,
     *     "type": "fill_blank",
     *     "parts": [
     *       {
     *         "segment_id": 1,
     *         "answer_text": "Sample text"
     *       }
     *     ]
     *   }
     * ]
     *
     * @response 200 {
     *   "success": true,
     *   "summary": {
     *     "accuracy_percentage": 72.5,
     *     "correct_count": 29,
     *     "wrong_count": 11,
     *     "total": 40
     *   },
     *   "student_exam_id": 17,
     *   "passed": true
     * }
     *
     * @response 422 {
     *   "success": false,
     *   "message": "examable_id and examable_type are required"
     * }
     */
    public function submit(StoreStudentExamRequest $request): JsonResponse
    {
        $user = $request->user();

        $answers = collect($request->input('answers'));

        $corrector = new ExamCorrectorService();
        $correctedAnswers = $corrector->correct($answers);
        $enricher = $this->CorrectionEnrichmentService->enrichIncorrectCorrections($correctedAnswers);
        $summaryService = new ExamResultSummaryService();
        $summary = $summaryService->summarize($correctedAnswers);

        if (!$request->examable_id || !$request->examable_type) {
            return response()->json([
                'success' => false,
                'message' => 'examable_id and examable_type are required',
            ], 422);
        }

        $studentExam = StudentExam::create([
            'user_id' => $user->id,
            'started_at' => $request->started_at,
            'completed_at' => $request->completed_at,
            'examable_id' => $request->examable_id,
            'examable_type' => $request->examable_type,
            'duration_seconds' => $request->duration_seconds,
            'score' => $summary['accuracy_percentage'],
            'passed' => $summary['accuracy_percentage'] >= 50,
            'status' => 'completed',
        ]);

        $wrongAnswersRecorder = new WrongAnswersRecorderService();
        $wrongAnswersRecorder->saveWrongAnswers($correctedAnswers, $studentExam->id);

        return response()->json([
            'correction' => $enricher,
            'success' => true,
            'summary' => $summary,
            'student_exam_id' => $studentExam->id,
            'passed' => $summary['accuracy_percentage'] >= 50,
        ]);
    }

    /**
     * Get formatted questions for a specific lesson.
     *
     * This endpoint retrieves a list of randomly selected questions associated with the given lesson ID,
     * formatted according to their type (e.g., multiple choice, true/false, matching, etc.).
     *
     * @group Questions-lesson
     * @authenticated
     *@header Authorization string required Example: "Bearer your-access-token"
     * @urlParam lessonId integer required The ID of the lesson whose questions are to be retrieved. Example: 3
     *
     * @response 200 {
     *   "success": true,
     *   "data": [
     *     {
     *       "id": 101,
     *       "type": "mcq",
     *       "question_text": "What is the capital of France?",
     *       "choices": [
     *         {"id": 1, "answer_text": "Paris"},
     *         {"id": 2, "answer_text": "London"},
     *         {"id": 3, "answer_text": "Berlin"}
     *       ]
     *     },
     *     {
     *       "id": 102,
     *       "type": "true_false",
     *       "question_text": "The sky is green.",
     *       "answer": false
     *     }
     *   ]
     * }
     */
    public function getByLesson(int $lessonId): JsonResponse
    {
        $questions = $this->examQuestionRepository->getRandomQuestionsByLessonId($lessonId);

        $formatted = $questions->map(fn($q) => QuestionFormatterService::format($q));

        return response()->json([
            'success' => true,
            'data' => $formatted,
        ]);
    }
}
