@extends('layouts.admin')

@section('title', 'Detail Pendaftar - ' . ($application->user?->name ?? 'Mahasiswa'))
@section('breadcrumb', 'Data Pendaftar / Detail')

@section('content')
@php
    $student = $application->user;
    $profile = $student?->studentProfile;
    $name = $student?->name ?? '-';
    $initials = \Illuminate\Support\Str::of($name)->explode(' ')->take(2)->map(fn($w) => mb_substr($w, 0, 1))->implode('');
    $documents = $application->documents;
@endphp

<div class="max-w-6xl mx-auto space-y-6" x-data="{
    activeDocIndex: 0,
    showPreview: false,
    docs: @js($documents->map(fn($d) => [
        'id' => $d->id,
        'name' => $d->document_name,
        'file' => $d->original_name ?? basename((string) $d->file_path),
        'status' => $d->verificationLabel(),
        'note' => $d->verification_note ?? '',
        'previewUrl' => route('applicants.documents.preview', [$application->id, $d->id]),
        'downloadUrl' => route('applicants.documents.download', [$application->id, $d->id]),
    ])->values())
}">

    <div class="flex items-center justify-between">
        <a href="{{ route('applicants.index', ['scholarship_id' => $application->scholarship_id]) }}"
           class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-brand-600 transition">
            &larr; Kembali ke daftar pendaftar
        </a>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $application->statusBadgeClass() }}">
            {{ $application->statusLabel() }}
        </span>
    </div>

    <!-- Header Profil Pendaftar (PBI-29) -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <span class="grid size-14 place-items-center rounded-full bg-emerald-100 text-base font-bold text-emerald-700 uppercase shrink-0">
                {{ $initials }}
            </span>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $name }}</h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $profile?->kampus ?? '-' }} · {{ $profile?->program_studi ?? '-' }}
                </p>
                <div class="mt-2 flex flex-wrap gap-3 text-xs text-gray-600">
                    <span>NIM: <strong class="text-gray-800">{{ $profile?->nim ?? '-' }}</strong></span>
                    <span>IPK: <strong class="text-emerald-700">{{ $profile?->ipk ?? '-' }}</strong></span>
                    <span>Semester: <strong class="text-gray-800">{{ $profile?->semester ?? '-' }}</strong></span>
                    <span>Beasiswa: <strong class="text-gray-800">{{ $application->scholarship?->name ?? '-' }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Dokumen Persyaratan (2-Kolom sinkron app.tst & siap embed verifikasi Zidan) -->
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="font-bold text-gray-900">Dokumen Persyaratan</h2>
            <p class="mt-1 text-xs text-gray-500">Periksa setiap berkas yang diunggah mahasiswa melalui pratinjau dokumen.</p>
        </div>

        @if($documents->isNotEmpty())
            <div class="grid lg:grid-cols-[.85fr_1.15fr]">
                <!-- Daftar Dokumen Kiri -->
                <div class="border-b border-gray-200 p-4 lg:border-b-0 lg:border-r">
                    <p class="mb-3 px-2 text-[10px] font-bold tracking-wider text-gray-400">DAFTAR DOKUMEN</p>
                    <div class="space-y-2">
                        @foreach($documents as $index => $document)
                            <button type="button"
                                    @click="activeDocIndex = {{ $index }}"
                                    :class="activeDocIndex === {{ $index }} ? 'border-emerald-300 bg-emerald-50' : 'border-transparent hover:bg-gray-50'"
                                    class="flex w-full items-center gap-3 rounded-xl border p-3 text-left transition">
                                <span class="grid size-8 place-items-center rounded-lg bg-white text-emerald-700 border border-gray-100 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <strong class="block truncate text-xs text-gray-900">{{ $document->document_name }}</strong>
                                    <span class="text-[10px] text-gray-400">{{ $document->original_name ?? basename((string) $document->file_path) }}</span>
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $document->verificationBadgeClass() }}">
                                    {{ $document->verificationLabel() }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Detail Dokumen Terpilih & Aksi Preview Kanan -->
                <div class="p-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div>
                            <span class="text-[10px] font-bold tracking-wider text-gray-400">DOKUMEN DIPILIH</span>
                            <h3 class="mt-1 font-bold text-gray-900" x-text="docs[activeDocIndex]?.name"></h3>
                            <p class="text-xs text-gray-500 mt-0.5" x-text="docs[activeDocIndex]?.file"></p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <button type="button" @click="showPreview = true"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 px-3.5 py-2 text-xs font-semibold text-gray-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                <span>Lihat Berkas</span>
                            </button>
                            <a :href="docs[activeDocIndex]?.downloadUrl"
                               class="inline-flex items-center gap-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 px-3.5 py-2 text-xs font-semibold text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    </div>

                    <div class="h-px bg-gray-100"></div>

                    {{-- Slot integrasi partial verifikasi dokumen & status milik Zidan (PBI 31 & 33) --}}
                    @includeIf('applicants.partials._document_verification', ['application' => $application, 'documents' => $documents])
                </div>
            </div>
        @else
            <div class="p-10 text-center text-sm text-gray-400">
                Belum ada dokumen yang diunggah oleh pendaftar ini.
            </div>
        @endif
    </section>

    <!-- Modal Pratinjau Berkas (PBI-29) -->
    <div x-show="showPreview" style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4"
         role="dialog" aria-modal="true">
        <div class="flex h-[90vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-3">
                <div>
                    <strong class="block text-sm text-gray-900" x-text="docs[activeDocIndex]?.name"></strong>
                    <span class="text-[11px] text-gray-500" x-text="docs[activeDocIndex]?.file"></span>
                </div>
                <button type="button" @click="showPreview = false"
                        class="grid size-8 place-items-center rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200"
                        aria-label="Tutup pratinjau">
                    &times;
                </button>
            </div>
            <iframe class="min-h-0 flex-1 bg-gray-200 w-full" :src="showPreview ? docs[activeDocIndex]?.previewUrl : 'about:blank'" title="Pratinjau Dokumen"></iframe>
        </div>
    </div>

</div>
@endsection
