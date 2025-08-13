<?php

namespace App\Repositories\Eloquent;

use App\Models\SubjectExam;
use App\Repositories\Interfaces\CustomExamQuestionRepositoryInterface;
use Illuminate\Support\Collection;

class EloquentCustomExamQuestionRepository implements CustomExamQuestionRepositoryInterface
{

    /**
 * Retrieve custom exams associated with a specific subject that have linked exam questions.
 *
 * This method returns all SubjectExam records filtered by the given subject ID,
 * only including those exams that have at least one associated exam question.
 * It also includes the count of related exam questions and the sum of their marks.
 *
 * @param int $subjectId The ID of the subject to filter exams by.
 * 
 * @return \Illuminate\Database\Eloquent\Collection Returns a collection of SubjectExam models with
 *         the following additional attributes:
 *         - exam_questions_count: The number of linked exam questions.
 *         - exam_questions_sum_mark: The total sum of marks of all linked exam questions.
 *
 * @group Exams
 *
 * @queryParam subjectId integer required The ID of the subject to filter exams by. Example: 3
 *
 * @response 200 [
 *   {
 *     "id": 1,
 *     "name": "Midterm Exam",
 *     "subject_id": 3,
 *     "exam_questions_count": 20,
 *     "exam_questions_sum_mark": 100
 *   },
 *   {
 *     "id": 2,
 *     "name": "Final Exam",
 *     "subject_id": 3,
 *     "exam_questions_count": 30,
 *     "exam_questions_sum_mark": 150
 *   }
 * ]
 */


    public function getCustomExamsWithQuestionsBySubjectId(int $subjectId): Collection
    {
        return SubjectExam::where('subject_id', $subjectId)
            ->whereHas('examQuestions')
            ->withCount('examQuestions')
            ->withSum('examQuestions', 'mark')
            ->get();
    }

/**
 * Retrieve detailed information of a custom exam along with its related questions and their answers.
 *
 * @param int $examId The ID of the custom exam.
 * @return SubjectExam|null Returns the SubjectExam model with related exam questions and their answers, or null if not found.
 */
public function getCustomExamDetailsWithQuestions(int $examId): ?SubjectExam
{
    $exam = SubjectExam::with('examQuestions.question')
        ->where('id', $examId)
        ->first();

    if (!$exam) {
        return null;
    }

    foreach ($exam->examQuestions as $examQuestion) {
        $question = $examQuestion->question;

        match ($question->type) {
            'mcq'        => $question->loadMissing('mcqChoices'),
            'true_false' => $question->loadMissing('trueFalse'),
            'fill_blank' => $question->loadMissing('fillBlankSegments'),
            'match'      => $question->loadMissing('matchingPairs'),
            'essay'      => $question->loadMissing('essayQuestion'),
            default      => null,
        };
    }

    return $exam;
}

}
