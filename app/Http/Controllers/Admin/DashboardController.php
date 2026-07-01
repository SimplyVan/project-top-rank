<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\StudentProfile;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = StudentProfile::count();

        $pendingSkills = Skill::where('status', 'pending')->count();

        $approvedSkills = Skill::where('status', 'approved')->count();

        $totalXp = StudentProfile::sum('xp');

        $latestSkills = Skill::with('studentProfile.user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'pendingSkills',
            'approvedSkills',
            'totalXp',
            'latestSkills'
        ));
    }
}