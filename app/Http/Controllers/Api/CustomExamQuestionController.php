<?php

namespace App\Http\Controllers\Api;

use App\Filament\Resources\SubjectExams\Widgets\ExamStats;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentExamRequest;
use App\Models\SubjectExam;
use App\Repositories\Interfaces\CustomExamQuestionRepositoryInterface;
use App\Services\CorrectionEnrichmentService;
use App\Services\CustomExamQuestionService;
use App\Services\ExamCorrectorService;
use App\Services\ExamReportBuilder;
use App\Services\MultipleAnswerEvaluatorService;
use App\Services\StudentExamRecorderService;
use App\Services\WrongAnswersRecorderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomExamQuestionController extends Controller
{
    protected WrongAnswersRecorderService $wrongAnswersRecorder;
    protected StudentExamRecorderService $studentExamRecorder;
    protected ExamCorrectorService $correctorService;
    protected CustomExamQuestionService $scoreService;
    protected ExamReportBuilder $ExamReportBuilder;
    protected CustomExamQuestionRepositoryInterface $customExamQuestionRepository;
    protected CorrectionEnrichmentService $CorrectionEnrichmentService;
    protected MultipleAnswerEvaluatorService $MultipleAnswerEvaluatorService;
    public function __construct(

        CustomExamQuestionRepositoryInterface $customExamQuestionRepository,
        ExamReportBuilder $ExamReportBuilder,
        ExamCorrectorService $correctorService,
        CorrectionEnrichmentService $CorrectionEnrichmentService,
        CustomExamQuestionService $scoreService,
        StudentExamRecorderService $studentExamRecorder,
        MultipleAnswerEvaluatorService $MultipleAnswerEvaluatorService,
        WrongAnswersRecorderService $wrongAnswersRecorder
    ) {
        $this->CorrectionEnrichmentService = $CorrectionEnrichmentService;
        $this->ExamReportBuilder = $ExamReportBuilder;
        $this->customExamQuestionRepository = $customExamQuestionRepository;
        $this->correctorService = $correctorService;
        $this->scoreService = $scoreService;
        $this->studentExamRecorder = $studentExamRecorder;
        $this->wrongAnswersRecorder = $wrongAnswersRecorder;
        $this->MultipleAnswerEvaluatorService = $MultipleAnswerEvaluatorService;
    }

    /**
     * Retrieve custom exams summary filtered by subject ID.
     *
     * Returns a list of custom exams related to a specific subject,
     * including question count and total marks.
     *
     * @group Custom Exams
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @queryParam subject_id integer required The ID of the subject to filter exams. Example: 38
     *
     * @response 200 {
     *   "success": true,
     *   "data": [
     *     {
     *       "id": 1,
     *       "study_path_id": 2,
     *       "subject_id": 38,
     *       "name": "Arabic Exam",
     *       "exam_questions_count": 2,
     *       "exam_questions_sum_mark": "7.00"
     *     }
     *   ]
     * }
     *
     * @response 422 {
     *   "message": "The subject_id field is required."
     * }
     */
    public function listCustomExamsSummaryBySubject(Request $request): JsonResponse
    {
        $request->validate([
            'subject_id' => 'required|integer|exists:subjects,id',
        ]);

        $subjectId = $request->input('subject_id');

        $customExams = $this->customExamQuestionRepository
            ->getCustomExamsWithQuestionsBySubjectId($subjectId);

        return response()->json([
            'success' => true,
            'data' => $customExams,
        ]);
    }
    /**
     * Submit student's answers and process the custom exam result.
     *
     * This endpoint handles the submission of a student's answers for a given custom exam.
     * It performs correction, enriches incorrect answers with contextual information (lesson and unit),
     * calculates the score, and builds a detailed exam report.
     *
     * Enrichment adds:
     * - lesson_id
     * - lesson_name
     * - unit_id
     * - unit_name
     * 
     * These are only added to questions the student answered incorrectly.
     *
     * @group Custom Exams
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @bodyParam examable_id integer required The ID of the exam to be submitted. Example: 1
     * @bodyParam answers array required List of submitted answers, each containing question_id, answer, etc.
     *
     * @response 200 {
     *   "success": true,
     *   "score": 22.33,
     *   "report": {
     *     "questions": [
     *       {
     *         "question_id": 5,
     *         "is_correct": false,
     *         "lesson_id": 3,
     *         "lesson_name": "Linear Equations",
     *         "unit_id": 1,
     *         "unit_name": "Algebra"
     *       },
     *       ...
     *     ]
     *   }
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Exam not found."
     * }
     */
    public function submit(StoreStudentExamRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $examable_id = $validated['examable_id'];
        $examable_type = $validated['examable_type'] ?? null;

        if (!$examable_type) {
            return response()->json([
                'success' => false,
                'message' => 'examable_type is required',
            ], 422);
        }

        $answers = collect($validated['answers']);

        $exam = SubjectExam::findOrFail($examable_id);

        $corrections = $this->correctorService->correct($answers);
        $evaluate = $this->MultipleAnswerEvaluatorService->evaluate($corrections);
        dd($evaluate);
        $enricher = $this->CorrectionEnrichmentService->enrichIncorrectCorrections($corrections);

        $score = $this->scoreService->calculateScore($corrections, $examable_id);

        $report = $this->ExamReportBuilder->build($exam, $score, $enricher);

        $studentExam = $this->studentExamRecorder->store($report, $request->user(), $request);
        $this->wrongAnswersRecorder->saveWrongAnswers($corrections, $studentExam->id);

        return response()->json($report);
    }

}
