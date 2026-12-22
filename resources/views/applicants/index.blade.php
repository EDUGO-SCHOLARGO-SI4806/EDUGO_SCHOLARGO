@extends('layouts.admin')

@section('title', 'Data Pendaftar Beasiswa')
@section('breadcrumb', 'Data Pendaftar')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 bg-brand-50 text-brand-700 text-xs font-semibold rounded-full mb-2 border border-brand-200">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-600"></span>
                PBI-28 • Kelola Data Pendaftar & Dokumen
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Daftar Pendaftar per Beasiswa</h2>
            <p class="text-sm text-gray-500 mt-1">
                Pantau mahasiswa yang sudah mengirim pendaftaran beserta status pendaftarannya.
            </p>
        </div>

        <form method="GET" action="{{ route('applicants.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="q" value="{{ $search }}">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <label for="scholarship_id" class="sr-only">Program Beasiswa</label>
            <select id="scholarship_id" name="scholarship_id" onchange="this.form.submit()"
                    class="px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm font-medium text-gray-700 bg-white focus:border-brand-500 focus:outline-none">
                <option value="">Semua Program Beasiswa</option>
                @foreach($scholarships as $scholarship)
                    <option value="{{ $scholarship->id }}" @selected($selectedScholarship && $selectedScholarship->id === $scholarship->id)>
                        {{ $scholarship->name }} ({{ $scholarship->submitted_applications_count }})
                    </option>
                @endforeach
            </select>
            @if($selectedScholarship || $search !== '' || $statusFilter !== '')
                <a href="{{ route('applicants.index') }}" class="px-3 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Ringkasan Status Pendaftar -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Total Pendaftar</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $statusCounts['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-blue-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-500">Menunggu</p>
            <p class="text-2xl font-extrabold text-blue-700 mt-1">{{ $statusCounts['submitted'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-indigo-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-indigo-500">Diverifikasi</p>
            <p class="text-2xl font-extrabold text-indigo-700 mt-1">{{ $statusCounts['verified'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-500">Lolos</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $statusCounts['passed'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-rose-500">Tidak Lolos</p>
            <p class="text-2xl font-extrabold text-rose-700 mt-1">{{ $statusCounts['failed'] }}</p>
        </div>
    </div>

    <!-- Tabel Pendaftar -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-semibold text-gray-800 text-sm">
                    {{ $selectedScholarship ? 'Pendaftar ' . $selectedScholarship->name : 'Seluruh Pendaftar Beasiswa' }}
                </h3>
                <span class="text-xs text-gray-400">{{ $applications->total() }} pendaftar</span>
            </div>

            <!-- Form Cari & Filter Status (PBI-30) -->
            <form method="GET" action="{{ route('applicants.index') }}" class="flex flex-wrap items-center gap-2">
                @if($selectedScholarship)
                    <input type="hidden" name="scholarship_id" value="{{ $selectedScholarship->id }}">
                @endif
                <div class="relative">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, atau universitas..."
                           class="h-9 w-full sm:w-64 rounded-xl border border-gray-200 pl-9 pr-3 text-xs outline-none focus:border-brand-500">
                </div>
                <select name="status" onchange="this.form.submit()" class="h-9 rounded-xl border border-gray-200 px-3 text-xs font-medium text-gray-700 bg-white focus:border-brand-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\ScholarshipApplication::STATUS_LABELS as $key => $label)
                        @if($key !== \App\Models\ScholarshipApplication::STATUS_DRAFT)
                            <option value="{{ $key }}" @selected($statusFilter === $key)>{{ $label }}</option>
                        @endif
                    @endforeach
                </select>
                <button type="submit" class="h-9 px-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold transition">
                    Cari
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold tracking-wider">
                        <th class="py-3.5 px-6">Mahasiswa</th>
                        <th class="py-3.5 px-6">Program Beasiswa</th>
                        <th class="py-3.5 px-6">IPK / Semester</th>
                        <th class="py-3.5 px-6">Dokumen</th>
                        <th class="py-3.5 px-6">Tanggal Daftar</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($applications as $application)
                        @php
                            $profile = $application->user?->studentProfile;
                            $docTotal = $application->documents->count();
                            $docValid = $application->documents->filter(function ($doc) {
                                return $doc->is_valid === true || $doc->verification_status === 'valid';
                            })->count();
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-4 px-6">
                                <a href="{{ route('applicants.show', $application) }}" class="font-semibold text-gray-900 hover:text-brand-700 transition">
                                    {{ $application->user?->name ?? '-' }}
                                </a>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $profile?->nim ?? 'NIM belum diisi' }} • {{ $profile?->program_studi ?? '-' }}
                                </p>
                            </td>
                            <td class="py-4 px-6 text-gray-700">
                                {{ $application->scholarship?->name ?? '-' }}
                            </td>
                            <td class="py-4 px-6 text-gray-700">
                                <span class="font-semibold">{{ $profile?->ipk ?? '-' }}</span>
                                <span class="text-xs text-gray-400">/ Smt {{ $profile?->semester ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                    {{ $docTotal }} Berkas
                                    @if($docTotal > 0)
                                        <span class="text-purple-400">• {{ $docValid }} valid</span>
                                    @endif
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-600">
                                {{ $application->submitted_at?->translatedFormat('d M Y') ?? '-' }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $application->statusBadgeClass() }}">
                                    {{ $application->statusLabel() }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="{{ route('applicants.show', $application) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-50 text-brand-700 border border-brand-200 text-xs font-semibold hover:bg-brand-600 hover:text-white transition">
                                    <span>Periksa Berkas</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-gray-400 text-sm">
                                Belum ada mahasiswa yang mengirim pendaftaran{{ $selectedScholarship ? ' untuk beasiswa ini' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $applications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
