<?php

namespace App\Notifications;

use App\Models\ScholarshipApplication;
use Illuminate\Notifications\Notification;

// PBI-37: Notifikasi ke mahasiswa saat status pendaftaran berubah
class ApplicationStatusChanged extends Notification
{
    public function __construct(public ScholarshipApplication $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $app   = $this->application;
        $nama  = $app->scholarship->name ?? 'Beasiswa';
        $label = $app->statusLabel();

        $pesan = match ($app->status) {
            ScholarshipApplication::STATUS_PASSED   => "Selamat! Anda dinyatakan LOLOS seleksi {$nama}.",
            ScholarshipApplication::STATUS_FAILED   => "Mohon maaf, Anda dinyatakan tidak lolos seleksi {$nama}.",
            ScholarshipApplication::STATUS_REVISION => "Dokumen pendaftaran {$nama} perlu direvisi.",
            ScholarshipApplication::STATUS_VERIFIED => "Dokumen pendaftaran {$nama} telah diverifikasi.",
            default                                 => "Status pendaftaran {$nama} berubah menjadi {$label}.",
        };

        return [
            'application_id' => $app->id,
            'status'         => $app->status,
            'status_label'   => $label,
            'message'        => $pesan,
        ];
    }
}
