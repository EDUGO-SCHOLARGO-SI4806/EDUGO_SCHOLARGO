<?php

namespace Database\Seeders;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentProfileDemoSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', User::ROLE_STUDENT)->orderBy('id')->get();

        foreach ($students as $i => $student) {
            StudentProfile::updateOrCreate(
                ['user_id' => $student->id],
                [
                    'ipk'           => round(3.2 + ($i % 8) * 0.1, 2),
                    'semester'      => 3 + ($i % 6),
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Universitas Telkom',
                    'nim'           => '1020224'.str_pad((string) ($i + 1), 5, '0', STR_PAD_LEFT),
                    'jenjang'       => 'S1',
                    'phone'         => '08123'.str_pad((string) ($i + 1), 6, '0', STR_PAD_LEFT),
                    'tanggal_lahir' => '2003-05-'.str_pad((string) (($i % 28) + 1), 2, '0', STR_PAD_LEFT),
                    'alamat'        => 'Bandung, Jawa Barat',
                ]
            );
        }
    }
}