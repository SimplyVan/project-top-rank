<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\StudentProfile;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = auth()->user()->studentProfile;

        $totalXp = $profile->xp;

        $approved = Skill::where('student_profile_id', $profile->id)
            ->where('status', 'approved')
            ->count();

        $pending = Skill::where('student_profile_id', $profile->id)
            ->where('status', 'pending')
            ->count();

        $rejected = Skill::where('student_profile_id', $profile->id)
            ->where('status', 'rejected')
            ->count();

        $rank = StudentProfile::where('xp', '>', $profile->xp)->count() + 1;

        $leaderboards = StudentProfile::with('user')
            ->orderByDesc('xp')
            ->take(5)
            ->get();

        $recentSkills = Skill::where('student_profile_id', $profile->id)
            ->latest()
            ->take(5)
            ->get();

        return view(
            'student.dashboard',
            compact(
                'profile',
                'totalXp',
                'approved',
                'pending',
                'rejected',
                'rank',
                'leaderboards',
                'recentSkills'
            )
        );
    }
}