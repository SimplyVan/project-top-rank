<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [

        'student_profile_id',

        'title',

        'issuer',

        'issue_date',

        'description',

        'certificate_file',

        'status',

        'admin_note',

        'xp',

    ];

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }
}