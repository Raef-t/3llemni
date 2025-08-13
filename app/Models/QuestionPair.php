<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuestionPair extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'left_label',
        'left_media_url',
        'right_label',
        'right_media_url',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
