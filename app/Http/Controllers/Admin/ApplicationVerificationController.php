<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifyDocumentRequest;
use App\Models\ApplicationDocument;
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

        if ($filePath !== '' && Storage::disk('public')->exists($filePath)) {
            return response()->file(Storage::disk('public')->path($filePath));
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
        return ApplicationDocument::findOrFail($id);
    }
}
