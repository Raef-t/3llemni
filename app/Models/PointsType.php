<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointsType extends Model
{
    use HasFactory;

    protected $table = 'points_types';

    // الحقول القابلة للملء الجماعي
    protected $fillable = [
        'code',
        'name',
        'description',
    ];


    public function pointsRules()
    {
        return $this->hasMany(PointsRule::class, 'points_type_id');
    }
    public function transactions()
    {
        return $this->hasMany(PointsTransaction::class);
    }
    public function userBalances()
    {
        return $this->hasMany(UserPointsBalance::class);
    }
}
