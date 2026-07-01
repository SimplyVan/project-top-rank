<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;
use App\Models\StudentProfile;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        foreach (StudentProfile::all() as $profile) {

            Skill::create([
                'student_profile_id' => $profile->id,
                'name' => 'Laravel',
                'category' => 'Programming',
                'level' => 'Advanced',
                'description' => 'Mampu membangun aplikasi Laravel.',
                'proof_file' => null,
                'status' => 'approved',
                'admin_note' => null,
                'xp' => 40,
            ]);

            Skill::create([
                'student_profile_id' => $profile->id,
                'name' => 'UI/UX Design',
                'category' => 'Design',
                'level' => 'Intermediate',
                'description' => 'Menggunakan Figma.',
                'proof_file' => null,
                'status' => 'pending',
                'admin_note' => null,
                'xp' => 0,
            ]);
        }
    }
}