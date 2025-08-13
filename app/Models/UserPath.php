<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserPath extends Model
{
    use SoftDeletes;

    protected $table = 'user_paths';

    protected $fillable = [
        'user_id',
        'study_path_id',
        'activated_at',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
    ];

    public function studyPath()
    {
        return $this->belongsTo(StudyPath::class, 'path_id');
    }
     
}
