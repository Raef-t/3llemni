<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentWrongMcqWithMultipleAnswer extends Model
{
    use HasFactory;

    protected $table = 'student_wrong_mcq_with_multiple_answers';

    protected $fillable = [
        'student_exam_id',
        'question_id',
        'chosen_answer_ids',
        'answered_at',
    ];

    protected $casts = [
        'chosen_answer_ids' => 'array',
        'answered_at' => 'datetime',
    ];

   
    public function studentExam()
    {
        return $this->belongsTo(StudentExam::class);
    }

    // العلاقة مع جدول questions
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
