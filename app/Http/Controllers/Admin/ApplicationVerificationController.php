<?php

namespace App\Http\Controllers\Admin;

use App\Actions\UpdateApplicationStatusAction;
use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStatusRequest;
use App\Http\Requests\VerifyDocumentRequest;
use App\Models\ApplicationDocument;
use App\Models\ScholarshipApplication;
use App\Notifications\DocumentVerificationFailed;
use App\Services\SinkronPendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ApplicationVerificationController extends Controller
{
    /**
     * PBI-31: Menandai kelengkapan dan keabsahan dokumen pendaftaran (valid/tidak).
     */
    public function verifyDocument(VerifyDocumentRequest $request, int $document): RedirectResponse
    {
        $doc = $this->findDocument($document);
        $isValid = $request->boolean('is_valid');
        $note = $isValid ? null : trim((string) $request->validated('validation_note'));

        $doc->is_valid = $isValid;
        $doc->validation_note = $note;
        $doc->verification_status = $isValid
            ? ApplicationDocument::VERIFICATION_VALID
            : ApplicationDocument::VERIFICATION_INVALID;
        $doc->verification_note = $note;
        $doc->verified_by = auth()->id();
        $doc->verified_at = now();
        $doc->save();
        app(SinkronPendaftaran::class)->dokumenDiperiksa($doc);

        $this->syncApplicationStatus($doc);

        // PBI-38: dokumen tidak valid -> kirim notifikasi tidak lolos pemberkasan ke mahasiswa
        if (! $isValid) {
            $doc->application?->user?->notify(new DocumentVerificationFailed($doc));
        }


        $statusText = $isValid ? 'Valid' : 'Tidak Valid';

        return redirect()
            ->route('applicants.show', [
                'application' => $doc->scholarship_application_id,
                'doc'         => $doc->id,
            ])
            ->with('success', "Dokumen \"{$doc->document_name}\" berhasil ditandai {$statusText}.");
    }

    /**
     * Pratinjau berkas dokumen pendaftar (atau fallback pratinjau untuk data dummy).
     */
    public function previewDocument(int $document): Response
    {
        $doc = $this->findDocument($document);
        $filePath = (string) $doc->file_path;

        if ($disk = $doc->diskBerkas()) {
            return response()->file(Storage::disk($disk)->path($filePath));
        }

        if ($filePath !== '' && file_exists(public_path('storage/' . $filePath))) {
            return response()->file(public_path('storage/' . $filePath));
        }

        return response()->view('applicants.document-preview', compact('doc'));
    }

    /**
     * Mencari data dokumen pendaftaran berdasarkan ID.
     */
    private function findDocument(int $id): ApplicationDocument
    {
        $doc = ApplicationDocument::findOrFail($id);
        $this->pastikanPemilik($doc->application);

        return $doc;
    }

    /**
     * Hanya penyelenggara pemilik beasiswa yang boleh memeriksa pendaftarnya.
     */
    private function pastikanPemilik(?ScholarshipApplication $application): void
    {
        abort_if((int) $application?->scholarship?->user_id !== (int) auth()->id(), 403, 'Anda tidak berhak mengelola pendaftar beasiswa milik penyelenggara lain.');
    }

    /**
     * Sinkronisasi status ringkasan pendaftaran berdasarkan status seluruh dokumennya.
     */
    private function syncApplicationStatus(ApplicationDocument $doc): void
    {
        $application = $doc->application()->with('documents')->first();
        if (! $application) {
            return;
        }

        if (in_array($application->status, [
            ScholarshipApplication::STATUS_DRAFT,
            ScholarshipApplication::STATUS_PASSED,
            ScholarshipApplication::STATUS_FAILED,
        ], true)) {
            return;
        }

        $docs = $application->documents;
        if ($docs->isEmpty()) {
            return;
        }

        $allValid = $docs->every(fn (ApplicationDocument $d): bool => $d->is_valid === true || $d->verification_status === ApplicationDocument::VERIFICATION_VALID);

        if ($doc->is_valid === false) {
            // PBI-38: dokumen tidak valid -> pendaftaran langsung ditolak.
            $application->status = ScholarshipApplication::STATUS_FAILED;
            $application->status_note = "Dokumen \"{$doc->document_name}\" tidak valid: {$doc->validation_note}";
            $application->status_changed_at = now();
        } elseif ($allValid) {
            $application->status = ScholarshipApplication::STATUS_VERIFIED;
            $application->verified_at = now();
        } else {
            $application->status = ScholarshipApplication::STATUS_SUBMITTED;
            $application->verified_at = null;
        }

        $application->save();
    }

    /**
     * PBI-33: Mengubah status seleksi pendaftar (Diverifikasi, Lolos, Tidak Lolos).
     */
    public function updateStatus(
        UpdateStatusRequest $request,
        ScholarshipApplication $application,
        UpdateApplicationStatusAction $action
    ): RedirectResponse {
        $this->pastikanPemilik($application);

        $targetStatus = ApplicationStatus::from($request->validated('status'));

        $action->execute(
            $application,
            $targetStatus,
            $request->validated('status_note')
        );

        return redirect()
            ->route('applicants.show', $application)
            ->with('status_success', "Status seleksi pendaftar berhasil diperbarui menjadi \"{$targetStatus->label()}\".");
    }
}
