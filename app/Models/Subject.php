<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subject extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'path_id',
        'version',
    ];

    protected $casts = [
        'version' => 'integer',
    ];

    public function studyPath()
    {
        return $this->belongsTo(StudyPath::class, 'path_id');
    }
    public function units()
    {
        return $this->hasMany(Unit::class, 'subject_id');
    }
    public function lessonMaterials()
    {
        return $this->hasMany(LessonMaterial::class, 'subject_id');
    }
    public function SubjectExam()
    {
        return $this->hasMany(SubjectExam::class, 'subject_id');
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_subjects');
    }
}
