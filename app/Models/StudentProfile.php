<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nim',
        'faculty',
        'study_program',
        'entry_year',
        'phone',
        'photo',
        'bio',
        'linkedin',
        'github',
        'website',
        'xp',
        'level',
    ];

    public function getLevelNameAttribute()
{
    if ($this->xp >= 1000) {
        return 'Legend';
    }

    if ($this->xp >= 500) {
        return 'Master';
    }

    if ($this->xp >= 250) {
        return 'Expert';
    }

    if ($this->xp >= 100) {
        return 'Explorer';
    }

    return 'Beginner';
}

public function getLevelIconAttribute()
{
    if ($this->xp >= 1000) {
        return '🔥';
    }

    if ($this->xp >= 500) {
        return '👑';
    }

    if ($this->xp >= 250) {
        return '⭐';
    }

    if ($this->xp >= 100) {
        return '🚀';
    }

    return '🌱';
}

public function getNextLevelXpAttribute()
{
    if ($this->xp < 100) {
        return 100;
    }

    if ($this->xp < 250) {
        return 250;
    }

    if ($this->xp < 500) {
        return 500;
    }

    if ($this->xp < 1000) {
        return 1000;
    }

    return $this->xp;
}

public function getLevelProgressAttribute()
{
    $xp = $this->xp;

    if ($xp < 100) {
        return ($xp / 100) * 100;
    }

    if ($xp < 250) {
        return (($xp - 100) / 150) * 100;
    }

    if ($xp < 500) {
        return (($xp - 250) / 250) * 100;
    }

    if ($xp < 1000) {
        return (($xp - 500) / 500) * 100;
    }

    return 100;
}   

public function user()
{
    return $this->belongsTo(User::class);
}   

    public function skills()
{
    return $this->hasMany(Skill::class);
}

public function xpHistories()
{
    return $this->hasMany(XpHistory::class);
}

public function certificates()
{
    return $this->hasMany(Certificate::class);
}

public function portfolios()
{
    return $this->hasMany(Portfolio::class);
}
}