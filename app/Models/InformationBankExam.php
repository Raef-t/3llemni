<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformationBankExam extends Model
{
      use HasFactory;

    protected $fillable = [
        'subject_id',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

   
    public function studentExams()
    {
        return $this->morphMany(StudentExam::class, 'examable');
    }
}
