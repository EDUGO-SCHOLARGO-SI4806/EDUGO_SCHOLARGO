<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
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
}