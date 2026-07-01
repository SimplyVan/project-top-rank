<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\StudentProfile;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Certificate;
use App\Models\Portfolio;
use App\Models\RewardClaim;
use App\Models\XpHistory;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Relasi ke profil mahasiswa
     */
    public function profile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function rewardClaims()
    {
        return $this->hasMany(RewardClaim::class);
    }

    public function xpHistories()
    {
        return $this->hasMany(XpHistory::class);
    }

    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }
}