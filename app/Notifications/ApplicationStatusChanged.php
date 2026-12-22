<?php

namespace App\Notifications;

use App\Enums\ApplicationStatus;
use App\Models\ScholarshipApplication;
use Illuminate\Notifications\Notification;

// PBI-37: Notifikasi ke mahasiswa saat penyelenggara mengubah status seleksi
class ApplicationStatusChanged extends Notification
{
    public function __construct(public ScholarshipApplication $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $app     = $this->application;
        $status  = ApplicationStatus::fromDatabase($app->status);
        $nama    = $app->scholarship->name ?? 'Beasiswa';
        $catatan = trim((string) $app->status_note);

        $pesan = match ($status) {
            ApplicationStatus::Verified => "Pendaftaran {$nama} telah diverifikasi.",
            ApplicationStatus::Passed   => "Selamat! Anda dinyatakan LOLOS seleksi {$nama}.",
            ApplicationStatus::Failed   => "Mohon maaf, Anda dinyatakan tidak lolos seleksi {$nama}.",
            default                     => "Status pendaftaran {$nama} berubah menjadi {$status->studentLabel()}.",
        };

        if ($catatan !== '') {
            $pesan .= " Catatan: {$catatan}";
        }

        return [
            'application_id' => $app->id,
            'status'         => $status->value,
            'status_label'   => $status->studentLabel(),
            'message'        => $pesan,
        ];
    }
}
