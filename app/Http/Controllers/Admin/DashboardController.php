<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\ScholarshipRegistration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * PBI-41: dashboard ringkasan pendaftar per status (admin).
     */
    public function index()
    {
        $rows = $this->registrationSummary();

        $totals = [
            'total'    => $rows->sum('total'),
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
     * Ringkasan jumlah pendaftar per beasiswa dan status.
     *
     * Kontrak: Collection berisi array dengan kunci
     *   scholarship_id (int), nama (string), draft, diproses, diterima, ditolak, total (int).
     *
     * Saat ini membaca tabel sementara scholarship_registrations.
     * TODO PBI 22: selaraskan dengan tabel pendaftaran asli saat sudah masuk ke main.
     */
    private function registrationSummary(): Collection
    {
        if (! Schema::hasTable('scholarship_registrations')) {
            return collect();
        }

        $counts = ScholarshipRegistration::query()
            ->selectRaw('beasiswa_id, status, COUNT(*) as jumlah')
            ->groupBy('beasiswa_id', 'status')
            ->get();

        $names = Beasiswa::withTrashed()
            ->whereIn('id', $counts->pluck('beasiswa_id')->unique())
            ->pluck('nama', 'id');

        return $counts
            ->groupBy('beasiswa_id')
            ->map(function (Collection $group, $id) use ($names) {
                $row = [
                    'scholarship_id' => (int) $id,
                    'nama'           => $names[$id] ?? '(beasiswa dihapus)',
                    'draft'          => 0,
                    'diproses'       => 0,
                    'diterima'       => 0,
                    'ditolak'        => 0,
                ];

                foreach ($group as $item) {
                    if (array_key_exists($item->status, $row)) {
                        $row[$item->status] = (int) $item->jumlah;
                    }
                }

                $row['total'] = $row['draft'] + $row['diproses'] + $row['diterima'] + $row['ditolak'];

                return $row;
            })
            ->sortByDesc('total')
            ->values();
    }
}