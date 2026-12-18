@extends('layouts.admin')

@section('title', 'Dashboard Pendaftar')
@section('breadcrumb', 'Dashboard Pendaftar')

@section('content')
    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Pendaftar</h1>
            <p class="mt-1 text-sm text-gray-500">Ringkasan pendaftar beasiswa berdasarkan status.</p>
        </div>

        <a href="{{ route('admin.accounts.index') }}"
           class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
            Kelola Akun
        </a>
    </div>

    {{-- Ringkasan per status --}}
    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Pendaftar</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totals['total'] }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Draft</p>
            <p class="mt-2 text-3xl font-bold text-gray-700">{{ $totals['draft'] }}</p>
        </div>
        <div class="rounded-2xl border border-yellow-200 bg-yellow-50 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-yellow-800">Diproses</p>
            <p class="mt-2 text-3xl font-bold text-yellow-900">{{ $totals['diproses'] }}</p>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-800">Diterima</p>
            <p class="mt-2 text-3xl font-bold text-emerald-900">{{ $totals['diterima'] }}</p>
        </div>
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-red-800">Ditolak</p>
            <p class="mt-2 text-3xl font-bold text-red-900">{{ $totals['ditolak'] }}</p>
        </div>
    </div>

    {{-- Rekap per beasiswa --}}
    <h2 class="mb-3 text-lg font-semibold text-gray-900">Pendaftar per Beasiswa</h2>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Beasiswa</th>
                    <th class="px-4 py-3 text-center">Draft</th>
                    <th class="px-4 py-3 text-center">Diproses</th>
                    <th class="px-4 py-3 text-center">Diterima</th>
                    <th class="px-4 py-3 text-center">Ditolak</th>
                    <th class="px-4 py-3 text-center">Total</th>
                    <th class="px-4 py-3">Komposisi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($rows as $row)
                    @php
                        $rowTotal = $row['draft'] + $row['diproses'] + $row['diterima'] + $row['ditolak'];
                        $pct = fn ($n) => $rowTotal > 0 ? round($n / $rowTotal * 100) : 0;
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium">{{ $row['nama'] }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">{{ $row['draft'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">{{ $row['diproses'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">{{ $row['diterima'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-700">{{ $row['ditolak'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-center font-semibold">{{ $rowTotal }}</td>
                        <td class="px-4 py-3">
                            <div class="flex h-2 w-40 overflow-hidden rounded-full bg-gray-100">
                                <div class="bg-gray-400" style="width: {{ $pct($row['draft']) }}%"></div>
                                <div class="bg-yellow-400" style="width: {{ $pct($row['diproses']) }}%"></div>
                                <div class="bg-emerald-500" style="width: {{ $pct($row['diterima']) }}%"></div>
                                <div class="bg-red-400" style="width: {{ $pct($row['ditolak']) }}%"></div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                            Belum ada data pendaftaran.
                            @if (app()->environment('local'))
                                <a href="{{ route('admin.dashboard', ['demo' => 1]) }}" class="font-medium text-emerald-700 hover:underline">Lihat contoh data</a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 flex flex-wrap gap-4 text-xs text-gray-500">
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-gray-400"></span>Draft</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-yellow-400"></span>Diproses</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Diterima</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-red-400"></span>Ditolak</span>
    </div>
@endsection