<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentProfile;
use App\Models\XpHistory;

class XpSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = StudentProfile::all();

        // XP tiap mahasiswa agar leaderboard terlihat
        $xpList = [
            750,
            620,
            540,
            430,
            280,
        ];

        foreach ($profiles as $index => $profile) {

            $xp = $xpList[$index] ?? rand(200, 500);

            // Update total XP & level
            $profile->update([
                'xp' => $xp,
                'level' => floor($xp / 100) + 1,
            ]);

            // Simpan riwayat XP
            XpHistory::create([
                'student_profile_id' => $profile->id,
                'activity' => 'Initial XP Seeder',
                'xp' => $xp,
            ]);
        }
    }
}