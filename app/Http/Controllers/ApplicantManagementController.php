<?php

namespace App\Http\Controllers;

use App\Models\ApplicationDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicantManagementController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa pendaftar per program beasiswa
     * beserta status pendaftarannya (PBI-28 / FR-10).
     */
    public function index(Request $request)
    {
        $organizerId = (int) auth()->id();

        $scholarships = Scholarship::ownedBy($organizerId)->withCount([
            'applications as submitted_applications_count' => function ($query) {
                $query->where('status', '!=', ScholarshipApplication::STATUS_DRAFT);
            },
        ])->orderBy('name')->get();

        $selectedScholarshipId = $request->query('scholarship_id');
        $selectedScholarship = null;
        if ($selectedScholarshipId) {
            $selectedScholarship = $scholarships->firstWhere('id', (int) $selectedScholarshipId);
            if (!$selectedScholarship && Scholarship::whereKey((int) $selectedScholarshipId)->exists()) {
                abort(403, 'Anda tidak berhak melihat pendaftar beasiswa milik penyelenggara lain.');
            }
        }

        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $baseQuery = ScholarshipApplication::query()
            ->submittedOnly()
            ->whereHas('scholarship', function ($query) use ($organizerId) {
                $query->ownedBy($organizerId);
            })
            ->when($selectedScholarship, function ($query) use ($selectedScholarship) {
                $query->where('scholarship_id', $selectedScholarship->id);
            });

        $rawCounts = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'total'     => (int) $rawCounts->sum(),
            'submitted' => (int) ($rawCounts[ScholarshipApplication::STATUS_SUBMITTED] ?? 0),
            'verified'  => (int) ($rawCounts[ScholarshipApplication::STATUS_VERIFIED] ?? 0),
            'passed'    => (int) ($rawCounts[ScholarshipApplication::STATUS_PASSED] ?? 0),
            'failed'    => (int) ($rawCounts[ScholarshipApplication::STATUS_FAILED] ?? 0),
        ];

        $applications = (clone $baseQuery)
            ->when($statusFilter !== '', function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('registration_code', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      })
                      ->orWhereHas('user.studentProfile', function ($pq) use ($search) {
                          $pq->where('nim', 'like', "%{$search}%")
                             ->orWhere('kampus', 'like', "%{$search}%")
                             ->orWhere('program_studi', 'like', "%{$search}%");
                      });
                });
            })
            ->with(['scholarship', 'user.studentProfile', 'documents'])
            ->latest('submitted_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('applicants.index', compact(
            'scholarships',
            'selectedScholarship',
            'applications',
            'statusCounts',
            'search',
            'statusFilter'
        ));
    }

    /**
     * Menampilkan detail profil akademik pendaftar, pratinjau & verifikasi dokumen (PBI-29 / PBI-31 / FR-10).
     */
    public function show(Request $request, ScholarshipApplication $application)
    {
        abort_if($application->status === ScholarshipApplication::STATUS_DRAFT, 404);
        abort_if((int) $application->scholarship?->user_id !== (int) auth()->id(), 403, 'Anda tidak berhak melihat detail pendaftar beasiswa milik penyelenggara lain.');

        $application->load(['scholarship', 'user.studentProfile', 'documents' => function ($query) {
            $query->with('requiredDocument')->orderBy('id');
        }]);

        $requestedDocId = $request->old('document_id') ?? $request->query('doc');
        $selectedDocument = $requestedDocId
            ? $application->documents->firstWhere('id', (int) $requestedDocId)
            : null;
        $selectedDocument ??= $application->documents->first();

        return view('applicants.show', compact('application', 'selectedDocument'));
    }

    /**
     * Menampilkan pratinjau berkas dokumen pendaftar (PBI-29).
     */
    public function previewDocument($id, $docId)
    {
        $application = ScholarshipApplication::submittedOnly()
            ->with(['scholarship', 'user.studentProfile'])
            ->findOrFail($id);

        abort_if((int) $application->scholarship?->user_id !== (int) auth()->id(), 403, 'Anda tidak berhak melihat dokumen pendaftar beasiswa milik penyelenggara lain.');

        $document = ApplicationDocument::where('scholarship_application_id', $application->id)
            ->findOrFail($docId);

        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            return response()->file(Storage::disk('public')->path($document->file_path));
        }

        $profile = $application->user?->studentProfile;
        $studentName = e($application->user?->name ?? '-');
        $university = e($profile?->kampus ?? '-');
        $program = e($profile?->program_studi ?? '-');
        $docName = e($document->document_name);
        $fileName = e($document->original_name ?? basename((string) $document->file_path));
        $docNumber = sprintf('DOC-%d026-%d', $application->id, $document->id);

        $html = <<<HTML
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#e5e7eb;font-family:Arial,sans-serif;color:#172033}
        .page{width:700px;min-height:880px;margin:28px auto;padding:56px;background:white;box-shadow:0 3px 18px #0002}
        .brand{color:#059669;font-weight:700;font-size:13px}.line{height:2px;background:#059669;margin:16px 0 32px}
        h1{text-align:center;font-size:22px;margin:0 0 8px}h2{text-align:center;font-size:14px;font-weight:400;margin:0 0 40px;color:#475569}
        table{width:100%;border-collapse:collapse;font-size:14px}td{padding:11px 8px;border-bottom:1px solid #e5e7eb}td:first-child{width:38%;color:#64748b}
        .notice{margin-top:36px;padding:16px;background:#ecfdf5;border:1px solid #a7f3d0;font-size:12px;line-height:1.6}
    </style>
</head>
<body>
    <main class="page">
        <div class="brand">ScholarGO · PRATINJAU DOKUMEN</div>
        <div class="line"></div>
        <h1>{$docName}</h1>
        <h2>{$fileName}</h2>
        <table>
            <tr><td>Nama mahasiswa</td><td><strong>{$studentName}</strong></td></tr>
            <tr><td>Perguruan tinggi</td><td>{$university}</td></tr>
            <tr><td>Program studi</td><td>{$program}</td></tr>
            <tr><td>Nomor dokumen</td><td>{$docNumber}</td></tr>
        </table>
        <div class="notice">
            <strong>Pratinjau berkas</strong><br/>
            Tampilan ini mensimulasikan isi berkas yang diunggah mahasiswa agar penyelenggara dapat memeriksa dokumen sebelum melakukan verifikasi.
        </div>
    </main>
</body>
</html>
HTML;

        return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');
    }

    /**
     * Mengunduh berkas dokumen pendaftar (PBI-30).
     */
    public function downloadDocument($id, $docId)
    {
        $application = ScholarshipApplication::submittedOnly()
            ->with(['scholarship', 'user'])
            ->findOrFail($id);

        abort_if((int) $application->scholarship?->user_id !== (int) auth()->id(), 403, 'Anda tidak berhak mengunduh dokumen pendaftar beasiswa milik penyelenggara lain.');

        $document = ApplicationDocument::where('scholarship_application_id', $application->id)
            ->findOrFail($docId);

        $downloadName = $document->original_name ?: (str()->slug($document->document_name) . '.pdf');

        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download($document->file_path, $downloadName);
        }

        $content = "ScholarGO - Dokumen Pendaftar\n"
            . "Dokumen: {$document->document_name}\n"
            . "Pendaftar: " . ($application->user?->name ?? '-') . "\n"
            . "Kode Pendaftaran: " . ($application->registration_code ?? '-') . "\n";

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $downloadName, ['Content-Type' => 'application/octet-stream']);
    }
}
