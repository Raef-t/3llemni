<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LessonMaterial extends Model
{
    use HasFactory;

    protected $table = 'unit_resources';

    protected $fillable = [
        'subject_id',
        'unit_id',
        'lesson_id',
        'type',
        'title',
        'file_url',
    ];

    protected $casts = [
        'type' => 'string',
    ];

    /** 
     
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
    
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
   
     */
    public function lesson()
    {
        return $this->belongsTo(UnitLesson::class);
    }
}
