<?php

namespace Database\Seeders;

use App\Models\HasilTahapan;
use App\Models\Pendaftaran;
use Illuminate\Database\Seeder;

class HasilTahapanSeeder extends Seeder
{
    public function run(): void
    {
        // [urutan tahapan][status] => catatan untuk mahasiswa
        $catatan = [
            1 => [
                'lolos'           => 'Selamat! Berkas pendaftaranmu telah memenuhi persyaratan seleksi.',
                'sedang_diproses' => 'Berkas pendaftaranmu sedang diperiksa oleh tim seleksi.',
            ],
            2 => [
                'sedang_diproses' => 'Jawaban tes online kamu sedang ditinjau oleh tim seleksi.',
                'akan_datang'     => 'Tes online belum dimulai. Pantau pembaruan status di halaman ini.',
            ],
            3 => ['akan_datang' => 'Tahapan tes psikologi belum dimulai. Pantau pembaruan status di halaman ini.'],
            4 => ['akan_datang' => 'Hasil wawancara belum tersedia. Informasi akan diperbarui setelah proses penilaian.'],
            5 => ['akan_datang' => 'Hasil akhir beasiswa akan ditampilkan setelah seluruh tahapan seleksi selesai.'],
        ];

        foreach (Pendaftaran::with('beasiswa.tahapanSeleksi')->get() as $p) {
            if (! $p->beasiswa) {
                continue;
            }

            // dalam_seleksi: tahap 1 sudah lolos, tahap 2 sedang diproses
            // menunggu_verifikasi: tahap 1 sedang diproses
            $jumlahLolos = $p->status === 'dalam_seleksi' ? 1 : 0;

            foreach ($p->beasiswa->tahapanSeleksi as $t) {
                if ($t->urutan <= $jumlahLolos) {
                    $status = 'lolos';
                } elseif ($t->urutan == $jumlahLolos + 1) {
                    $status = 'sedang_diproses';
                } else {
                    $status = 'akan_datang';
                }

                HasilTahapan::updateOrCreate(
                    ['pendaftaran_id' => $p->id, 'tahapan_seleksi_id' => $t->id],
                    ['status' => $status, 'catatan' => $catatan[$t->urutan][$status] ?? null]
                );
            }
        }
    }
}