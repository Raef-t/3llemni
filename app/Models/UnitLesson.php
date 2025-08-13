<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UnitLesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'unit_id',
        'title',
        'description',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
    public function resources()
    {
        return $this->hasMany(LessonMaterial::class, 'lesson_id');
    }
    public function questions()
    {
        return $this->hasMany(Question::class, 'unit_lessons_id');
    }
}
