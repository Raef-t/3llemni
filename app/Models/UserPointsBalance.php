<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserPointsBalance extends Model
{
    use HasFactory;

    protected $table = 'user_points_balance'; // لأن الاسم لا يتبع صيغة الجمع الافتراضية

    protected $fillable = [
        'user_id',
        'points_type_id',
        'points_balance',
    ];

    protected $casts = [
        'points_balance' => 'decimal:2',
    ];

   
    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function type()
    {
        return $this->belongsTo(PointsType::class, 'points_type_id');
    }
}
