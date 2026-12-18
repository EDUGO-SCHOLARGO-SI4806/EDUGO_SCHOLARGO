<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    /**
     * PBI-41: ringkasan pendaftar per status untuk Admin.
     */
    public function index()
    {
        $rows = $this->registrationSummary();

        $totals = [
            'total'    => $rows->sum(fn ($r) => $r['draft'] + $r['diproses'] + $r['diterima'] + $r['ditolak']),
            'draft'    => $rows->sum('draft'),
            'diproses' => $rows->sum('diproses'),
            'diterima' => $rows->sum('diterima'),
            'ditolak'  => $rows->sum('ditolak'),
        ];

        return view('admin.dashboard', [
            'rows'   => $rows,
            'totals' => $totals,
        ]);
    }

    /**
     * Sumber data rekap pendaftar per beasiswa.
     *
     * Kontrak: kembalikan Collection berisi array dengan kunci
     *   scholarship_id (int), nama (string), draft, diproses, diterima, ditolak (int).
     *
     * TODO PBI 22: ganti isi method ini dengan query ke tabel pendaftaran
     * (groupBy beasiswa dan status), lalu petakan status ke empat nilai di atas.
     */
    private function registrationSummary(): Collection
    {
        // Mode demo (hanya lokal): /admin/dashboard?demo=1
        if (app()->environment('local') && request()->boolean('demo')) {
            return Beasiswa::orderBy('id')->take(5)->get()->map(fn ($b) => [
                'scholarship_id' => $b->id,
                'nama'           => $b->nama,
                'draft'          => ($b->id * 2) % 5,
                'diproses'       => ($b->id * 3) % 7 + 1,
                'diterima'       => ($b->id * 5) % 4,
                'ditolak'        => ($b->id * 7) % 3,
            ]);
        }

        return collect();
    }
}