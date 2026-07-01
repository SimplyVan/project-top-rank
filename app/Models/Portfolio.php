<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_profile_id',
        'title',
        'description',
        'github',
        'demo',
        'thumbnail',
        'status',
        'admin_note',
        'xp',
    ];

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }
}