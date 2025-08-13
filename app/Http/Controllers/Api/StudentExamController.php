<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentExamRequest;
use App\Http\Requests\SubmitExamRequest;
use App\Models\StudentExam;
use App\Services\ExamCorrectorService;
use App\Services\ExamResultSummaryService;
use App\Services\WrongAnswersRecorderService;

// class StudentExamController extends Controller
// {
//     public function submit(StoreStudentExamRequest $request)
//     {
//         $user = $request->user();

//         $answers = collect($request->input('answers'));

//         $corrector = new ExamCorrectorService();
//         $correctedAnswers = $corrector->correct($answers);

//         $summaryService = new ExamResultSummaryService();
//         $summary = $summaryService->summarize($correctedAnswers);
//         // dd($request->all());

//         if (!$request->examable_id || !$request->examable_type) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'examable_id and examable_type are required',
//             ], 422);
//         }




//         $studentExam = StudentExam::create([
//             'user_id' => $user->id,
//             'started_at' => $request->started_at,
//             'completed_at' => $request->completed_at,
//             'examable_id' => $request->examable_id,
//             'examable_type' => $request->examable_type,

//             'duration_seconds' => $request->duration_seconds,
//             'score' => $summary['accuracy_percentage'],
//             'passed' => $summary['accuracy_percentage'] >= 50,
//             'status' => 'completed',
//         ]);
//         $wrongAnswersRecorder = new WrongAnswersRecorderService();
//         $wrongAnswersRecorder->saveWrongAnswers( $correctedAnswers, $studentExam->id);

//         return response()->json([
//             'success' => true,
//             'summary' => $summary,
//             'student_exam_id' => $studentExam->id,
//             'passed' => $summary['accuracy_percentage'] >= 50,
//         ]);
//     }
// }
