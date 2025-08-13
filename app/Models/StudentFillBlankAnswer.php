<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentFillBlankAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_exam_id',
        'question_id',
        'part_index',
        'answer_text',
        'is_correct',
        'answered_at',
    ];

    protected $casts = [
        'part_index' => 'integer',
        'is_correct' => 'boolean',
        'answered_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(StudentExam::class, 'student_exam_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
