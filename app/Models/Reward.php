<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'points_cost',
        'reward_type',
        'details',
    ];

    protected $casts = [
        'details' => 'array',
        'points_cost' => 'integer',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_rewards')
            ->withPivot('redeemed_at', 'status')
            ->withTimestamps();
    }   
}
