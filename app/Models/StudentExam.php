<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentExam extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'unit_test_id',
        'started_at',
        'completed_at',
        'duration_seconds',
        'score',
        'passed',
        'status',
        'examable_id',  
        'examable_type',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'duration_seconds' => 'integer',
        'score' => 'decimal:2',
        'passed' => 'boolean',
        'status' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // public function unitTest()
    // {
    //     return $this->belongsTo(UnitTest::class, 'unit_test_id');
    // }
    public function mcqAnswers()
    {
        return $this->hasMany(StudentMcqAnswer::class, 'student_exam_id');
    }
    public function trueFalseAnswers()
    {
        return $this->hasMany(StudentTrueFalseAnswer::class, 'student_exam_id');
    }
    public function matchingAnswers()
    {
        return $this->hasMany(StudentMatchingAnswer::class, 'student_exam_id');
    }
    public function fillBlankAnswers()
    {
        return $this->hasMany(StudentFillBlankAnswer::class, 'student_exam_id');
    }
    public function essayAnswers()
    {
        return $this->hasMany(StudentEssayAnswer::class, 'student_exam_id');
    }
    public function examable()
    {
        return $this->morphTo();
    }
}
