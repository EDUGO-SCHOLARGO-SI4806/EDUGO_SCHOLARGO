<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use App\Models\Pendaftaran;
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

            if (! $user || ! $beasiswa) {
                continue; // lewati kalau seeder akun/beasiswa belum dijalankan
            }

            Pendaftaran::updateOrCreate(
                ['user_id' => $user->id, 'beasiswa_id' => $beasiswa->id],
                ['status' => $status, 'tanggal_pengajuan' => now()->subDays($hari)]
            );
        }
    }
}