<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TrueFalseQuestion extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'question_id',
        'is_true',
    ];

    protected $casts = [
        'is_true' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
