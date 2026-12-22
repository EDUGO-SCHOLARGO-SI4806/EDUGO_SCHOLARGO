<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * Menampilkan halaman "Pendaftaranku" ("Daftar Pendaftaran Saya") milik mahasiswa login.
     */
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $applications = ScholarshipApplication::query()
            ->with(['scholarship', 'documents'])
            ->where('user_id', Auth::id())
            ->submittedOnly()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->whereHas('scholarship', function ($scholarshipQuery) use ($keyword) {
                    $scholarshipQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('organizer', 'like', "%{$keyword}%");
                });
            })
            ->latest('submitted_at')
            ->latest('id')
            ->get();

        return view('student.applications.index', compact('applications', 'keyword'));
    }

    /**
     * Menampilkan rincian status pendaftaran & hasil verifikasi dokumen PBI-31 untuk mahasiswa.
     */
    public function show(ScholarshipApplication $application)
    {
        abort_if($application->user_id !== Auth::id(), 403);

        $application->load([
            'scholarship',
            'documents' => fn ($query) => $query->orderBy('id'),
        ]);

        return view('student.applications.show', compact('application'));
    }
}
