<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UnitTest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'unit_id',
        'title',
        'passing_score',
        'duration_minutes',
        'question_count',
        'randomize_questions',
        'randomize_answers',
        'show_score_immediately',
        'allow_review',
        'max_attempts',
        'available_from',
        'available_to',
        'published',
    ];

    protected $casts = [
        'randomize_questions' => 'boolean',
        'randomize_answers' => 'boolean',
        'show_score_immediately' => 'boolean',
        'allow_review' => 'boolean',
        'published' => 'boolean',
        'available_from' => 'datetime',
        'available_to' => 'datetime',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function studentExams()
    {
        return $this->morphMany(StudentExam::class, 'examable');
    }
}
