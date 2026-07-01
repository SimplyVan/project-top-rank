<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [

            [
                'name' => 'Mahasiswa Demo',
                'email' => 'student1@talenthub.com',
                'nim' => '231234001',
                'faculty' => 'Fakultas Ilmu Komputer',
                'study_program' => 'Informatika',
                'entry_year' => 2023,
            ],

            [
                'name' => 'Budi Santoso',
                'email' => 'student2@talenthub.com',
                'nim' => '231234002',
                'faculty' => 'Fakultas Ilmu Komputer',
                'study_program' => 'Sistem Informasi',
                'entry_year' => 2023,
            ],

            [
                'name' => 'Siti Aisyah',
                'email' => 'student3@talenthub.com',
                'nim' => '231234003',
                'faculty' => 'Fakultas Teknik',
                'study_program' => 'Teknik Informatika',
                'entry_year' => 2022,
            ],

            [
                'name' => 'Andi Pratama',
                'email' => 'student4@talenthub.com',
                'nim' => '231234004',
                'faculty' => 'Fakultas Ekonomi',
                'study_program' => 'Manajemen',
                'entry_year' => 2021,
            ],

            [
                'name' => 'Dewi Lestari',
                'email' => 'student5@talenthub.com',
                'nim' => '231234005',
                'faculty' => 'Fakultas Ilmu Komputer',
                'study_program' => 'Informatika',
                'entry_year' => 2024,
            ],

        ];

        foreach ($students as $student) {

            $user = User::updateOrCreate(
                [
                    'email' => $student['email'],
                ],
                [
                    'name' => $student['name'],
                    'password' => Hash::make('student123'),
                    'role' => 'student',
                ]
            );

            StudentProfile::updateOrCreate(
                [
                    'user_id' => $user->id,
                ],
                [
                    'nim' => $student['nim'],
                    'faculty' => $student['faculty'],
                    'study_program' => $student['study_program'],
                    'entry_year' => $student['entry_year'],
                    'xp' => 0,
                    'level' => 1,
                ]
            );
        }
    }
}