<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\ScholarshipApplication;
use App\Models\User;
use App\Services\SinkronPendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    // PBI34: daftar pendaftaran pnya mahasiswa
    public function index(Request $request)
    {
        $user = $request->user();

        // cuma mahasiswa yang boleh buka halaman ini
        abort_unless($user->role === User::ROLE_STUDENT, 403);

        $pendaftarans = Pendaftaran::with('beasiswa')
            ->where('user_id', $user->id)   // hanya milik sendiri
            ->latest('tanggal_pengajuan')
            ->get();

        return view('pendaftaran.index', compact('pendaftarans'));
    }

    // PBI 35: detail pendaftaran sama jadwal tahapan seleksi
    // hasil tiap tahapan (lolos/tidak lolos) digabung langsung di tab jadwal
    public function show(Request $request, Pendaftaran $pendaftaran)
    {
        $user = $request->user();

        abort_unless($user->role === User::ROLE_STUDENT, 403);

        // pendaftaran orang lain dianggap gaada (404), biar ID milik orang lain ga bisa ditebak
        abort_unless((int) $pendaftaran->user_id === (int) $user->id, 404);

        $tabs = [
            'ringkasan' => 'Ringkasan Pendaftaran',
            'jadwal'    => 'Jadwal & Progres Seleksi',
        ];

        $tab = $request->query('tab');
        if ($tab === 'progres') {
            $tab = 'jadwal'; // link lama ke tab progres diarahkan ke tab gabungan
        }
        if (! is_string($tab) || ! isset($tabs[$tab])) {
            $tab = 'ringkasan';
        }

        $pendaftaran->load(['beasiswa.tahapanSeleksi', 'hasilTahapan']);

        // Halaman ini lanjutan dari detail di Pendaftaranku, jadi tombol kembali mengarah ke sana.
        $application = ScholarshipApplication::where('user_id', $user->id)
            ->where('scholarship_id', $pendaftaran->beasiswa_id)
            ->submittedOnly()
            ->first();

        return view('pendaftaran.show', compact('pendaftaran', 'tabs', 'tab', 'application'));
    }

    // PBI 36: mahasiswa membatalkan pendaftaran yang belum diverifikasi
    public function batalkan(Request $request, Pendaftaran $pendaftaran, SinkronPendaftaran $sinkron)
    {
        $user = $request->user();

        abort_unless($user->role === User::ROLE_STUDENT, 403);

        // sama seperti show: pendaftaran orang lain dianggap gaada
        abort_unless((int) $pendaftaran->user_id === (int) $user->id, 404);

        $data = $request->validate([
            'alasan_pembatalan' => ['nullable', 'string', 'max:500'],
        ], [
            'alasan_pembatalan.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ]);

        // dicek di server juga, biar ga bisa dibypass lewat request manual
        if (! $pendaftaran->bisaDibatalkan()) {
            return back()
                ->with('error', 'Pendaftaran yang sudah diverifikasi tidak dapat dibatalkan.');
        }

        $sinkron->batalkan($pendaftaran, $data['alasan_pembatalan'] ?? null);

        // balik ke halaman asal (kartu di Pendaftaranku atau halaman detail)
        return back()
            ->with('success', 'Pendaftaran berhasil dibatalkan.')
            ->with('dibatalkan', 'Pendaftaran '.$pendaftaran->beasiswa->nama);
    }
}