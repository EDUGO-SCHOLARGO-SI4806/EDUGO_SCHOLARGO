<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\ScholarshipRegistration;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    private const STATUS_LABELS = [
        'draft'    => 'Draft',
        'diproses' => 'Diproses',
        'diterima' => 'Diterima',
        'ditolak'  => 'Ditolak',
    ];

    private const PER_PAGE = 10;

    /**
     * PBI-42: statistik dan laporan pendaftaran.
     */
    public function index(Request $request)
    {
        $filters = $this->validatedFilters($request);

        $all = $this->loadRegistrations();
        $data = $this->applyFilters($all, $filters);

        // Statistik utama
        $total = $data->count();
        $perStatus = [];
        foreach (self::STATUS_LABELS as $key => $label) {
            $perStatus[$key] = $data->where('status', $key)->count();
        }

        $decided = $perStatus['diterima'] + $perStatus['ditolak'];
        $acceptanceRate = $decided > 0 ? round($perStatus['diterima'] / $decided * 100) : 0;

        // Rekap per beasiswa
        $perBeasiswa = $data->groupBy('scholarship_id')->map(function (Collection $group) {
            $row = [
                'nama'  => $group->first()['beasiswa'],
                'total' => $group->count(),
            ];
            foreach (self::STATUS_LABELS as $key => $label) {
                $row[$key] = $group->where('status', $key)->count();
            }

            return $row;
        })->sortByDesc('total')->values();

        // Tren 6 bulan terakhir
        $trend = collect(range(5, 0))->map(function ($i) use ($data) {
            $month = now()->startOfMonth()->subMonths($i);

            return [
                'label' => $month->translatedFormat('M Y'),
                'count' => $data->filter(fn ($r) => $r['tanggal'] && $r['tanggal']->format('Y-m') === $month->format('Y-m'))->count(),
            ];
        });

        // Paginasi laporan detail
        $page = max(1, (int) $request->query('page', 1));
        $items = new LengthAwarePaginator(
            $data->forPage($page, self::PER_PAGE)->values(),
            $data->count(),
            self::PER_PAGE,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.reports.index', [
            'filters'         => $filters,
            'demo'            => $this->isDemo(),
            'beasiswaOptions' => $all->pluck('beasiswa', 'scholarship_id')->unique()->sort(),
            'statusLabels'    => self::STATUS_LABELS,
            'total'           => $total,
            'perStatus'       => $perStatus,
            'acceptanceRate'  => $acceptanceRate,
            'perBeasiswa'     => $perBeasiswa,
            'trend'           => $trend,
            'trendMax'        => max(1, $trend->max('count')),
            'items'           => $items,
        ]);
    }

    /**
     * PBI-42: ekspor laporan ke CSV (mengikuti filter yang aktif).
     */
    public function export(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $data = $this->applyFilters($this->loadRegistrations(), $filters);

        $filename = 'laporan-pendaftaran-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
            fputcsv($out, ['No', 'Mahasiswa', 'Email', 'Beasiswa', 'Status', 'Tanggal Daftar']);

            foreach ($data->values() as $i => $r) {
                fputcsv($out, [
                    $i + 1,
                    $r['mahasiswa'],
                    $r['email'],
                    $r['beasiswa'],
                    self::STATUS_LABELS[$r['status']] ?? $r['status'],
                    $r['tanggal']?->format('Y-m-d'),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validatedFilters(Request $request): array
    {
        $validated = $request->validate([
            'beasiswa' => ['nullable', 'integer'],
            'status'   => ['nullable', Rule::in(array_keys(self::STATUS_LABELS))],
            'dari'     => ['nullable', 'date'],
            'sampai'   => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        return [
            'beasiswa' => $validated['beasiswa'] ?? null,
            'status'   => $validated['status'] ?? null,
            'dari'     => $validated['dari'] ?? null,
            'sampai'   => $validated['sampai'] ?? null,
        ];
    }

    private function applyFilters(Collection $data, array $filters): Collection
    {
        return $data
            ->when($filters['beasiswa'], fn ($c, $v) => $c->where('scholarship_id', (int) $v))
            ->when($filters['status'], fn ($c, $v) => $c->where('status', $v))
            ->when($filters['dari'], fn ($c, $v) => $c->filter(fn ($r) => $r['tanggal'] && $r['tanggal']->toDateString() >= $v))
            ->when($filters['sampai'], fn ($c, $v) => $c->filter(fn ($r) => $r['tanggal'] && $r['tanggal']->toDateString() <= $v))
            ->sortByDesc('tanggal')
            ->values();
    }

    private function isDemo(): bool
    {
        return app()->environment('local') && request()->boolean('demo');
    }

    /**
     * Sumber data pendaftaran (semua mahasiswa, semua beasiswa).
     *
     * Kontrak: kembalikan Collection berisi array dengan kunci
     *   scholarship_id (int), beasiswa (string), mahasiswa (string), email (string),
     *   status ('draft'|'diproses'|'diterima'|'ditolak'), tanggal (Carbon|null).
     *
     * Saat ini membaca tabel sementara scholarship_registrations.
     * TODO PBI 22: selaraskan dengan tabel pendaftaran asli saat sudah masuk ke main.
     */
    private function loadRegistrations(): Collection
    {
        // Mode demo (hanya lokal): /admin/reports?demo=1
        if ($this->isDemo()) {
            return $this->demoRegistrations();
        }

        if (! Schema::hasTable('scholarship_registrations')) {
            return collect();
        }

        return ScholarshipRegistration::query()
            ->with([
                'user:id,name,email',
                'beasiswa' => fn ($q) => $q->withTrashed()->select('id', 'nama'),
            ])
            ->get()
            ->map(fn (ScholarshipRegistration $r) => [
                'scholarship_id' => $r->beasiswa_id,
                'beasiswa'       => $r->beasiswa?->nama ?? '(beasiswa dihapus)',
                'mahasiswa'      => $r->user?->name ?? '-',
                'email'          => $r->user?->email ?? '-',
                'status'         => $r->status,
                'tanggal'        => $r->submitted_at ?? $r->created_at,
            ]);
    }

    private function demoRegistrations(): Collection
    {
        $beasiswas = Beasiswa::orderBy('id')->take(5)->get();

        if ($beasiswas->isEmpty()) {
            return collect();
        }

        $names = ['Budi Santoso', 'Citra Lestari', 'Dimas Pratama', 'Eka Putri',
                  'Fajar Nugroho', 'Gita Anggraini', 'Hendra Wijaya', 'Indah Permata'];
        $statuses = ['diterima', 'diproses', 'draft', 'ditolak', 'diproses', 'diterima', 'diproses', 'ditolak'];

        return collect(range(0, 23))->map(function ($i) use ($beasiswas, $names, $statuses) {
            $name = $names[$i % 8];
            $b = $beasiswas[$i % $beasiswas->count()];

            return [
                'scholarship_id' => $b->id,
                'beasiswa'       => $b->nama,
                'mahasiswa'      => $name,
                'email'          => strtolower(strtok($name, ' ')).'@mahasiswa.test',
                'status'         => $statuses[($i * 3 + intdiv($i, 5)) % 8],
                'tanggal'        => now()->subDays($i * 6 + 2),
            ];
        });
    }
}