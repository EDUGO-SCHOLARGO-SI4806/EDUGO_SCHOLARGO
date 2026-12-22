<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\ApplicationDocument;
use App\Models\Beasiswa;
use App\Models\DokumenPendaftaran;
use App\Models\Fr09Beasiswa;
use App\Models\Fr09Pendaftaran;
use App\Models\Pendaftaran;
use App\Models\ScholarshipApplication;
use Illuminate\Support\Facades\DB;

/**
 * Penyambung tabel pendaftaran antar-PBI. Sumber utamanya scholarship_applications (PBI-22):
 * - pendaftarans                       : status, jadwal, dan pembatalan (PBI-34, 35, 36)
 * - pendaftaran + dokumen_pendaftaran  : unggahan mahasiswa (PBI-25, 27)
 * - application_documents              : pemeriksaan penyelenggara (PBI-29, 30, 31)
 */
class SinkronPendaftaran
{
    /** Dipanggil otomatis setiap status scholarship_applications berubah. */
    public function statusBerubah(ScholarshipApplication $application): void
    {
        $status = ApplicationStatus::fromDatabase($application->status);

        if ($status === ApplicationStatus::Draft) {
            return;
        }

        // id beasiswas sama dengan id scholarships (lihat Beasiswa::booted).
        if (Beasiswa::withTrashed()->whereKey($application->scholarship_id)->exists()) {
            Pendaftaran::updateOrCreate(
                ['user_id' => $application->user_id, 'beasiswa_id' => $application->scholarship_id],
                [
                    'status' => match ($status) {
                        ApplicationStatus::Verified => 'dalam_seleksi',
                        ApplicationStatus::Passed => 'lolos',
                        ApplicationStatus::Failed => 'tidak_lolos',
                        default => Pendaftaran::STATUS_MENUNGGU,
                    },
                    'tanggal_pengajuan' => $application->submitted_at ?? now(),
                    'dibatalkan_pada' => null,
                    'alasan_pembatalan' => null,
                ]
            );
        }

        // Status draft diubah oleh PendaftaranDokumenService::tandaiTerkirim() saat pengiriman.
        $this->unggahan($application->user_id, $application->scholarship_id)
            ->where('status', '!=', Fr09Pendaftaran::STATUS_DRAFT)
            ->update(['status' => match ($status) {
                ApplicationStatus::Verified => Fr09Pendaftaran::STATUS_DIVERIFIKASI,
                ApplicationStatus::Passed => Fr09Pendaftaran::STATUS_LOLOS,
                ApplicationStatus::Failed => Fr09Pendaftaran::STATUS_TIDAK_LOLOS,
                default => Fr09Pendaftaran::STATUS_DIKIRIM,
            }]);
    }

    /** Teruskan dokumen unggahan mahasiswa ke halaman penyelenggara. */
    public function kirimDokumen(ScholarshipApplication $application, Fr09Pendaftaran $pendaftaran): void
    {
        $idPersyaratan = $application->scholarship->requiredDocuments()->pluck('id', 'document_name');

        foreach ($pendaftaran->dokumen()->with('persyaratan')->get() as $dokumen) {
            $nama = $dokumen->persyaratan->nama_dokumen;

            $application->documents()->updateOrCreate(
                ['document_name' => $nama],
                ['required_document_id' => $idPersyaratan[$nama] ?? null] + $this->atributDokumen($dokumen)
            );
        }
    }

    /** Mahasiswa mengganti file setelah dikirim (PBI-27). */
    public function dokumenDiganti(string $pathLama, DokumenPendaftaran $dokumen): void
    {
        ApplicationDocument::where('file_path', $pathLama)
            ->get()
            ->each(fn (ApplicationDocument $doc) => $doc->update($this->atributDokumen($dokumen)));
    }

    /** Penyelenggara menandai dokumen valid/tidak valid (PBI-31). */
    public function dokumenDiperiksa(ApplicationDocument $doc): void
    {
        DokumenPendaftaran::where('path', $doc->file_path)->update([
            'status_verifikasi' => $doc->is_valid ? DokumenPendaftaran::STATUS_VALID : DokumenPendaftaran::STATUS_TIDAK_VALID,
            'catatan_verifikasi' => $doc->validation_note,
        ]);
    }

    /** PBI-36: pendaftaran ditarik dari penyelenggara dan kembali menjadi draf agar bisa daftar ulang. */
    public function batalkan(Pendaftaran $pendaftaran, ?string $alasan): void
    {
        DB::transaction(function () use ($pendaftaran, $alasan) {
            $pendaftaran->batalkan($alasan);

            ScholarshipApplication::where('user_id', $pendaftaran->user_id)
                ->where('scholarship_id', $pendaftaran->beasiswa_id)
                ->where('status', ScholarshipApplication::STATUS_SUBMITTED)
                ->update(['status' => ScholarshipApplication::STATUS_DRAFT, 'submitted_at' => null]);

            $this->unggahan($pendaftaran->user_id, $pendaftaran->beasiswa_id)
                ->update(['status' => Fr09Pendaftaran::STATUS_DRAFT, 'tanggal_kirim' => null]);
        });
    }

    private function unggahan(int $userId, int $scholarshipId)
    {
        return Fr09Pendaftaran::where('user_id', $userId)
            ->whereIn('beasiswa_id', Fr09Beasiswa::where('scholarship_id', $scholarshipId)->select('id'));
    }

    /** @return array<string, mixed> */
    private function atributDokumen(DokumenPendaftaran $dokumen): array
    {
        [$status, $valid] = match ($dokumen->status_verifikasi) {
            DokumenPendaftaran::STATUS_VALID => [ApplicationDocument::VERIFICATION_VALID, true],
            DokumenPendaftaran::STATUS_TIDAK_VALID => [ApplicationDocument::VERIFICATION_INVALID, false],
            default => [ApplicationDocument::VERIFICATION_PENDING, null],
        };

        return [
            'file_path' => $dokumen->path,
            'original_name' => $dokumen->nama_file_asli,
            'mime_type' => $dokumen->mime_type,
            'file_size' => $dokumen->ukuran,
            'verification_status' => $status,
            'is_valid' => $valid,
            'verification_note' => $dokumen->catatan_verifikasi,
            'validation_note' => $dokumen->catatan_verifikasi,
        ];
    }
}
