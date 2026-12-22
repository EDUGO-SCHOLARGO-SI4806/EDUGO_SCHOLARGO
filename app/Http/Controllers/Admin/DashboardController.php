<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Support\Collection;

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
     * Dibaca dari tabel pendaftaran asli, scholarship_applications (PBI-22).
     */
    private function registrationSummary(): Collection
    {
        $counts = ScholarshipApplication::query()
            ->selectRaw('scholarship_id, status, COUNT(*) as jumlah')
            ->groupBy('scholarship_id', 'status')
            ->get();

        $names = Scholarship::whereIn('id', $counts->pluck('scholarship_id')->unique())
            ->pluck('name', 'id');

        return $counts
            ->groupBy('scholarship_id')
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
                    $row[$item->statusRingkas()] += (int) $item->jumlah;
                }

                $row['total'] = $row['draft'] + $row['diproses'] + $row['diterima'] + $row['ditolak'];

                return $row;
            })
            ->sortByDesc('total')
            ->values();
    }
}