<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;
use App\Models\StudentProfile;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        foreach (StudentProfile::all() as $profile) {

            Portfolio::create([
                'student_profile_id' => $profile->id,
                'title' => 'Website E-Commerce',
                'description' => 'Website toko online menggunakan Laravel.',
                'github' => 'https://github.com/example/ecommerce',
                'demo' => 'https://demo-ecommerce.test',
                'thumbnail' => null,
                'status' => 'approved',
                'admin_note' => null,
                'xp' => 70,
            ]);

            Portfolio::create([
                'student_profile_id' => $profile->id,
                'title' => 'Aplikasi Kasir',
                'description' => 'Aplikasi POS berbasis Laravel.',
                'github' => 'https://github.com/example/pos',
                'demo' => null,
                'thumbnail' => null,
                'status' => 'pending',
                'admin_note' => null,
                'xp' => 0,
            ]);
        }
    }
}