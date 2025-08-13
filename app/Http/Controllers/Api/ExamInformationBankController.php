<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentExamRequest;
use App\Models\StudentExam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\ExamQuestionRepositoryInterface;
use App\Services\CorrectionEnrichmentService;
use App\Services\ExamCorrectorService;
use App\Services\ExamResultSummaryService;
use App\Services\MultipleAnswerEvaluatorService;
use App\Services\QuestionFormatterService;
use App\Services\WrongAnswersRecorderService;

class ExamInformationBankController extends Controller
{
    protected MultipleAnswerEvaluatorService $MultipleAnswerEvaluatorService;
    protected ExamQuestionRepositoryInterface $examQuestionRepository;
    protected CorrectionEnrichmentService $CorrectionEnrichmentService;
    public function __construct(ExamQuestionRepositoryInterface $examQuestionRepository, CorrectionEnrichmentService $CorrectionEnrichmentService, MultipleAnswerEvaluatorService $MultipleAnswerEvaluatorService)
    {
        $this->MultipleAnswerEvaluatorService = $MultipleAnswerEvaluatorService;
        $this->CorrectionEnrichmentService = $CorrectionEnrichmentService;
        $this->examQuestionRepository = $examQuestionRepository;
    }

    /**
     * Retrieve random questions from the information bank for a specific subject.
     *
     * Returns a randomized list of questions from the information bank related to the given subject ID.
     *
     * @group Information Bank Exams
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @queryParam subject_id integer required The ID of the subject to fetch questions for. Example: 3
     * @queryParam limit integer Optional number of questions to retrieve (default is 10). Example: 15
     *
     * @response 200 {
     *   "questions": [
     *     {
     *       "id": 101,
     *       "type": "mcq",
     *       "question_text": "Sample information bank question?",
     *       "choices": [
     *         {"id": 1, "answer_text": "Option A"},
     *         {"id": 2, "answer_text": "Option B"}
     *       ]
     *     }
     *   ]
     * }
     *
     * @response 422 {
     *   "message": "The subject_id field is required."
     * }
     */
    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subject_id' => 'required|integer|exists:subjects,id',
            'limit' => 'sometimes|integer|min:1|max:100',
        ]);

        $subjectId = $validated['subject_id'];
        $limit = $validated['limit'] ?? 10;

        $questions = $this->examQuestionRepository->getRandomInformationBankQuestions($subjectId, $limit);

        $formatted = $questions->map(fn($q) => QuestionFormatterService::format($q));

        return response()->json([
            'questions' => $formatted
        ]);
    }
    /**
     * إرسال اختبار بنك المعلومات بعد حله من قبل الطالب.
     *
     * يقوم بمعالجة الإجابات، تصحيحها، تسجيل نتيجة الطالب، وتسجيل الأسئلة التي أخطأ فيها، ثم يرجع التصحيحات المفصلة والنتيجة.
     *
     * @group Information Bank Exams
     * @authenticated
     *
     * @header Authorization string required Example: "Bearer your-access-token"
     *
     * @bodyParam started_at datetime required وقت بدء الاختبار بصيغة تاريخ ووقت. Example: 2025-07-28 14:00:00
     * @bodyParam completed_at datetime required وقت انتهاء الاختبار بصيغة تاريخ ووقت. Example: 2025-07-28 14:30:00
     * @bodyParam duration_seconds integer required مدة الاختبار بالثواني. Example: 1800
     * @bodyParam examable_id integer required رقم الكيان المرتبط بالاختبار (مثل subject أو placement test). Example: 5
     * @bodyParam examable_type string required نوع الكيان المرتبط بالاختبار بصيغة morph. Example: App\Models\Subject
     * @bodyParam answers array required مصفوفة بالإجابات المقدمة من الطالب، كل عنصر يجب أن يحتوي على:
     * - `question_id` (integer): رقم السؤال.
     * - `type` (string): نوع السؤال (مثال: mcq).
     * - `answer_id` أو `student_answer`: حسب نوع السؤال.
     *
     * @response 200 {
     *   "success": true,
     *   "correction": [
     *     {
     *       "question_id": 15,
     *       "type": "mcq",
     *       "is_correct": true,
     *       "answer_id": 42,
     *       "correct_answer_id": 42,
     *       "student_answer": null
     *     },
     *     {
     *       "question_id": 16,
     *       "type": "mcq",
     *       "is_correct": false,
     *       "answer_id": 40,
     *       "correct_answer_id": 41,
     *       "student_answer": null
     *     }
     *   ],
     *   "summary": {
     *     "accuracy_percentage": 80.0,
     *     "correct_count": 40,
     *     "wrong_count": 10,
     *     "total": 50
     *   },
     *   "student_exam_id": 25,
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
        //  dd($correctedAnswers);
        // $evaluate = $this->MultipleAnswerEvaluatorService->evaluate($correctedAnswers);

        //  dd($evaluate);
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
