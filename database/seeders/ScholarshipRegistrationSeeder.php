<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use App\Models\ScholarshipRegistration;
use App\Models\User;
use Illuminate\Database\Seeder;

class ScholarshipRegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', User::ROLE_STUDENT)->orderBy('id')->get();
        $beasiswas = Beasiswa::orderBy('id')->take(5)->get();

        if ($students->isEmpty() || $beasiswas->isEmpty()) {
            $this->command?->warn('Mahasiswa atau beasiswa belum ada. Jalankan seeder akun dan BeasiswaSeeder dulu.');

            return;
        }

        $statuses = ['diterima', 'diproses', 'draft', 'ditolak', 'diproses', 'diterima', 'diproses', 'ditolak'];

        foreach ($students as $si => $student) {
            foreach ($beasiswas as $bi => $beasiswa) {
                // Lewati sebagian pasangan agar datanya tidak seragam
                if (($si * 3 + $bi) % 3 === 2) {
                    continue;
                }

                $status = $statuses[($si * 3 + $bi * 2) % 8];
                $date = now()->subDays(($si * 7 + $bi * 11) % 150 + 1);

                $reg = ScholarshipRegistration::firstOrNew([
                    'user_id'     => $student->id,
                    'beasiswa_id' => $beasiswa->id,
                ]);
                $reg->status = $status;
                $reg->submitted_at = $status === 'draft' ? null : $date;
                $reg->created_at = $date;
                $reg->updated_at = $date;
                $reg->save();
            }
        }
    }
}