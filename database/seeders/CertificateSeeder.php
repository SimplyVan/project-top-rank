<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Certificate;
use App\Models\StudentProfile;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        foreach (StudentProfile::all() as $profile) {

            Certificate::create([
                'student_profile_id' => $profile->id,
                'title' => 'Laravel Fundamental',
                'issuer' => 'Dicoding',
                'issue_date' => now()->subMonths(3),
                'description' => 'Belajar Laravel Fundamental.',
                'certificate_file' => null,
                'status' => 'approved',
                'admin_note' => null,
                'xp' => 50,
            ]);

            Certificate::create([
                'student_profile_id' => $profile->id,
                'title' => 'UI/UX Design',
                'issuer' => 'Coursera',
                'issue_date' => now()->subMonth(),
                'description' => 'Belajar UI/UX.',
                'certificate_file' => null,
                'status' => 'pending',
                'admin_note' => null,
                'xp' => 0,
            ]);
        }
    }
}