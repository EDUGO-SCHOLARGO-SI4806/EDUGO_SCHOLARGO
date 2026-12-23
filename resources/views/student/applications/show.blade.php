<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran - {{ $application->scholarship?->name ?? 'ScholarGO' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                        },
                        navy: {
                            900: '#0f2744',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#f7f9fc] text-navy-900 min-h-screen font-sans antialiased">
@php
    $syncedStatus = $application->syncedStatus();
    $submittedDate = $application->submitted_at ?? $application->created_at;
    $formattedDate = $submittedDate
        ? $submittedDate->copy()->locale('id')->translatedFormat('d F Y')
        : '-';
@endphp

@include('partials.student-header')

<main class="max-w-5xl mx-auto px-6 py-8 space-y-6">
    <div>
        <a href="{{ route('student.applications.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Pendaftaranku</span>
        </a>
    </div>

    <!-- Ringkasan Pendaftaran -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Kode Pendaftaran: {{ $application->registration_code ?? '-' }}
                </p>
                <h1 class="text-2xl font-bold text-navy-900 mt-1">
                    {{ $application->scholarship?->name ?? 'Program Beasiswa' }}
                </h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ $application->scholarship?->organizer ?? '-' }} · Diajukan {{ $formattedDate }}
                </p>
            </div>

            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold border shrink-0 {{ $application->studentStatusBadgeStyle() }}">
                {{ $application->studentStatusLabel() }}
            </span>
        </div>

        @if ($syncedStatus === \App\Enums\ApplicationStatus::Passed->value)
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 space-y-1">
                <p>
                    <strong class="font-semibold">Selamat! Kamu Lolos Seleksi.</strong>
                    Pendaftaranmu telah dinyatakan lolos oleh penyelenggara.
                </p>
                @if ($application->status_note)
                    <p class="text-xs text-emerald-800">
                        <span class="font-semibold">Catatan penyelenggara:</span> {{ $application->status_note }}
                    </p>
                @endif
            </div>
        @elseif ($syncedStatus === \App\Enums\ApplicationStatus::Failed->value)
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 space-y-1">
                <p>
                    <strong class="font-semibold">Tidak Lolos Seleksi:</strong>
                    Pendaftaranmu belum memenuhi kriteria seleksi pada tahap ini.
                </p>
                @if ($application->status_note)
                    <p class="text-xs text-rose-800">
                        <span class="font-semibold">Alasan penyelenggara:</span> {{ $application->status_note }}
                    </p>
                @endif
            </div>
        @elseif ($syncedStatus === \App\Enums\ApplicationStatus::Verified->value)
            <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900 space-y-1">
                <p>
                    <strong class="font-semibold">Dalam Seleksi:</strong> Seluruh dokumen persyaratanmu telah dinyatakan valid oleh penyelenggara. Pantau hasil tiap tahapan di Jadwal &amp; Progres Seleksi.
                </p>
                @if ($application->status_note)
                    <p class="text-xs text-blue-800">
                        <span class="font-semibold">Catatan penyelenggara:</span> {{ $application->status_note }}
                    </p>
                @endif
            </div>
        @endif

        @if ($application->status_changed_at)
            <p class="text-xs text-gray-400">
                Status seleksi terakhir diperbarui pada {{ $application->status_changed_at->copy()->locale('id')->translatedFormat('d F Y, H:i') }}
            </p>
        @endif
    </div>

    @if ($pendaftaran)
        <!-- Lanjutan detail: jadwal & progres seleksi (PBI-35), pembatalan (PBI-36) -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-navy-900">Jadwal &amp; Progres Seleksi</h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Lihat jadwal tiap tahapan beserta hasil seleksimu{{ $pendaftaran->bisaDibatalkan() ? ', atau batalkan pendaftaran ini' : '' }}.
                </p>
            </div>
            <a href="{{ route('pendaftaran.show', [$pendaftaran, 'tab' => 'jadwal']) }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700 transition shrink-0">
                Lihat Jadwal Seleksi
            </a>
        </div>
    @endif

    <!-- Daftar Dokumen & Hasil Verifikasi PBI-31 -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-navy-900">Dokumen Persyaratan</h2>
                <p class="text-xs text-gray-500 mt-0.5">Status keabsahan setiap berkas berdasarkan pemeriksaan penyelenggara.</p>
            </div>
            <span class="text-xs font-medium text-gray-500">{{ $application->documents->count() }} berkas</span>
        </div>

        @if ($application->documents->isEmpty())
            <div class="p-8 text-center text-sm text-gray-500">
                Belum ada dokumen yang tercatat untuk pendaftaran ini.
            </div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach ($application->documents as $doc)
                    @php
                        $isValid = $doc->is_valid;
                        if ($isValid === null && $doc->verification_status === \App\Models\ApplicationDocument::VERIFICATION_VALID) {
                            $isValid = true;
                        } elseif ($isValid === null && $doc->verification_status === \App\Models\ApplicationDocument::VERIFICATION_INVALID) {
                            $isValid = false;
                        }

                        $note = $doc->validation_note ?? $doc->verification_note;
                        $fileName = $doc->original_name ?: basename((string) $doc->file_path);
                    @endphp
                    <div class="p-5 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-gray-50 border border-gray-200 text-brand-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-navy-900">{{ $doc->document_name }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ $fileName }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                @if ($doc->verified_at)
                                    <span class="text-[11px] text-gray-400">
                                        Diperiksa {{ $doc->verified_at->copy()->locale('id')->translatedFormat('d M Y, H:i') }}
                                    </span>
                                @endif

                                @if ($isValid === true)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Valid
                                    </span>
                                @elseif ($isValid === false)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Tidak Valid
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Belum diperiksa
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($isValid === false && $note)
                            <div class="rounded-xl border border-rose-200 bg-rose-50/70 px-4 py-3 text-xs text-rose-800">
                                <span class="font-bold">Catatan revisi penyelenggara:</span> {{ $note }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</main>
</body>
</html>
