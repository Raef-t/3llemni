<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StartExamRequest;
use App\Http\Requests\StoreStudentExamRequest;
use App\Models\StudentExam;
use App\Repositories\Interfaces\ExamQuestionRepositoryInterface;
use App\Services\CorrectionEnrichmentService;
use App\Services\ExamCorrectorService;
use App\Services\ExamResultSummaryService;
use App\Services\QuestionFormatterService;
use App\Services\WrongAnswersRecorderService;
use Illuminate\Http\JsonResponse;

/**
 * Class ExamController
 *
 * Handles starting and submitting exams.
 *
 * @package App\Http\Controllers\Api
 */
class ExamController extends Controller
{
    protected CorrectionEnrichmentService $CorrectionEnrichmentService;
    protected ExamQuestionRepositoryInterface $examQuestionRepository;

    public function __construct(ExamQuestionRepositoryInterface $examQuestionRepository, CorrectionEnrichmentService $CorrectionEnrichmentService)
    {
        $this->CorrectionEnrichmentService = $CorrectionEnrichmentService;
        $this->examQuestionRepository = $examQuestionRepository;
    }
    /**
     * Start a new exam by fetching random questions for a given subject.
     *
     * This endpoint uses the GET method and expects parameters via query parameters.
     *
     * @group Exams
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @queryParam subject_id integer required The ID of the subject. Example: 3
     * @queryParam limit integer Optional number of questions to retrieve. Default is 10. Example: 15
     *
     * @response 200 {
     *   "success": true,
     *   "questions": [
     *     {
     *       "id": 101,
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
     *   "message": "The subject_id field is required."
     * }
     */
    public function start(StartExamRequest $request): JsonResponse
    {

        $subjectId = $request->query('subject_id');
        $limit = $request->query('limit', 10);

        $questions = $this->examQuestionRepository->getRandomQuestionsBySubjectId($subjectId, $limit);

        $questionsData = $questions->map(fn($q) => QuestionFormatterService::format($q));

        return response()->json([
            'success' => true,
            'questions' => $questionsData,
        ]);
    }

    /**
     * Submit a student's completed exam.
     *
     * Processes submitted answers, calculates the result summary,
     * stores the exam record, records wrong answers, and returns enriched corrections.
     *
     * @group Exams
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @bodyParam started_at datetime required Exam start datetime. Example: 2025-07-28 14:00:00
     * @bodyParam completed_at datetime required Exam completion datetime. Example: 2025-07-28 14:30:00
     * @bodyParam duration_seconds integer required Duration in seconds taken by student. Example: 1800
     * @bodyParam examable_id integer required ID of related examable entity. Example: 5
     * @bodyParam examable_type string required Morph type of examable entity. Example: App\Models\Subject
     * @bodyParam answers array required List of student's submitted answers. Each answer must include question_id, type, and answer-specific fields.
     *
     * @response 200 {
     *   "success": true,
     *   "correction": [
     *     {
     *       "question_id": 10,
     *       "type": "mcq",
     *       "is_correct": true,
     *       "answer_id": 13,
     *       "correct_answer_id": 13,
     *       "student_answer": null
     *     },
     *     {
     *       "question_id": 12,
     *       "type": "mcq",
     *       "is_correct": false,
     *       "answer_id": 18,
     *       "correct_answer_id": 21,
     *       "student_answer": null
     *     }
     *   ],
     *   "summary": {
     *     "accuracy_percentage": 78.5,
     *     "correct_count": 31,
     *     "wrong_count": 9,
     *     "total": 40
     *   },
     *   "student_exam_id": 12,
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
}
