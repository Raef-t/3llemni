<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomExamQuestionController;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\ExamInformationBankController;
use App\Http\Controllers\Api\LessonBrowserController;
use App\Http\Controllers\Api\SubjectExamController;
use App\Http\Controllers\Api\StudyPathController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\UnitExamController;
use App\Services\ExamCorrectorService;
use App\Services\MultipleAnswerEvaluatorService;




//////////////

/////////////////////////////////
Route::get('/test-correction', function () {
    $answers = collect([
        [
            'question_id' => 7,
            'type' => 'mcq',
            'answer_id' => [7, 5]
        ],
        ['question_id' => 10, 'type' => 'mcq', 'answer_id' => 13],
        ['question_id' => 12, 'type' => 'mcq', 'answer_id' => 18],
        ['question_id' => 6,  'type' => 'true_false', 'answer_id' => 1, 'student_answer' => true],
        ['question_id' => 6,  'type' => 'true_false', 'answer_id' => 1, 'student_answer' => false],
        ['question_id' => 6,  'type' => 'true_false', 'answer_id' => 7, 'student_answer' => false],
        [
            'question_id' => 3,
            'type' => 'fill_blank',
            'answer_id' => 2,
            'student_answer' => 'اثنان'
        ],
        ['question_id' =>  10, 'type' =>  'match', 'left_id' => 11, 'right_id' =>  11],
        ['question_id' =>  10, 'type' =>  'match', 'left_id' => 11, 'right_id' =>  14],
        [
            'type' => 'essay',
            'question_id' => 3,
            'answer_id' => 1,
            'student_answer' => 'لأنه ينام متاخرا'
        ]
        // ['question_id' => 3, 'type' => 'fill_blank', 'text' => 'مثال']
    ]);

    $service = new ExamCorrectorService();
    return response()->json($service->correct($answers));
});
///////////////////////
Route::get('/test-multiple-answer', function () {

    // البيانات الوهمية التي سترسلها إلى الخدمة
    $answers = [

        [
            "is_correct" => true,
            "correct_answer_id" => 5,
            "question_id" => 7,
            "answer_id" => 5,
            "type" => "mcq",
            "student_answer" => null,

        ],
        [
            "is_correct" => false,
            "correct_answer_id" => 6,
            "question_id" => 7,
            "answer_id" => 7,
            "type" => "mcq",
            "student_answer" => null,

        ],
        ['question_id' => 12, 'type' => 'mcq', 'is_correct' => true],
        ['question_id' => 5,  'type' => 'mcq', 'is_correct' => false],
        ['question_id' => 14, 'type' => 'essay', 'is_correct' => true],
        ['question_id' => 3,  'type' => 'fill_blank', 'is_correct' => true],
        ['question_id' => 3,  'type' => 'fill_blank', 'is_correct' => false],
        ['question_id' => 3,  'type' => 'fill_blank', 'is_correct' => false],
        ['question_id' => 3,  'type' => 'fillص_blank', 'is_correct' => false],
        ['question_id' => 140, 'type' => 'essay', 'is_correct' => true],
        ['question_id' => 8,  'type' => 'true_false', 'is_correct' => false],
        ['question_id' => 20,  'type' => 'match', 'is_correct' => true],
    ];

    // انشاء نسخة من الخدمة
    $service = new MultipleAnswerEvaluatorService();

    // استدعاء الدالة evaluate مع البيانات
    $result = $service->evaluate($answers);

    // إرجاع النتيجة كـ JSON للعرض في المتصفح
    return response()->json($result);
});



////////////////
Route::get('/test-score-real', function () {
    $examId = 1;  // المعرف حسب بياناتك 

    $corrections = [
        ['question_id' => 12, 'type' => 'mcq', 'is_correct' => true],
        ['question_id' => 5,  'type' => 'mcq', 'is_correct' => false],
        ['question_id' => 14, 'type' => 'essay', 'is_correct' => true],
        ['question_id' => 3,  'type' => 'fill_blank', 'is_correct' => true],
        ['question_id' => 3,  'type' => 'fill_blank', 'is_correct' => false],
        ['question_id' => 3,  'type' => 'fill_blank', 'is_correct' => false],
        ['question_id' => 3,  'type' => 'fillص_blank', 'is_correct' => false],
        ['question_id' => 140, 'type' => 'essay', 'is_correct' => true],
        ['question_id' => 8,  'type' => 'true_false', 'is_correct' => false],
        ['question_id' => 20,  'type' => 'match', 'is_correct' => true],
    ];

    $service = app(\App\Services\CustomExamQuestionService::class);
    $score = $service->calculateScore($corrections, $examId);

    return response()->json([
        'success' => true,
        'calculated_score' => $score,
    ]);
});



//////////////
Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/verify-code', [AuthController::class, 'verifyCode']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/password/forgot', [AuthController::class, 'forgot']);
    Route::post('/password/reset', [AuthController::class, 'reset']);
    Route::post('/password/resend', [AuthController::class, 'resendVerificationCode']);
});


Route::get('/welcome-text', function () {
    return response()->json(['message' => 'Welcome from API']);
});


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    // Route::post('/logout', [AuthController::class, 'logout']);


    Route::post('/change-password', [AuthController::class, 'changepassword']);


    // Route::get('/profile', [AuthController::class, 'profile']);

    Route::get('/paths', [StudyPathController::class, 'index']);

    Route::get('/study-paths', [StudyPathController::class, 'listStudyPathsByType']);

    Route::post('/select-path-sub', [StudyPathController::class, 'select']);
    //subjects
    Route::post('study-paths/subjects', [SubjectController::class, 'listByPath']);

    Route::post('subjects/select', [SubjectController::class, 'selectSubject']);


    Route::get('/subjects/active-exam', [SubjectExamController::class, 'getActiveExam'])->name('api.SubjectExam');
    Route::get('/exam/start', [ExamController::class, 'start']);
    Route::post('/exam/done', [ExamController::class, 'submit']);

    Route::post('information-bank/start', [ExamInformationBankController::class, 'start'])->name('api.question-bank');
    Route::post('information-bank/done', [ExamInformationBankController::class, 'submit']);


    Route::get('/units', [LessonBrowserController::class, 'getUnits']);

    Route::get('/lessons/{unitId}', [LessonBrowserController::class, 'getLessons']);
    Route::get('/lesson-content/{lessonId}', [LessonBrowserController::class, 'getLessonContent']);


    Route::get('unit-exam/start', [UnitExamController::class, 'start']);
    Route::post('unit-exam/done', [UnitExamController::class, 'submit']);


    Route::get('/questions/lesson/{lessonId}', [UnitExamController::class, 'getByLesson']);

    Route::get('/custom-exams', [CustomExamQuestionController::class, 'listCustomExamsSummaryBySubject']);
    Route::get('/custom-exams/{examId}', [CustomExamQuestionController::class, 'getCustomExamDetails']);
    Route::post('/custom-exam/done', [CustomExamQuestionController::class, 'submit']);


    Route::get('/subjects/{subjectId}/lessons', fn() => response()->json(['lessons' => 'قائمة دروس المادة']))->name('api.study.materials');
});
