<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_exam_id',
        'question_id',
        'mark',
        'order',
    ];

    public function subjectExam()
    {
        return $this->belongsTo(SubjectExam::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
