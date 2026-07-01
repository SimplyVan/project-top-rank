<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class XpHistory extends Model
{
    protected $fillable = [

        'student_profile_id',

        'activity',

        'xp',

    ];

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }
}