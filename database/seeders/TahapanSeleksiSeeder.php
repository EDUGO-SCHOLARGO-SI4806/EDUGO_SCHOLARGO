<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Beasiswa;
use App\Models\TahapanSeleksi;

class TahapanSeleksiSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, mulai (hari dari sekarang), selesai, jam mulai, jam selesai, keterangan, deskripsi]
        // Jika di-seed tanggal 9 Des 2026, hasilnya sama persis dengan mockup.
        $template = [
            ['Seleksi Administrasi', 10, 14,   null,    null,    'Verifikasi daring', 'Pemeriksaan kelengkapan dokumen dan kesesuaian persyaratan pendaftaran.'],
            ['Tes Online',           17, null, '09:00', '11:00', null,                'Tes kemampuan dasar dan penalaran.'],
            ['Tes Psikologi',        24, null, '09:00', '12:00', null,                'Asesmen potensi, kepribadian, dan gaya belajar untuk mengenali profil peserta.'],
            ['Wawancara',            31, 33,   null,    null,    'Sesuai undangan',   'Diskusi mengenai motivasi, rencana studi, dan kontribusi.'],
            ['Pengumuman Akhir',     38, null, '15:00', null,    null,                'Pengumuman hasil akhir seleksi beasiswa.'],
        ];

        // withTrashed: beasiswa yang sudah dihapus tetap bisa punya pendaftar
        foreach (Beasiswa::withTrashed()->get() as $beasiswa) {
            foreach ($template as $i => [$nama, $mulai, $selesai, $jamMulai, $jamSelesai, $ket, $desk]) {
                TahapanSeleksi::updateOrCreate(
                    ['beasiswa_id' => $beasiswa->id, 'urutan' => $i + 1],
                    [
                        'nama'            => $nama,
                        'tanggal_mulai'   => today()->addDays($mulai),
                        'tanggal_selesai' => $selesai ? today()->addDays($selesai) : null,
                        'waktu_mulai'     => $jamMulai,
                        'waktu_selesai'   => $jamSelesai,
                        'keterangan'      => $ket,
                        'deskripsi'       => $desk,
                    ]
                );
            }
        }
    }
}