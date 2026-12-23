@extends('layouts.admin')

@section('title', $scholarship->name . ' – Detail Beasiswa')
@section('breadcrumb', 'Detail Beasiswa')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center gap-2.5">
            <span class="font-bold">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div>
        <a href="{{ route('admin.scholarships.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke daftar beasiswa</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 md:p-8 space-y-6">

            @if ($scholarship->poster)
                <div class="w-full max-h-96 bg-gray-50 rounded-xl border border-gray-200 overflow-hidden flex items-center justify-center">
                    <img src="{{ asset('storage/' . $scholarship->poster) }}"
                         alt="Poster {{ $scholarship->name }}"
                         class="max-h-96 w-full object-contain block"
                         onerror="this.style.display='none'; document.getElementById('no-poster-fallback').style.display='flex';">
                    <div id="no-poster-fallback" class="hidden py-12 px-6 text-center text-gray-400 text-sm flex-col items-center gap-2">
                        <span>File gambar tidak ditemukan di storage</span>
                    </div>
                </div>
            @endif

            <!-- Header: Judul & Status -->
            <div class="flex items-start justify-between gap-4 pb-5 border-b border-gray-100">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $scholarship->name }}</h1>
                    <p class="text-sm text-gray-500 mt-1">{{ $scholarship->organizer_name }}</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border shrink-0 {{ $scholarship->status === 'published' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-100 text-gray-600 border-gray-200' }}">
                    {{ ucfirst($scholarship->status ?? 'Draft') }}
                </span>
            </div>

            <!-- Informasi Utama -->
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Jenjang Pendidikan</dt>
                    <dd class="text-sm font-bold text-brand-700 mt-1">{{ $scholarship->level ?? '-' }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Kategori</dt>
                    <dd class="text-sm font-semibold text-gray-900 mt-1">{{ $scholarship->category ?? '-' }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Nominal Bantuan</dt>
                    <dd class="text-sm font-semibold text-gray-900 mt-1">
                        @if ($scholarship->amount)
                            Rp {{ number_format($scholarship->amount, 0, ',', '.') }}
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Kuota Penerima</dt>
                    <dd class="text-sm font-semibold text-gray-900 mt-1">
                        @if ($scholarship->quota)
                            {{ number_format($scholarship->quota, 0, ',', '.') }} orang
                        @else
                            Tidak terbatas
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Tanggal Mulai</dt>
                    <dd class="text-sm font-semibold text-gray-900 mt-1">{{ $scholarship->start_date?->format('d M Y') ?? '-' }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Deadline Pendaftaran</dt>
                    <dd class="text-sm font-semibold text-gray-900 mt-1">{{ $scholarship->end_date?->format('d M Y') ?? '-' }}</dd>
                </div>
            </dl>

            <!-- Deskripsi -->
            <div class="pt-2">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Deskripsi Beasiswa</h2>
                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $scholarship->description }}</p>
            </div>

            <!-- Persyaratan & Kuota -->
            <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-emerald-800">Persyaratan &amp; Kuota</span>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('requirements.edit', $scholarship->id) }}"
                           class="text-xs font-semibold text-emerald-700 hover:underline">
                            Atur Persyaratan &rarr;
                        </a>
                        {{-- PBI 35: jadwal tahapan seleksi --}}
                        <a href="{{ route('admin.jadwal-seleksi.index', $scholarship) }}"
                           class="text-xs font-semibold text-emerald-700 hover:underline">
                            Atur Jadwal Seleksi &rarr;
                        </a>
                    </div>
                </div>
                <div class="text-xs text-gray-700 flex flex-wrap gap-x-6 gap-y-1">
                    <div>Min. IPK: <strong class="text-gray-900">{{ $scholarship->requirement?->min_gpa ? number_format($scholarship->requirement->min_gpa, 2) : 'Belum diatur' }}</strong></div>
                    <div>Min. Semester: <strong class="text-gray-900">{{ $scholarship->requirement?->min_semester ? 'Semester ' . $scholarship->requirement->min_semester : 'Belum diatur' }}</strong></div>
                    <div>Dokumen Wajib: <strong class="text-gray-900">{{ $scholarship->requiredDocuments?->count() ?? 0 }} berkas</strong></div>
                </div>
            </div>

            @if ($scholarship->source_url)
                <div class="pt-3 border-t border-gray-100">
                    <a href="{{ $scholarship->source_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:underline">
                        <span>Buka Halaman Resmi Beasiswa</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            @endif

            <!-- Footer Aksi -->
            <div class="pt-5 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('admin.scholarships.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    &larr; Kembali
                </a>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('applicants.index', array_filter(['scholarship_id' => $matchingScholarshipId ?? null])) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Lihat Pendaftar ({{ $applicantCount ?? 0 }})</span>
                    </a>

                    <a href="{{ route('admin.scholarships.edit', $scholarship) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-semibold hover:bg-emerald-600 hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        <span>Edit Beasiswa</span>
                    </a>

                    <form method="POST" action="{{ route('admin.scholarships.destroy', $scholarship) }}" id="delete-form-show" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDeleteShow()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-rose-50 text-rose-600 border border-rose-200 text-sm font-semibold hover:bg-rose-600 hover:text-white transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <polyline points="3 6 5 6 21 6" />
                                <path d="M19 6l-1 14H6L5 6" />
                                <path d="M10 11v6" />
                                <path d="M14 11v6" />
                                <path d="M9 6V4h6v2" />
                            </svg>
                            <span>Hapus Beasiswa</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDeleteShow() {
        const nama = @json($scholarship->nama ?? $scholarship->name);
        if (confirm(`Yakin ingin menghapus beasiswa "${nama}"?\n\nData akan dipindahkan ke Arsip Beasiswa (soft delete) dan dapat dipulihkan kembali.`)) {
            document.getElementById('delete-form-show').submit();
        }
    }
</script>
@endpush
