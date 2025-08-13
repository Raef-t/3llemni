<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentEssayAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_exam_id',
        'question_id',
        'answer_text',
        'score',
        'reviewed',
        'reviewed_at',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'reviewed' => 'boolean',
        'reviewed_at' => 'datetime',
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
