<?php

namespace App\Services;

use App\Models\DokumenPendaftaran;
use App\Models\Fr09Beasiswa;
use App\Models\Fr09Pendaftaran as Pendaftaran;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * FR-09 Upload Dokumen Persyaratan - Salsabila
 *
 * Penghubung antara formulir pendaftaran (Nabil) dan dokumen pendaftaran:
 *   1 Isi formulir -> 2 Dokumen wajib (PBI #25) -> 3 Lampiran prestasi (PBI #26) -> 4 Tinjau & kirim
 * Formulir dan semua dokumen dikirim bersamaan di langkah 4.
 * Setelah dikirim: halaman Dokumen yang Dikirim (PBI #27), ala LMS dengan popup pratinjau;
 * file boleh diganti selama admin belum memverifikasi.
 */
class PendaftaranDokumenService
{
    /** Disk privat: file tidak bisa diakses langsung lewat URL publik. */
    public const DISK = 'local';

    /**
     * Dokumen wajib yang diminta kalau admin/penyelenggara belum mengatur daftar
     * dokumen untuk beasiswa tersebut (fitur PBI-14). Kalau sudah diatur,
     * daftar dari admin yang dipakai.
     */
    private const DOKUMEN_BAWAAN = [
        ['nama_dokumen' => 'Kartu Tanda Mahasiswa (KTM)', 'keterangan' => 'Scan KTM yang masih berlaku.', 'wajib' => true, 'urutan' => 1],
        ['nama_dokumen' => 'Motivation Letter / Esai', 'keterangan' => 'Esai motivasi dan rencana studi, maksimal 2 halaman.', 'wajib' => true, 'urutan' => 2],
        ['nama_dokumen' => 'Transkrip Nilai', 'keterangan' => 'Transkrip nilai terbaru dari kampus.', 'wajib' => true, 'urutan' => 3],
        ['nama_dokumen' => 'Surat Rekomendasi', 'keterangan' => 'Dari dosen wali atau pimpinan program studi.', 'wajib' => true, 'urutan' => 4],
    ];

    /**
     * Siapkan data dokumen untuk mahasiswa yang sedang mendaftar.
     * Aman dipanggil berkali-kali: data yang sudah ada dipakai ulang.
     */
public function siapkan(User $user, Scholarship $scholarship): Pendaftaran
{
    $salinan = $this->salinanBeasiswa($scholarship);

    $this->salinDokumenWajib($salinan, $scholarship);

    return Pendaftaran::firstOrCreate(
        ['user_id' => $user->id, 'beasiswa_id' => $salinan->id],
        ['status' => Pendaftaran::STATUS_DRAFT]
    );
}

    /** Data dokumen milik mahasiswa untuk beasiswa ini (null kalau belum ada). */
    public function cari(User $user, Scholarship $scholarship): ?Pendaftaran
    {
        $salinan = Fr09Beasiswa::where('scholarship_id', $scholarship->id)->first();

        return $salinan
            ? Pendaftaran::where('user_id', $user->id)->where('beasiswa_id', $salinan->id)->first()
            : null;
    }

    /** PBI #25: apakah semua dokumen wajib sudah diunggah? */
    public function dokumenLengkap(?Pendaftaran $pendaftaran): bool
    {
        if (! $pendaftaran) {
            return false;
        }

        $pendaftaran->loadMissing(['beasiswa.dokumenPersyaratan', 'dokumen']);

        return $pendaftaran->dokumenWajibLengkap();
    }

    /**
     * Cek apakah pendaftaran siap ditinjau dan dikirim.
     * Mengembalikan null kalau siap, atau langkah yang belum selesai.
     *
     * @return array{route: string, pesan: string}|null
     */
    public function langkahBelumSelesai(Pendaftaran $pendaftaran): ?array
    {
        if (! $this->dokumenLengkap($pendaftaran)) {
            return [
                'route' => 'pendaftaran.dokumen.index',
                'pesan' => 'Unggah semua dokumen wajib terlebih dahulu sebelum meninjau dan mengirim pendaftaran.',
            ];
        }

        return null;
    }

    /**
     * Simpan file ke storage privat dan kembalikan atribut untuk database.
     * Status verifikasi selalu kembali ke "menunggu" karena file-nya baru.
     *
     * @return array<string, mixed>
     */
    public function atributFile(UploadedFile $file, Pendaftaran $pendaftaran): array
    {
        return [
            'nama_file_asli' => Str::limit($file->getClientOriginalName(), 200, ''),
            'path' => $file->store("dokumen-pendaftaran/{$pendaftaran->id}", self::DISK),
            'mime_type' => $file->getMimeType(),
            'ukuran' => $file->getSize(),
            'status_verifikasi' => DokumenPendaftaran::STATUS_MENUNGGU,
            'catatan_verifikasi' => null,
            'diunggah_pada' => now(),
        ];
    }

    /** Ganti file dokumen (dipakai PBI #25 sebelum dikirim dan PBI #27 setelah dikirim). */
    public function gantiFile(DokumenPendaftaran $dokumen, UploadedFile $file): void
    {
        $pathLama = $dokumen->path;

        $dokumen->fill($this->atributFile($file, $dokumen->pendaftaran));
        $dokumen->versi = $dokumen->versi + 1;
        $dokumen->save();

        app(SinkronPendaftaran::class)->dokumenDiganti($pathLama, $dokumen);

        // File lama dihapus setelah data baru tersimpan.
        if ($pathLama && $pathLama !== $dokumen->path) {
            Storage::disk(self::DISK)->delete($pathLama);
        }
    }

    /** Langkah 4: semua dokumen ikut terkirim bersama formulir. */
    public function tandaiTerkirim(Pendaftaran $pendaftaran): void
    {
        if ($pendaftaran->status === Pendaftaran::STATUS_DRAFT) {
            $pendaftaran->update([
                'status' => Pendaftaran::STATUS_DIKIRIM,
                'tanggal_kirim' => now(),
            ]);
        }
    }

    /**
     * Beasiswa yang formulirnya sedang diisi (belum dikirim) untuk pendaftaran ini.
     * Dipakai halaman dokumen untuk menampilkan langkah 1-4 dan tombol lanjut.
     */
    public function beasiswaYangSedangDidaftar(Pendaftaran $pendaftaran): ?Scholarship
    {
        $scholarshipId = $pendaftaran->beasiswa?->scholarship_id;

        if (! $scholarshipId || $pendaftaran->status !== Pendaftaran::STATUS_DRAFT) {
            return null;
        }

        $sudahDikirim = ScholarshipApplication::where('user_id', $pendaftaran->user_id)
            ->where('scholarship_id', $scholarshipId)
            ->submittedOnly()
            ->exists();

        return $sudahDikirim ? null : Scholarship::find($scholarshipId);
    }

    private function salinanBeasiswa(Scholarship $scholarship): Fr09Beasiswa
    {
        $salinan = Fr09Beasiswa::where('scholarship_id', $scholarship->id)->first()
            ?? Fr09Beasiswa::whereNull('scholarship_id')->where('nama', $scholarship->name)->first()
            ?? new Fr09Beasiswa;

        $salinan->fill([
            'scholarship_id' => $scholarship->id,
            'nama' => $scholarship->name,
            'penyelenggara' => $scholarship->organizer ?? 'Penyelenggara ScholarGo',
            'jenjang' => $scholarship->level ?? 'S1',
            'deskripsi' => $scholarship->description ?? '-',
        ])->save();

        return $salinan;
    }

private function salinDokumenWajib(Fr09Beasiswa $salinan, Scholarship $scholarship): void
{
    $scholarship->load('requiredDocuments');

    if ($scholarship->requiredDocuments->isEmpty()) {
        if ($salinan->dokumenPersyaratan()->count() === 0) {
            $salinan->dokumenPersyaratan()->createMany(self::DOKUMEN_BAWAAN);
        }

        return;
    }

    $namaAktif = [];

    foreach ($scholarship->requiredDocuments->values() as $idx => $doc) {
        $namaAktif[] = $doc->document_name;

        $salinan->dokumenPersyaratan()->updateOrCreate(
            ['nama_dokumen' => $doc->document_name],
            [
                'keterangan' => $doc->description,
                'wajib' => (bool) ($doc->is_mandatory ?? true),
                'urutan' => $idx + 1,
            ]
        );
    }

    // Hapus dokumen lama/bawaan yang sudah tidak ada di daftar penyelenggara,
    // kecuali jika sudah ada mahasiswa yang terlanjur mengunggah file-nya.
    $sudahDiunggahIds = DokumenPendaftaran::query()
        ->pluck('dokumen_persyaratan_id')
        ->unique()
        ->all();

    $salinan->dokumenPersyaratan()
        ->whereNotIn('nama_dokumen', $namaAktif)
        ->when(! empty($sudahDiunggahIds), fn ($q) => $q->whereNotIn('id', $sudahDiunggahIds))
        ->delete();
}}