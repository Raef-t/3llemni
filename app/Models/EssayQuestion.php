<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EssayQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'sample_answer',
        'max_score',
    ];

    protected $casts = [
        'max_score' => 'integer',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
