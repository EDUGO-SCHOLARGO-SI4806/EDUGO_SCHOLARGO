<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class PendaftaranSeeder extends Seeder
{
    public function run(): void
    {
        // [email mahasiswa, nama beasiswa, status, berapa hari lalu mengajukan]
        $data = [
            ['budi@mahasiswa.test',  'Beasiswa Global Leaders 2026',  'menunggu_verifikasi', 1],
            ['budi@mahasiswa.test',  'Beasiswa Cendekia Nusantara',   'menunggu_verifikasi', 2],
            ['budi@mahasiswa.test',  'Future Innovators Scholarship', 'menunggu_verifikasi', 3],
            ['budi@mahasiswa.test',  'Beasiswa Pendidikan Merdeka',   'dalam_seleksi',       4],
            ['budi@mahasiswa.test',  'Beasiswa Green Generation',     'dalam_seleksi',       5],
            ['budi@mahasiswa.test',  'Beasiswa Talenta Digital',      'dalam_seleksi',       6],
            ['citra@mahasiswa.test', 'Beasiswa Talenta Digital',      'dalam_seleksi',       2],
        ];

        foreach ($data as [$email, $namaBeasiswa, $status, $hari]) {
            $user = User::where('email', $email)->first();
            $beasiswa = Beasiswa::where('nama', $namaBeasiswa)->first();

            if (! $user || ! $beasiswa || ! Scholarship::whereKey($beasiswa->id)->exists()) {
                continue; // lewati kalau seeder akun/beasiswa belum dijalankan
            }

            $applicationStatus = $status === 'dalam_seleksi'
                ? ScholarshipApplication::STATUS_VERIFIED
                : ScholarshipApplication::STATUS_SUBMITTED;

            $tanggalPengajuan = now()->subDays($hari);

            // Disimpan lewat scholarship_applications (sumber utama); model event otomatis menyinkronkan ke pendaftarans.
            ScholarshipApplication::updateOrCreate(
                ['user_id' => $user->id, 'scholarship_id' => $beasiswa->id],
                [
                    'registration_code' => sprintf('REG-%03d-%03d', $beasiswa->id, $user->id),
                    'status'            => $applicationStatus,
                    'motivation'        => "Saya berkomitmen mengikuti program {$beasiswa->nama}.",
                    'submitted_at'      => $tanggalPengajuan,
                    'verified_at'       => $applicationStatus === ScholarshipApplication::STATUS_VERIFIED
                        ? $tanggalPengajuan
                        : null,
                ]
            );
        }
    }
}