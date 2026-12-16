<?php

namespace App\Notifications;

use App\Models\ScholarshipApplication;
use Illuminate\Notifications\Notification;

// PBI-38: Notifikasi ke mahasiswa saat berkas pendaftaran diminta revisi
class RevisionRequested extends Notification
{
    public function __construct(public ScholarshipApplication $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $app     = $this->application;
        $nama    = $app->scholarship->name ?? 'Beasiswa';
        $catatan = trim((string) $app->reviewer_note);

        return [
            'application_id' => $app->id,
            'status'         => $app->status,
            'status_label'   => 'Perlu Revisi',
            'note'           => $catatan,
            'message'        => "Berkas pendaftaran {$nama} perlu direvisi, segera perbaiki."
                                . ($catatan !== '' ? " Catatan: {$catatan}" : ''),
        ];
    }
}
