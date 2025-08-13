<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_lessons_id',
        'type',
        'question_text',
        'media_type',
        'media_url',
        'source_type',
        'allows_multiple_answers',
    ];

    protected $casts = [
        'type' => 'string',
        'media_type' => 'string',
        'source_type' => 'string',
         'allows_multiple_answers' => 'boolean',
    ];


    public function lesson()
    {
        return $this->belongsTo(UnitLesson::class, 'unit_lessons_id');
    }
    public function options()
    {
        return $this->hasMany(QuestionOption::class, 'question_id');
    }
    public function mcqChoices()
    {
        return $this->hasMany(McqChoice::class, 'question_id');
    }
    public function trueFalse()
    {
        return $this->hasOne(TrueFalseQuestion::class, 'question_id');
    }
    public function matchingPairs()
    {
        return $this->hasMany(MatchingPair::class, 'question_id');
    }
    public function fillBlankSegments()
    {
        return $this->hasMany(FillBlankSegment::class, 'question_id');
    }
    public function essayQuestion()
    {
        return $this->hasOne(EssayQuestion::class, 'question_id');
    }
    public function pairs()
    {
        return $this->hasMany(QuestionPair::class);
    }
    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class, 'question_id');
    }
}
