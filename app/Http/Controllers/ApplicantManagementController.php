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
        $scholarships = Scholarship::withCount([
            'applications as submitted_applications_count' => function ($query) {
                $query->where('status', '!=', ScholarshipApplication::STATUS_DRAFT);
            },
        ])->orderBy('name')->get();

        $selectedScholarshipId = $request->query('scholarship_id');
        $selectedScholarship = $selectedScholarshipId
            ? $scholarships->firstWhere('id', (int) $selectedScholarshipId)
            : null;

        $baseQuery = ScholarshipApplication::query()
            ->submittedOnly()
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
            'revision'  => (int) ($rawCounts[ScholarshipApplication::STATUS_REVISION] ?? 0),
            'passed'    => (int) ($rawCounts[ScholarshipApplication::STATUS_PASSED] ?? 0),
            'failed'    => (int) ($rawCounts[ScholarshipApplication::STATUS_FAILED] ?? 0),
        ];

        $applications = (clone $baseQuery)
            ->with(['scholarship', 'user.studentProfile', 'documents'])
            ->latest('submitted_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('applicants.index', compact(
            'scholarships',
            'selectedScholarship',
            'applications',
            'statusCounts'
        ));
    }

    /**
     * Menampilkan detail profil akademik pendaftar dan pratinjau dokumen (PBI-29 / FR-10).
     */
    public function show($id)
    {
        $application = ScholarshipApplication::submittedOnly()
            ->with(['scholarship', 'user.studentProfile', 'documents.requiredDocument'])
            ->findOrFail($id);

        return view('applicants.show', compact('application'));
    }

    /**
     * Menampilkan pratinjau berkas dokumen pendaftar (PBI-29).
     */
    public function previewDocument($id, $docId)
    {
        $application = ScholarshipApplication::submittedOnly()
            ->with(['user.studentProfile'])
            ->findOrFail($id);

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
}
