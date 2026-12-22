<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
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

        // Riwayat: pendaftaran yang sudah tidak ada di daftar di atas, misalnya yang dibatalkan (PBI-36).
        $riwayat = Pendaftaran::with('beasiswa')
            ->where('user_id', Auth::id())
            ->whereNotIn('beasiswa_id', ScholarshipApplication::where('user_id', Auth::id())
                ->submittedOnly()->select('scholarship_id'))
            ->when($keyword !== '', fn ($query) => $query->whereHas('beasiswa', fn ($beasiswa) => $beasiswa
                ->where(fn ($cari) => $cari->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('penyelenggara', 'like', "%{$keyword}%"))))
            ->latest('tanggal_pengajuan')
            ->latest('id')
            ->get();

        // PBI-36: pendaftaran yang belum diverifikasi bisa dibatalkan langsung dari kartunya.
        $bisaDibatalkan = Pendaftaran::where('user_id', Auth::id())
            ->antreanVerifikasi()
            ->get()
            ->keyBy('beasiswa_id');

        return view('student.applications.index', compact('applications', 'keyword', 'riwayat', 'bisaDibatalkan'));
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

        // Lanjutan detail: jadwal, progres seleksi, dan pembatalan (PBI-35, PBI-36).
        $pendaftaran = Pendaftaran::where('user_id', $application->user_id)
            ->where('beasiswa_id', $application->scholarship_id)
            ->first();

        return view('student.applications.show', compact('application', 'pendaftaran'));
    }
}
