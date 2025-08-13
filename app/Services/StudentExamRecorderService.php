<?php
namespace App\Services;

use App\Http\Requests\StoreStudentExamRequest;
use App\Models\StudentExam;
use App\Models\User;
use App\Services\WrongAnswersRecorderService;
use Illuminate\Support\Collection;

class StudentExamRecorderService
{
    

    public function store(array $report, User $user, StoreStudentExamRequest $request): StudentExam
{
    return StudentExam::create([
        'user_id' => $user->id,
        'started_at' => $request->input('started_at'),
        'completed_at' => $request->input('completed_at'),
        'examable_id' => $request->input('examable_id'),
        'examable_type' => $request->input('examable_type'),
        'duration_seconds' => $request->input('duration_seconds'),
        'score' => $report['percentage'],
        'passed' => $report['percentage'] >= $report['pass_score'],
        'status' => $request['status'] ?? 'completed',
    ]);
}

}
