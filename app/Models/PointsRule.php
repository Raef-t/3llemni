<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PointsRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'points',
        'max_per_day',
        'type',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
    public function userPoints()
    {
        return $this->hasMany(UserPoint::class, 'rule_id');
    }
    public function pointsType()
    {
        return $this->belongsTo(PointsType::class, 'points_type_id');
    }
    public function transactions()
    {
        return $this->hasMany(PointsTransaction::class);
    }
}
