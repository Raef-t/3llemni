<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Unit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'subject_id',
        'title',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    public function lessons()
    {
        return $this->hasMany(UnitLesson::class, 'unit_id');
    }
    public function tests()
    {
        return $this->hasMany(UnitTest::class, 'unit_id');
    }
       public function lessonMaterials()
    {
        return $this->hasMany(LessonMaterial::class, 'subject_id');
    }
}
