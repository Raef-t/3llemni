<?php

namespace App\Services;

use App\Models\StudentExam;
use App\Models\StudentMcqAnswer;
use App\Models\StudentMatchingAnswer;
use App\Models\StudentFillBlankAnswer;
use App\Models\StudentTrueFalseAnswer;

/**
 * Class WrongAnswersRecorderService
 *
 * This service handles the recording of incorrect answers given by students
 * during their exams. It processes different types of questions including:
 * - Fill in the blanks
 * - Matching pairs
 * - Multiple choice questions (MCQ)
 *
 * The service receives an array of correction data and the student's exam ID,
 * then stores only the incorrect answers into their respective tables.
 *
 * Usage:
 *   $service = new WrongAnswersRecorderService();
 *   $service->saveWrongAnswers($correctionDataArray, $studentExamId);
 *
 * The correction data array should be structured with entries for each question,
 * indicating the question type, correctness, and specific answer details.
 *
 * Example correctionData structure:
 * [
 *   [
 *     'type' => 'fill_blank',
 *     'question_id' => 123,
 *     'parts' => [
 *       [
 *         'answer_text' => 'example',
 *         'is_correct' => false
 *       ],
 *       // ...
 *     ],
 *   ],
 *   [
 *     'type' => 'match',
 *     'question_id' => 124,
 *     'left_id' => 10,
 *     'right_id' => 20,
 *     'is_correct' => false,
 *   ],
 *   [
 *     'type' => 'mcq',
 *     'question_id' => 125,
 *     'correct_answer_id' => 5,
 *     'is_correct' => false,
 *   ],
 *   // more questions ...
 * ]
 */
class WrongAnswersRecorderService
{
    /**
     * Save all wrong answers for a student exam.
     *
     * This method delegates saving to specialized handlers for each question type.
     *
     * @param array $correctionData Array of question correction data.
     * @param int $studentExamId The ID of the student exam.
     * @return void
     */
    public function saveWrongAnswers(array $correctionData, int $studentExamId): void
    {
      
        $this->saveWrongFillBlankAnswers($correctionData, $studentExamId);
        $this->saveWrongMatchingAnswers($correctionData, $studentExamId);
        $this->saveWrongMcqAnswers($correctionData, $studentExamId);
        $this->saveWrongTrueFalseAnswers($correctionData, $studentExamId);
    }

    /**
     * Save wrong fill-in-the-blank answers.
     *
     * Iterates over fill_blank type questions and saves each incorrect part.
     *
     * @param array $correctionData
     * @param int $studentExamId
     * @return void
     */
    public function saveWrongFillBlankAnswers(array $correctionData, int $studentExamId): void
    {
          dd($correctionData);
        foreach ($correctionData as $index => $item) {
            if (
                $item['type'] === 'fill_blank' &&
                isset($item['student_answer']) &&
                isset($item['is_correct']) &&
                $item['is_correct'] === false
            ) {
                StudentFillBlankAnswer::create([
                    'student_exam_id' => $studentExamId,
                    'question_id'     => $item['question_id'],
                    'part_index'      => $item['student_answer'], 
                    'answer_text'     => $item['student_answer'],
                    'is_correct'      => false,
                    'answered_at'     => now(),
                ]);
            }
        }
    }


    /**
     * Save wrong matching answers.
     *
     * Saves incorrect pairs matched by the student.
     *
     * @param array $correctionData
     * @param int $studentExamId
     * @return void
     */
    public function saveWrongMatchingAnswers(array $correctionData, int $studentExamId): void
    {
        foreach ($correctionData as $item) {
            if (
                $item['type'] === 'match' &&
                isset($item['left_id'], $item['right_id']) &&
                isset($item['is_correct']) &&
                !$item['is_correct']
            ) {
                StudentMatchingAnswer::create([
                    'student_exam_id'       => $studentExamId,
                    'question_id'           => $item['question_id'],
                    'left_pair_id'          => $item['left_id'],
                    'matched_right_pair_id' => $item['right_id'],
                    'is_correct'            => false,
                    'answered_at'           => now(),
                ]);
            }
        }
    }

    /**
     * Save wrong multiple-choice question (MCQ) answers.
     *
     * Records incorrect MCQ answers selected by the student.
     *
     * @param array $correctionData
     * @param int $studentExamId
     * @return void
     */
    public function saveWrongMcqAnswers(array $correctionData, int $studentExamId): void
    {
        foreach ($correctionData as $item) {
            if (
                $item['type'] === 'mcq' &&
                isset($item['is_correct']) &&
                !$item['is_correct']
            ) {
                StudentMcqAnswer::create([
                    'student_exam_id'     => $studentExamId,
                    'question_id'         => $item['question_id'],
                    'selected_answer_id'  => $item['answer_id'] ?? null,
                    'is_correct'          => false,
                    'answered_at'         => now(),
                ]);
            }
        }
    }
    /**
     * Save wrong true/false answers.
     *
     * Records incorrect true/false answers submitted by the student.
     *
     * Expected data format:
     * [
     *   'type' => 'true_false',
     *   'question_id' => 126,
     *   'answer' => true,
     *   'is_correct' => false,
     * ]
     *
     * @param array $correctionData
     * @param int $studentExamId
     * @return void
     */
    public function saveWrongTrueFalseAnswers(array $correctionData, int $studentExamId): void
    {
        foreach ($correctionData as $item) {
            if (
                $item['type'] === 'true_false' &&
                isset($item['is_correct'], $item['student_answer']) &&
                !$item['is_correct']
            ) {
                StudentTrueFalseAnswer::create([
                    'student_exam_id' => $studentExamId,
                    'question_id'     => $item['question_id'],
                    'answer'          => (bool) $item['student_answer'],
                    'is_correct'      => false,
                    'answered_at'     => now(),
                ]);
            }
        }
    }
}