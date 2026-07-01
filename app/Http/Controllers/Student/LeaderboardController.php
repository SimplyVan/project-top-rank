<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;

class LeaderboardController extends Controller
{
    public function index()
    {
        $leaderboards = StudentProfile::with('user')
            ->orderByDesc('xp')
            ->get();

        return view(
            'student.leaderboard.index',
            compact('leaderboards')
        );
    }
}