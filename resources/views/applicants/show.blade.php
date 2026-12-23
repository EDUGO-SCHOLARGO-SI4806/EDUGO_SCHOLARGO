@extends('layouts.admin')

@section('title', 'Detail Pendaftar - ' . ($application->user?->name ?? 'Pendaftar'))
@section('breadcrumb', 'Data Pendaftar / Detail')

@section('content')
@php
    $student = $application->user;
    $profile = $student?->studentProfile;
    $displayName = $student?->name ?? 'Pendaftar';

    $words = preg_split('/\s+/', trim($displayName)) ?: ['P'];
    $initials = collect($words)
        ->filter()
        ->take(2)
        ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = 'P';
    }

    $subtitleParts = array_filter([
        $profile?->kampus,
        $profile?->jenjang,
        $profile?->program_studi,
    ]);
    $subtitleText = count($subtitleParts) > 0
        ? implode(' · ', $subtitleParts)
        : 'Profil akademik belum dilengkapi';

    $documentsPayload = $application->documents->map(function ($doc) use ($application) {
        $status = 'pending';
        if ($doc->is_valid === true || $doc->verification_status === 'valid') {
            $status = 'valid';
        } elseif ($doc->is_valid === false || $doc->verification_status === 'invalid') {
            $status = 'invalid';
        }

        $fileName = $doc->original_name ?: basename((string) $doc->file_path);
        $ext = strtoupper(pathinfo($fileName, PATHINFO_EXTENSION) ?: 'PDF');

        return [
            'id'              => $doc->id,
            'document_name'   => $doc->document_name,
            'file_name'       => $fileName,
            'file_ext'        => $ext,
            'mime_type'       => $doc->mime_type ?? 'application/pdf',
            'status'          => $status,
            'validation_note' => $doc->validation_note ?? $doc->verification_note ?? '',
            'verify_url'      => route('admin.documents.verify', $doc->id),
            'preview_url'     => route('admin.documents.preview', $doc->id),
            'download_url'    => route('applicants.documents.download', [$application->id, $doc->id]),
        ];
    })->values();

    $initialDocId = $selectedDocument?->id ?? ($documentsPayload->first()['id'] ?? null);
@endphp

