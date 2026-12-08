<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    /**
     * PBI-40: ringkasan aktivitas beasiswa untuk mahasiswa.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === User::ROLE_STUDENT, 403, 'Halaman ini hanya untuk mahasiswa.');

        // Profil dan dokumen
        $profile = $user->studentProfile;
        $profilePercent = $profile ? $profile->completionPercentage() : 0;

        $mainDocTypes = ['ktm', 'transkrip', 'foto'];
        $uploadedTypes = $user->profileDocuments()->pluck('document_type')->unique()->all();
        $docUploaded = count(array_intersect($mainDocTypes, $uploadedTypes));
        $docTotal = count($mainDocTypes);

        // Pendaftaran saya
        $registrations = $this->loadRegistrations($user);

        $regCounts = [
            'total'    => $registrations->count(),
            'draft'    => $registrations->where('status', 'draft')->count(),
            'diproses' => $registrations->where('status', 'diproses')->count(),
            'diterima' => $registrations->where('status', 'diterima')->count(),
            'ditolak'  => $registrations->where('status', 'ditolak')->count(),
        ];

        return view('student.dashboard', [
            'user'           => $user,
            'profile'        => $profile,
            'profilePercent' => $profilePercent,
            'docUploaded'    => $docUploaded,
            'docTotal'       => $docTotal,
            'registrations'  => $registrations,
            'regCounts'      => $regCounts,
        ]);
    }

    /**
     * Sumber data pendaftaran mahasiswa.
     *
     * Kontrak: kembalikan Collection berisi array dengan kunci
     *   scholarship_id (int), nama (string), penyelenggara (string),
     *   tanggal (Carbon|null), status ('draft'|'diproses'|'diterima'|'ditolak').
     *
     * TODO PBI 22: ganti isi method ini dengan query ke tabel pendaftaran,
     * lalu petakan nilai statusnya ke empat status di atas.
     */
    private function loadRegistrations(User $user): Collection
    {
        // Mode demo (hanya lokal): /dashboard?demo=1 untuk melihat tampilan terisi.
        if (app()->environment('local') && request()->boolean('demo')) {
            $statuses = ['diterima', 'diproses', 'draft', 'ditolak'];

            return Beasiswa::aktif()->take(4)->get()->values()->map(fn ($b, $i) => [
                'scholarship_id' => $b->id,
                'nama'           => $b->nama,
                'penyelenggara'  => $b->penyelenggara,
                'tanggal'        => now()->subDays(($i + 1) * 3),
                'status'         => $statuses[$i],
            ]);
        }

        return collect();
    }
}