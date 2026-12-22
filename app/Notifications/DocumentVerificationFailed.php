<?php

namespace App\Notifications;

use App\Models\ApplicationDocument;
use Illuminate\Notifications\Notification;

// PBI-38: Notifikasi ke mahasiswa saat dokumen pendaftaran dinyatakan tidak valid (tidak lolos pemberkasan)
class DocumentVerificationFailed extends Notification
{
    public function __construct(public ApplicationDocument $document) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $doc     = $this->document;
        $nama    = $doc->application->scholarship->name ?? 'Beasiswa';
        $catatan = trim((string) $doc->validation_note);

        return [
            'application_id' => $doc->scholarship_application_id,
            'document_id'    => $doc->id,
            'status'         => 'failed',
            'status_label'   => 'Tidak Lolos Pemberkasan',
            'message'        => "Dokumen \"{$doc->document_name}\" pada pendaftaran {$nama} dinyatakan tidak valid (tidak lolos pemberkasan)."
                                . ($catatan !== '' ? " Catatan: {$catatan}" : ''),
        ];
    }
}
