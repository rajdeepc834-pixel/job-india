<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// ✅ ADD THESE
use App\Models\Resume;
use App\Models\Application;
use App\Models\Job;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
    ];
   
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS (🔥 IMPORTANT)
    |--------------------------------------------------------------------------
    */

    // ✅ ONE resume per user
    public function resume()
    {
        return $this->hasOne(Resume::class);
    }

    // ✅ user applied jobs
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    // ✅ recruiter posted jobs
    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
}