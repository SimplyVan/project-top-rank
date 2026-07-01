<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        return view('student.profile');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'faculty' => 'required|string|max:255',
            'study_program' => 'required|string|max:255',
            'entry_year' => 'required|digits:4',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
        ]);

        $user = auth()->user();

        $user->update([
            'name' => $request->name,
        ]);

        $user->profile()->update([
            'faculty' => $request->faculty,
            'study_program' => $request->study_program,
            'entry_year' => $request->entry_year,
            'phone' => $request->phone,
            'bio' => $request->bio,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}