<?php

namespace Database\Seeders;

use App\Models\Fr09Beasiswa;
use App\Models\DokumenPendaftaran;
use App\Models\Fr09Pendaftaran as Pendaftaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Data contoh untuk mencoba FR-09 Upload Dokumen Persyaratan.
 *
 * Akun (password semuanya: password)
 *   - mahasiswa@scholargo.test  -> punya 2 pendaftaran (draft & perlu revisi)
 *   - mahasiswa2@scholargo.test -> mahasiswa lain (untuk cek hak akses)
 *   - admin@scholargo.test      -> admin (bisa melihat dokumen pendaftar)
 */
class Fr09DemoSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = User::updateOrCreate(
            ['email' => 'mahasiswa@scholargo.test'],
            ['name' => 'Salsabila Mahasiswa', 'password' => 'password', 'role' => User::ROLE_STUDENT],
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa2@scholargo.test'],
            ['name' => 'Mahasiswa Lain', 'password' => 'password', 'role' => User::ROLE_STUDENT],
        );

        User::updateOrCreate(
            ['email' => 'admin@scholargo.test'],
            ['name' => 'Admin ScholarGo', 'password' => 'password', 'role' => User::ROLE_ADMIN],
        );

        // --- Beasiswa 1: pendaftaran masih draft -------------------------
        $prestasi = Fr09Beasiswa::create([
            'nama' => 'Beasiswa Prestasi Nusantara 2027',
            'penyelenggara' => 'Yayasan Cendekia Nusantara',
            'jenjang' => 'S1',
            'deskripsi' => 'Beasiswa biaya kuliah penuh untuk mahasiswa berprestasi akademik.',
            'tanggal_buka' => now()->subWeek(),
            'tanggal_tutup' => now()->addMonth(),
        ]);

        $prestasi->dokumenPersyaratan()->createMany([
            ['nama_dokumen' => 'Kartu Tanda Mahasiswa (KTM)', 'keterangan' => 'Scan KTM yang masih berlaku.', 'wajib' => true, 'urutan' => 1],
            ['nama_dokumen' => 'Transkrip Nilai', 'keterangan' => 'Transkrip terbaru yang sudah dilegalisasi.', 'wajib' => true, 'urutan' => 2],
            ['nama_dokumen' => 'Surat Rekomendasi Dosen', 'keterangan' => 'Ditandatangani dosen wali atau kaprodi.', 'wajib' => true, 'urutan' => 3],
            ['nama_dokumen' => 'Sertifikat Prestasi', 'keterangan' => 'Opsional, jika ada.', 'wajib' => false, 'urutan' => 4],
        ]);

        Pendaftaran::create([
            'user_id' => $mahasiswa->id,
            'beasiswa_id' => $prestasi->id,
            'status' => Pendaftaran::STATUS_DRAFT,
        ]);

        // --- Beasiswa 2: admin meminta revisi ----------------------------
        $peduli = Fr09Beasiswa::create([
            'nama' => 'Beasiswa Peduli Pendidikan',
            'penyelenggara' => 'Lembaga Amal Pendidikan Indonesia',
            'jenjang' => 'S1',
            'deskripsi' => 'Bantuan biaya hidup untuk mahasiswa dari keluarga prasejahtera.',
            'tanggal_buka' => now()->subMonth(),
            'tanggal_tutup' => now()->addWeeks(2),
        ]);

        $persyaratanPeduli = $peduli->dokumenPersyaratan()->createMany([
            ['nama_dokumen' => 'Kartu Tanda Mahasiswa (KTM)', 'wajib' => true, 'urutan' => 1],
            ['nama_dokumen' => 'Surat Keterangan Tidak Mampu', 'keterangan' => 'Dari kelurahan/desa.', 'wajib' => true, 'urutan' => 2],
            ['nama_dokumen' => 'Kartu Keluarga', 'wajib' => true, 'urutan' => 3],
        ]);

        $revisi = Pendaftaran::create([
            'user_id' => $mahasiswa->id,
            'beasiswa_id' => $peduli->id,
            'status' => Pendaftaran::STATUS_PERLU_REVISI,
            'tanggal_kirim' => now()->subDays(3),
        ]);

        $this->buatDokumen($revisi, $persyaratanPeduli[0]->id, 'ktm-salsabila.pdf', DokumenPendaftaran::STATUS_VALID);
        $this->buatDokumen($revisi, $persyaratanPeduli[1]->id, 'sktm-salsabila.pdf', DokumenPendaftaran::STATUS_TIDAK_VALID,
            'Stempel kelurahan tidak terlihat. Mohon unggah ulang scan yang lebih jelas.');
        $this->buatDokumen($revisi, $persyaratanPeduli[2]->id, 'kk-salsabila.pdf', DokumenPendaftaran::STATUS_MENUNGGU);
    }

    private function buatDokumen(Pendaftaran $pendaftaran, int $persyaratanId, string $namaFile, string $status, ?string $catatan = null): void
    {
        $isi = self::pdfContoh('Contoh dokumen: '.$namaFile);
        $path = "dokumen-pendaftaran/{$pendaftaran->id}/".pathinfo($namaFile, PATHINFO_FILENAME).'-contoh.pdf';

        Storage::disk('local')->put($path, $isi);

        $pendaftaran->dokumen()->create([
            'dokumen_persyaratan_id' => $persyaratanId,
            'nama_file_asli' => $namaFile,
            'path' => $path,
            'mime_type' => 'application/pdf',
            'ukuran' => strlen($isi),
            'status_verifikasi' => $status,
            'catatan_verifikasi' => $catatan,
            'diunggah_pada' => now()->subDays(3),
        ]);
    }

    /** Membuat file PDF satu halaman yang valid (tanpa library tambahan). */
    public static function pdfContoh(string $teks): string
    {
        $teks = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $teks);
        $stream = "BT /F1 20 Tf 72 720 Td ({$teks}) Tj ET";

        $objek = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offset = [];

        foreach ($objek as $i => $isi) {
            $offset[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n{$isi}\nendobj\n";
        }

        $posisiXref = strlen($pdf);
        $jumlah = count($objek) + 1;

        $pdf .= "xref\n0 {$jumlah}\n0000000000 65535 f \n";
        foreach ($offset as $o) {
            $pdf .= sprintf("%010d 00000 n \n", $o);
        }
        $pdf .= "trailer\n<< /Size {$jumlah} /Root 1 0 R >>\nstartxref\n{$posisiXref}\n%%EOF\n";

        return $pdf;
    }
}
