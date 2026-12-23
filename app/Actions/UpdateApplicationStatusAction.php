<?php

namespace App\Actions;

use App\Enums\ApplicationStatus;
use App\Models\ScholarshipApplication;
use App\Notifications\ApplicationStatusChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateApplicationStatusAction
{
    /**
     * Memvalidasi aturan transisi status seleksi dan menyimpannya dalam satu transaksi.
     *
     * @throws ValidationException
     */
    public function execute(
        ScholarshipApplication $application,
        ApplicationStatus $targetStatus,
        ?string $statusNote = null
    ): ScholarshipApplication {
        $application->loadMissing('documents');

        $currentStatus = $application->resolveApplicationStatus();
        $cleanNote = $statusNote !== null ? trim($statusNote) : null;
        $cleanNote = $cleanNote === '' ? null : $cleanNote;

        $this->ensureTransitionAllowed($application, $currentStatus, $targetStatus, $cleanNote);

        DB::transaction(function () use ($application, $targetStatus, $cleanNote): void {
            $now = now();

            $application->status = $targetStatus->value;
            $application->status_note = $cleanNote;
            $application->status_changed_at = $now;

            if ($targetStatus === ApplicationStatus::Verified && $application->verified_at === null) {
                $application->verified_at = $now;
            }

            $application->save();

            // TODO: catat riwayat (PBI-35 Anindya)
        });

        // PBI-37: kirim notifikasi perubahan status & hasil seleksi ke mahasiswa
        $application->user?->notify(new ApplicationStatusChanged($application));

        return $application;
    }

    /**
     * @throws ValidationException
     */
    private function ensureTransitionAllowed(
        ScholarshipApplication $application,
        ApplicationStatus $currentStatus,
        ApplicationStatus $targetStatus,
        ?string $cleanNote
    ): void {
        if ($currentStatus === ApplicationStatus::Draft) {
            throw ValidationException::withMessages([
                'status' => 'Pendaftaran berstatus Draft tidak boleh diubah oleh penyelenggara.',
            ]);
        }

        if ($currentStatus->isFinal()) {
            throw ValidationException::withMessages([
                'status' => "Status seleksi sudah bersifat final ({$currentStatus->label()}) dan tidak dapat diubah lagi.",
            ]);
        }

        if ($targetStatus === $currentStatus) {
            throw ValidationException::withMessages([
                'status' => "Status pendaftaran saat ini sudah {$currentStatus->label()}.",
            ]);
        }

        if (! in_array($targetStatus, $application->allowedNextStatuses(), true)) {
            if (
                $currentStatus === ApplicationStatus::Submitted
                && $targetStatus === ApplicationStatus::Verified
                && ! $application->allDocumentsValid()
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Status belum dapat diubah menjadi Diverifikasi karena masih ada dokumen yang belum valid atau belum diperiksa.',
                ]);
            }

            throw ValidationException::withMessages([
                'status' => "Transisi status dari {$currentStatus->label()} ke {$targetStatus->label()} tidak diperbolehkan.",
            ]);
        }

        if ($targetStatus === ApplicationStatus::Failed && $cleanNote === null) {
            throw ValidationException::withMessages([
                'status_note' => 'Catatan alasan wajib diisi jika status diubah menjadi Tidak Lolos.',
            ]);
        }
    }
}
