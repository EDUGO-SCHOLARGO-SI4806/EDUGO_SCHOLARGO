@extends('layouts.admin')

@section('title', 'Dashboard Pendaftar')
@section('breadcrumb', 'Dashboard Pendaftar')

@section('content')
    @php
        $cards = [
            ['key' => 'total',    'label' => 'Total Pendaftar', 'box' => 'border-gray-200 bg-white',          'text' => 'text-gray-500',    'num' => 'text-gray-900'],
            ['key' => 'draft',    'label' => 'Draft',           'box' => 'border-gray-200 bg-gray-50',        'text' => 'text-gray-500',    'num' => 'text-gray-800'],
            ['key' => 'diproses', 'label' => 'Diproses',        'box' => 'border-yellow-200 bg-yellow-50',    'text' => 'text-yellow-800',  'num' => 'text-yellow-900'],
            ['key' => 'diterima', 'label' => 'Diterima',        'box' => 'border-emerald-200 bg-emerald-50',  'text' => 'text-emerald-800', 'num' => 'text-emerald-900'],
            ['key' => 'ditolak',  'label' => 'Ditolak',         'box' => 'border-red-200 bg-red-50',          'text' => 'text-red-800',     'num' => 'text-red-900'],
        ];
    @endphp

    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Pendaftar</h1>
            <p class="mt-1 text-sm text-gray-500">Ringkasan pendaftar beasiswa berdasarkan status.</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.reports.index') }}"
               class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Laporan Lengkap
            </a>
            <a href="{{ route('admin.accounts.index') }}"
               class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Kelola Akun
            </a>
        </div>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($cards as $card)
            <div class="rounded-2xl border p-5 {{ $card['box'] }}">
                <p class="text-xs font-semibold uppercase tracking-wide {{ $card['text'] }}">{{ $card['label'] }}</p>
                <p class="mt-2 text-3xl font-bold {{ $card['num'] }}">{{ $totals[$card['key']] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Tabel per beasiswa --}}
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
                    @php($t = max(1, $row['total']))
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $row['nama'] }}</td>
                        <td class="px-4 py-3 text-center">{{ $row['draft'] }}</td>
                        <td class="px-4 py-3 text-center">{{ $row['diproses'] }}</td>
                        <td class="px-4 py-3 text-center">{{ $row['diterima'] }}</td>
                        <td class="px-4 py-3 text-center">{{ $row['ditolak'] }}</td>
                        <td class="px-4 py-3 text-center font-semibold">{{ $row['total'] }}</td>
                        <td class="px-4 py-3">
                            <div class="flex h-2.5 w-44 overflow-hidden rounded-full bg-gray-100">
                                <div class="bg-gray-400"    style="width: {{ $row['draft'] / $t * 100 }}%"></div>
                                <div class="bg-yellow-400"  style="width: {{ $row['diproses'] / $t * 100 }}%"></div>
                                <div class="bg-emerald-500" style="width: {{ $row['diterima'] / $t * 100 }}%"></div>
                                <div class="bg-red-400"     style="width: {{ $row['ditolak'] / $t * 100 }}%"></div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-500">Belum ada data pendaftaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Legenda --}}
    <div class="mt-3 flex flex-wrap gap-4 text-xs text-gray-500">
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-gray-400"></span>Draft</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-yellow-400"></span>Diproses</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Diterima</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-red-400"></span>Ditolak</span>
    </div>
@endsection