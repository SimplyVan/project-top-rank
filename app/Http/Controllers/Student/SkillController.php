<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use App\Models\Certificate;
use App\Models\Portfolio;

class SkillController extends Controller
{
    public function index()
    {
        $profile = auth()->user()->studentProfile;

        $skills = $profile->skills()->latest()->get();

        $certificates = $profile->certificates()->latest()->get();

        return view(
            'student.skills.index',
            compact(
                'skills',
                'certificates'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'category' => 'required',
            'level' => 'required',
            'description' => 'required',
            'proof_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $path = null;

        if ($request->hasFile('proof_file')) {
            $path = $request->file('proof_file')->store('skills', 'public');
        }

        Skill::create([
            'student_profile_id' => auth()->user()->studentProfile->id,
            'name' => $request->name,
            'category' => $request->category,
            'level' => $request->level,
            'description' => $request->description,
            'proof_file' => $path,
            'status' => 'pending',
            'xp' => 0,
        ]);

        return redirect()
            ->route('student.skills')
            ->with('success', 'Skill berhasil diajukan.');
    }
}