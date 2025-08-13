<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\Access\Authorizable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes, Authorizable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'surname',
        'email',
        'phone',
        'password',
        'age',
        'avatar',
        'identity_file',
        'role',
        'verified_at',
        'last_login_at',
        'referred_by',
        'platform_type',
        'fcm_id',
        'registration',
        'type',
        'verification_code',
        'country_code',
        'birth_date',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    /**
     * المستخدمون الذين تمت إحالتهم من هذا المستخدم.
     */
    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }





    public function Userpaths()
    {
        return $this->hasMany(UserPath::class, 'user_id');
    }
    public function studentExams()
    {
        return $this->hasMany(StudentExam::class, 'user_id');
    }
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    public function points()
    {
        return $this->hasMany(UserPoint::class);
    }
    // جميع الاشتراكات التي يملكها المستخدم
    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
    public function rewards()
    {
        return $this->belongsToMany(Reward::class, 'user_rewards')
            ->withPivot('redeemed_at', 'status')
            ->withTimestamps();
    }
    public function pointsTransactions()
    {
        return $this->hasMany(PointsTransaction::class);
    }
    public function pointsBalances()
    {
        return $this->hasMany(UserPointsBalance::class);
    }


    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'user_subjects');
    }

    public function userSubjects()
    {
        return $this->hasMany(UserSubject::class);
    }
}
