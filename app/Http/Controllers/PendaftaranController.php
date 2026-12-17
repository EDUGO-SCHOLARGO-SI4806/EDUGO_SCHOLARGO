<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    // PBI #34 - daftar pendaftaran milik mahasiswa
    public function index(Request $request)
    {
        $user = $request->user();

        // hanya mahasiswa yang boleh membuka halaman ini
        abort_unless($user->role === User::ROLE_STUDENT, 403);

        $pendaftarans = Pendaftaran::with('beasiswa')
            ->where('user_id', $user->id)   // hanya milik sendiri
            ->latest('tanggal_pengajuan')
            ->get();

        return view('pendaftaran.index', compact('pendaftarans'));
    }

    // PBI #35 - detail pendaftaran + jadwal tahapan seleksi
    public function show(Request $request, Pendaftaran $pendaftaran)
    {
        $user = $request->user();

        abort_unless($user->role === User::ROLE_STUDENT, 403);

        // pendaftaran orang lain dianggap tidak ada (404), supaya ID milik orang lain tidak bisa ditebak
        abort_unless((int) $pendaftaran->user_id === (int) $user->id, 404);

        $tabs = [
            'ringkasan' => 'Ringkasan Pendaftaran',
            'jadwal'    => 'Jadwal Seleksi',
            'progres'   => 'Progres Seleksi',
        ];

        $tab = $request->query('tab');
        if (! is_string($tab) || ! isset($tabs[$tab])) {
            $tab = 'ringkasan';
        }

        $pendaftaran->load('beasiswa.tahapanSeleksi');

        return view('pendaftaran.show', compact('pendaftaran', 'tabs', 'tab'));
    }
}