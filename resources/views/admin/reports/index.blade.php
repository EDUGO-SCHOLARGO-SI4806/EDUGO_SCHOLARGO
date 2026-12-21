@extends('layouts.admin')

@section('title', 'Laporan Pendaftaran')
@section('breadcrumb', 'Laporan Pendaftaran')

@section('content')
    @php
        $exportParams = array_filter($filters) + ($demo ? ['demo' => 1] : []);
        $badge = [
            'draft'    => 'bg-gray-100 text-gray-700',
            'diproses' => 'bg-yellow-100 text-yellow-800',
            'diterima' => 'bg-green-100 text-green-700',
            'ditolak'  => 'bg-red-100 text-red-700',
        ];
    @endphp

    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Statistik dan Laporan Pendaftaran</h1>
            <p class="mt-1 text-sm text-gray-500">Pantau jumlah dan status pendaftar beasiswa, lalu unduh laporannya.</p>
        </div>

        <a href="{{ route('admin.reports.export', $exportParams) }}"
           class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
            Ekspor CSV
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">{{ $errors->first() }}</div>
    @endif

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.reports.index') }}"
          class="mb-6 grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 md:grid-cols-[1fr_160px_160px_160px_auto]">
        @if ($demo)
            <input type="hidden" name="demo" value="1">
        @endif

        <select name="beasiswa" class="rounded-xl border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua beasiswa</option>
            @foreach ($beasiswaOptions as $id => $nama)
                <option value="{{ $id }}" @selected((string) ($filters['beasiswa'] ?? '') === (string) $id)>{{ $nama }}</option>
            @endforeach
        </select>

        <select name="status" class="rounded-xl border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua status</option>
            @foreach ($statusLabels as $value => $label)
                <option value="{{ $value }}" @selected(($filters['status'] ?? null) === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <input type="date" name="dari" value="{{ $filters['dari'] }}" title="Dari tanggal"
               class="rounded-xl border border-gray-300 px-3 py-2 text-sm">
        <input type="date" name="sampai" value="{{ $filters['sampai'] }}" title="Sampai tanggal"
               class="rounded-xl border border-gray-300 px-3 py-2 text-sm">

        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Terapkan</button>
            @if (array_filter($filters))
                <a href="{{ route('admin.reports.index', $demo ? ['demo' => 1] : []) }}"
                   class="rounded-xl border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Reset</a>
            @endif
        </div>
    </form>

    {{-- Statistik utama --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Pendaftar</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $total }}</p>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-800">Diterima</p>
            <p class="mt-2 text-3xl font-bold text-emerald-900">{{ $perStatus['diterima'] }}</p>
        </div>
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-red-800">Ditolak</p>
            <p class="mt-2 text-3xl font-bold text-red-900">{{ $perStatus['ditolak'] }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Tingkat Penerimaan</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $acceptanceRate }}%</p>
            <p class="mt-1 text-xs text-gray-400">Diterima dibanding yang sudah diputuskan</p>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="mb-6 grid gap-4 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <h2 class="mb-4 text-base font-semibold text-gray-900">Sebaran per Status</h2>
            @php
                $barColor = ['draft' => 'bg-gray-400', 'diproses' => 'bg-yellow-400', 'diterima' => 'bg-emerald-500', 'ditolak' => 'bg-red-400'];
            @endphp
            <div class="space-y-3">
                @foreach ($statusLabels as $key => $label)
                    @php($pct = $total > 0 ? round($perStatus[$key] / $total * 100) : 0)
                    <div>
                        <div class="mb-1 flex justify-between text-xs text-gray-600">
                            <span>{{ $label }}</span>
                            <span>{{ $perStatus[$key] }} ({{ $pct }}%)</span>
                        </div>
                        <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full {{ $barColor[$key] }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <h2 class="mb-4 text-base font-semibold text-gray-900">Tren Pendaftaran 6 Bulan Terakhir</h2>
            {{-- Tinggi batang dalam piksel (maks 120px) agar tidak bergantung pada tinggi induk --}}
            <div class="flex items-end gap-3" style="height: 150px;">
                @foreach ($trend as $point)
                    @php($barHeight = $point['count'] > 0 ? max(6, (int) round($point['count'] / $trendMax * 120)) : 2)
                    <div class="flex flex-1 flex-col items-center justify-end">
                        <span class="mb-1 text-xs font-medium text-gray-600">{{ $point['count'] }}</span>
                        <div class="w-full rounded-t-lg {{ $point['count'] > 0 ? 'bg-emerald-500' : 'bg-gray-200' }}"
                             style="height: {{ $barHeight }}px;"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-3">
                @foreach ($trend as $point)
                    <span class="flex-1 text-center text-[11px] text-gray-500">{{ $point['label'] }}</span>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Rekap per beasiswa --}}
    <h2 class="mb-3 text-lg font-semibold text-gray-900">Rekap per Beasiswa</h2>
    <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-3">Beasiswa</th>
                    <th class="px-4 py-3 text-center">Draft</th>
                    <th class="px-4 py-3 text-center">Diproses</th>
                    <th class="px-4 py-3 text-center">Diterima</th>
                    <th class="px-4 py-3 text-center">Ditolak</th>
                    <th class="px-4 py-3 text-center">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($perBeasiswa as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $row['nama'] }}</td>
                        <td class="px-4 py-3 text-center">{{ $row['draft'] }}</td>
                        <td class="px-4 py-3 text-center">{{ $row['diproses'] }}</td>
                        <td class="px-4 py-3 text-center">{{ $row['diterima'] }}</td>
                        <td class="px-4 py-3 text-center">{{ $row['ditolak'] }}</td>
                        <td class="px-4 py-3 text-center font-semibold">{{ $row['total'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada data untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Laporan detail --}}
    <h2 class="mb-3 text-lg font-semibold text-gray-900">Laporan Detail Pendaftar</h2>
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Mahasiswa</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Beasiswa</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($items as $r)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">{{ $items->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3 font-medium">{{ $r['mahasiswa'] }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $r['email'] }}</td>
                        <td class="px-4 py-3">{{ $r['beasiswa'] }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge[$r['status']] ?? 'bg-gray-100 text-gray-700' }}">{{ $statusLabels[$r['status']] ?? $r['status'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $r['tanggal']?->translatedFormat('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                            Belum ada data pendaftaran.
                            @if (app()->environment('local') && ! $demo)
                                <a href="{{ route('admin.reports.index', ['demo' => 1]) }}" class="font-medium text-emerald-700 hover:underline">Lihat contoh data</a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $items->links() }}</div>
@endsection