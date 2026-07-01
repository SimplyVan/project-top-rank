<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'student_profile_id',
        'name',
        'category',
        'level',
        'description',
        'proof_file',
        'status',
        'admin_note',
        'xp',
    ];

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }
}