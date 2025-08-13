<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PointsTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'points_rule_id',
        'points',
        'points_type_id',
        'description',
    ];

    protected $casts = [
        'points' => 'integer',
    ];

    // العلاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // العلاقة مع قاعدة النقاط
    public function rule()
    {
        return $this->belongsTo(PointsRule::class, 'points_rule_id');
    }

    // العلاقة مع نوع النقاط
    public function type()
    {
        return $this->belongsTo(PointsType::class, 'points_type_id');
    }
}
