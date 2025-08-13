<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudyPath extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'min_age',
    ];

    protected $casts = [
        'min_age' => 'integer',
    ];




    public function subjects()
    {
        return $this->hasMany(Subject::class, 'path_id');
    }

    public function Userpaths()
    {
        return $this->hasMany(UserPath::class, 'user_id');
    }


    public function users()
    {
        return $this->belongsToMany(User::class, 'user_paths');
    }
    public function SubjectExam()
    {
        return $this->hasMany(SubjectExam::class, 'study_path_id');
    }
}
