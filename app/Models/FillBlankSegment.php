<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FillBlankSegment extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'part_index',
        'text',
        'is_blank',
        'correct_answer',
    ];

    protected $casts = [
        'part_index' => 'integer',
        'is_blank' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
