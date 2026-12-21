<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ProfileDocument;
use App\Models\ScholarshipRegistration;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /** Dokumen utama yang dihitung di dashboard. */
    private const MAIN_DOCUMENTS = ['ktm', 'transkrip', 'foto'];

    /**
     * PBI-40: dashboard ringkasan aktivitas beasiswa (mahasiswa).
     */
    public function index()
    {
        $user = auth()->user();

        abort_unless($user->role === User::ROLE_STUDENT, 403, 'Halaman ini hanya untuk mahasiswa.');

        $profile = StudentProfile::where('user_id', $user->id)->first();
        $profilePercent = $profile ? $profile->completionPercentage() : 0;

        $docUploaded = ProfileDocument::where('user_id', $user->id)
            ->whereIn('document_type', self::MAIN_DOCUMENTS)
            ->distinct()
            ->count('document_type');

        $registrations = $this->loadRegistrations($user);

        return view('student.dashboard', [
            'nama'           => $user->name,
            'profilePercent' => $profilePercent,
            'docUploaded'    => $docUploaded,
            'docTotal'       => count(self::MAIN_DOCUMENTS),
            'registrations'  => $registrations,
            'regCounts'      => [
                'total'    => $registrations->count(),
                'draft'    => $registrations->where('status', 'draft')->count(),
                'diproses' => $registrations->where('status', 'diproses')->count(),
                'diterima' => $registrations->where('status', 'diterima')->count(),
                'ditolak'  => $registrations->where('status', 'ditolak')->count(),
            ],
        ]);
    }

    /**
     * Sumber data pendaftaran milik mahasiswa yang login.
     *
     * Kontrak: Collection berisi array dengan kunci
     *   scholarship_id (int), nama (string), penyelenggara (string),
     *   tanggal (Carbon|null), status ('draft'|'diproses'|'diterima'|'ditolak').
     *
     * Saat ini membaca tabel sementara scholarship_registrations.
     * TODO PBI 22: selaraskan dengan tabel pendaftaran asli saat sudah masuk ke main.
     */
    private function loadRegistrations(User $user): Collection
    {
        if (! Schema::hasTable('scholarship_registrations')) {
            return collect();
        }

        return ScholarshipRegistration::query()
            ->where('user_id', $user->id)
            ->with(['beasiswa' => fn ($q) => $q->withTrashed()->select('id', 'nama', 'penyelenggara')])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (ScholarshipRegistration $r) => [
                'scholarship_id' => $r->beasiswa_id,
                'nama'           => $r->beasiswa?->nama ?? '(beasiswa dihapus)',
                'penyelenggara'  => $r->beasiswa?->penyelenggara ?? '-',
                'tanggal'        => $r->submitted_at ?? $r->created_at,
                'status'         => $r->status,
            ]);
    }
}