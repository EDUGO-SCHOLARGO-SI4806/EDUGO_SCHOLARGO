<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;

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
     * Menampilkan halaman Detail Pendaftar & Verifikasi Dokumen (PBI-31).
     */
    public function show(Request $request, ScholarshipApplication $application)
    {
        $application->load(['scholarship', 'user.studentProfile', 'documents' => function ($query) {
            $query->orderBy('id');
        }]);

        $requestedDocId = $request->old('document_id') ?? $request->query('doc');
        $selectedDocument = $requestedDocId
            ? $application->documents->firstWhere('id', (int) $requestedDocId)
            : null;
        $selectedDocument ??= $application->documents->first();

        return view('applicants.show', compact('application', 'selectedDocument'));
    }
}
