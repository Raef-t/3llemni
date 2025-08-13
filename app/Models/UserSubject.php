<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSubject extends Model
{
    protected $table = 'user_subjects';

    protected $fillable = [
        'user_id',
        'subject_id',
    ];

    // علاقة مع المستخدم
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // علاقة مع المادة
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