<div class="max-w-6xl mx-auto space-y-6"
     x-data="documentVerifier(@js($documentsPayload), @js($initialDocId), @js(old('validation_note')))">

    <!-- Back Navigation -->
    <div>
        <a href="{{ route('applicants.index', ['scholarship_id' => $application->scholarship_id]) }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke daftar pendaftar</span>
        </a>
    </div>

    <!-- Applicant Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-brand-100 text-brand-800 flex items-center justify-center font-bold text-base shrink-0 border border-brand-200">
                {{ $initials }}
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 leading-tight">{{ $displayName }}</h1>
                <p class="text-sm text-gray-500 mt-0.5">{{ $subtitleText }}</p>
                <div class="mt-1.5 flex flex-wrap gap-3 text-xs text-gray-600">
                    <span>NIM: <strong class="text-gray-800">{{ $profile?->nim ?? '-' }}</strong></span>
                    <span>IPK: <strong class="text-emerald-700">{{ $profile?->ipk ?? '-' }}</strong></span>
                    <span>Semester: <strong class="text-gray-800">{{ $profile?->semester ?? '-' }}</strong></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 text-xs">
            @if($application->scholarship)
                <span class="px-3 py-1.5 rounded-full bg-white border border-gray-200 text-gray-600 font-medium">
                    {{ $application->scholarship->name }}
                </span>
            @endif
            <span class="inline-flex items-center px-3 py-1.5 rounded-full font-semibold border {{ $application->statusBadgeClass() }}">
                {{ $application->statusLabel() }}
            </span>
        </div>
    </div>

    <!-- Flash Success -->
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center gap-2.5">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Server Validation Errors -->
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Card: Dokumen Persyaratan -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-brand-700">Langkah 1</p>
                <h2 class="text-lg font-bold text-gray-900">Seleksi Berkas</h2>
                <p class="text-sm text-gray-500 mt-0.5">Periksa setiap dokumen persyaratan, lalu tandai keabsahannya.</p>
            </div>
            <div class="text-xs font-medium text-gray-500">
                <span class="font-semibold text-emerald-700" x-text="validCount"></span>
                / <span x-text="documents.length"></span> dokumen valid
            </div>
        </div>

        @if ($application->documents->isEmpty())
            <div class="p-10 text-center text-sm text-gray-500">
                Pendaftar ini belum mengunggah dokumen persyaratan.
            </div>
        @else
            <!-- Split Pane -->
            <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-gray-100">
                <!-- Left Column: DAFTAR DOKUMEN -->
                <div class="lg:col-span-5 p-6 space-y-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        DAFTAR DOKUMEN
                    </p>

                    <div class="space-y-2.5">
                        <template x-for="doc in documents" :key="doc.id">
                            <button type="button"
                                    @click="selectDoc(doc.id)"
                                    :class="selectedId === doc.id
                                        ? 'bg-emerald-50/70 border-emerald-400 ring-1 ring-emerald-400/30'
                                        : 'bg-white border-transparent hover:bg-gray-50 hover:border-gray-200'"
                                    class="w-full text-left px-4 py-3.5 rounded-xl border transition flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div :class="selectedId === doc.id ? 'bg-white text-emerald-600 border-emerald-200' : 'bg-gray-50 text-emerald-600 border-gray-200'"
                                         class="w-9 h-9 rounded-lg border flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-900 truncate" x-text="doc.document_name"></p>
                                        <p class="text-xs text-gray-400 truncate mt-0.5" x-text="doc.file_name"></p>
                                    </div>
                                </div>

                                <span class="shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border"
                                      :class="{
                                          'bg-emerald-50 text-emerald-700 border-emerald-200': doc.status === 'valid',
                                          'bg-rose-50 text-rose-700 border-rose-200': doc.status === 'invalid',
                                          'bg-amber-50 text-amber-700 border-amber-200': doc.status === 'pending'
                                      }">
                                    <span class="w-1.5 h-1.5 rounded-full"
                                          :class="{
                                              'bg-emerald-500': doc.status === 'valid',
                                              'bg-rose-500': doc.status === 'invalid',
                                              'bg-amber-500': doc.status === 'pending'
                                          }"></span>
                                    <span x-text="statusLabel(doc.status)"></span>
                                </span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Right Column: DOKUMEN DIPILIH -->
                <div class="lg:col-span-7 p-6 flex flex-col justify-between" x-show="activeDoc">
                    <div class="space-y-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                                    DOKUMEN DIPILIH
                                </p>
                                <h3 class="text-lg font-bold text-gray-900 mt-1" x-text="activeDoc?.document_name"></h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    <span x-text="activeDoc?.file_name"></span> · <span x-text="activeDoc?.file_ext"></span>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button"
                                        @click="openPreview()"
                                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition shadow-xs">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>Lihat Berkas</span>
                                </button>
                                <a :href="activeDoc?.download_url"
                                   class="inline-flex items-center gap-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 px-3.5 py-2 text-xs font-semibold text-white transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    <span>Unduh Berkas</span>
                                </a>
                            </div>
                        </div>

                        <!-- Verification Form -->
                        <form :action="activeDoc?.verify_url" method="POST" x-ref="verifyForm" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="document_id" :value="activeDoc?.id">
                            <input type="hidden" name="is_valid" x-model="submitValidValue">

                            <div>
                                <label for="validation_note" class="block text-sm font-semibold text-gray-800 mb-2">
                                    Catatan verifikasi
                                    <span class="font-normal text-gray-400">(wajib jika tidak valid)</span>
                                </label>
                                <textarea id="validation_note"
                                          name="validation_note"
                                          rows="4"
                                          maxlength="500"
                                          x-model="noteInput"
                                          @input="clientError = ''"
                                          placeholder="Tuliskan alasan dokumen tidak valid..."
                                          class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 focus:outline-none transition"></textarea>

                                <p x-show="clientError"
                                   x-text="clientError"
                                   class="mt-1.5 text-xs font-medium text-rose-600"></p>
                            </div>

                            <div class="pt-2 flex flex-wrap items-center justify-end gap-3">
                                <button type="button"
                                        @click="submitVerification(0)"
                                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-rose-200 bg-rose-50/70 text-sm font-semibold text-rose-600 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    <span>Tandai Tidak Valid</span>
                                </button>

                                <button type="button"
                                        @click="submitVerification(1)"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700 transition shadow-sm shadow-brand-600/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Tandai Valid</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Langkah 2: Tahapan Seleksi (PBI-35) -->
    @include('admin.jadwal-seleksi._hasil')

    <!-- Langkah 3: Status Seleksi Akhir (PBI-33) -->
    @include('admin.applications._status', ['application' => $application])

    <!-- Modal Pratinjau Berkas -->
    <div x-show="previewOpen"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4"
         @keydown.escape.window="previewOpen = false">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 w-full max-w-3xl overflow-hidden"
             @click.away="previewOpen = false">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-4">
                <div>
                    <h4 class="font-bold text-gray-900 text-sm" x-text="activeDoc?.document_name"></h4>
                    <p class="text-xs text-gray-500" x-text="activeDoc?.file_name"></p>
                </div>
                <div class="flex items-center gap-2">
                    <a :href="activeDoc?.preview_url" target="_blank" rel="noopener noreferrer"
                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                        Buka di Tab Baru
                    </a>
                    <button type="button" @click="previewOpen = false"
                            class="p-1.5 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="bg-gray-50 h-[70vh]">
                <iframe :src="previewOpen ? activeDoc?.preview_url : ''"
                        class="w-full h-full border-0"
                        title="Pratinjau Dokumen"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function documentVerifier(documents, initialId, oldNote) {
        return {
            documents: documents,
            selectedId: initialId,
            noteInput: '',
            submitValidValue: '1',
            clientError: '',
            previewOpen: false,

            init() {
                const current = this.activeDoc;
                if (current) {
                    this.noteInput = oldNote !== null && oldNote !== '' ? oldNote : (current.validation_note || '');
                }
            },

            get activeDoc() {
                return this.documents.find(d => d.id === this.selectedId) || this.documents[0] || null;
            },

            get validCount() {
                return this.documents.filter(d => d.status === 'valid').length;
            },

            selectDoc(id) {
                this.selectedId = id;
                this.clientError = '';
                const doc = this.activeDoc;
                this.noteInput = doc ? (doc.validation_note || '') : '';
            },

            statusLabel(status) {
                if (status === 'valid') return 'Valid';
                if (status === 'invalid') return 'Tidak Valid';
                return 'Belum diperiksa';
            },

            openPreview() {
                if (!this.activeDoc) return;
                this.previewOpen = true;
            },

            submitVerification(isValid) {
                this.clientError = '';
                if (isValid === 0 && !this.noteInput.trim()) {
                    this.clientError = 'Catatan verifikasi wajib diisi jika dokumen ditandai tidak valid.';
                    return;
                }
                this.submitValidValue = String(isValid);
                this.$nextTick(() => {
                    this.$refs.verifyForm.submit();
                });
            }
        };
    }
</script>
@endpush
