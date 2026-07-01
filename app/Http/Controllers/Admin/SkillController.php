<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\XpHistory;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /**
     * Daftar semua pengajuan skill
     */
    public function index()
    {
        $skills = Skill::with('studentProfile.user')
            ->latest()
            ->get();

        return view('admin.skills.index', compact('skills'));
    }

    /**
     * Approve / Reject Skill
     */
    public function verify(Request $request, Skill $skill)
    {
        $request->validate([
            'xp' => 'required|integer|min:0',
            'admin_note' => 'nullable|string|max:1000',
            'action' => 'required|in:approve,reject',
        ]);

        if ($request->action === 'approve') {
            $skill->update([
                'status' => 'approved',
                'xp' => $request->xp,
                'admin_note' => $request->admin_note,
            ]);

            $profile = $skill->studentProfile;
            $profile->increment('xp', $request->xp);

            if (class_exists(\App\Models\XpHistory::class)) {
                XpHistory::create([
                    'student_profile_id' => $profile->id,
                    'activity' => 'Skill : '.$skill->name,
                    'xp' => $request->xp,
                ]);
            }

            return redirect()
                ->route('admin.skills')
                ->with('success', 'Skill berhasil disetujui.');
        }

        $skill->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note,
        ]);

        return redirect()
            ->route('admin.skills')
            ->with('success', 'Skill berhasil ditolak.');
    }
}