<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaranku - ScholarGO</title>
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
@include('partials.student-header', [
    'searchAction' => route('student.applications.index'),
    'searchValue' => $keyword ?? '',
    'searchLabel' => 'Cari pendaftaranmu',
])

<!-- Main Content -->
<main class="max-w-6xl mx-auto px-6 py-8 space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-navy-900 tracking-tight">Daftar Pendaftaran Saya</h1>
        <p class="text-sm text-gray-500 mt-1">Pantau perkembangan dan status pendaftaran beasiswamu di sini.</p>
    </div>

    @if ($applications->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-12 text-center space-y-3">
            <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h2 class="text-base font-bold text-navy-900">
                {{ ($keyword ?? '') !== '' ? 'Pendaftaran tidak ditemukan' : 'Belum ada pendaftaran beasiswa' }}
            </h2>
            <p class="text-sm text-gray-500 max-w-md mx-auto">
                {{ ($keyword ?? '') !== '' ? 'Tidak ada pendaftaran yang cocok dengan pencarian "' . $keyword . '".' : 'Kamu belum mengajukan pendaftaran beasiswa apa pun. Jelajahi katalog beasiswa untuk mulai mendaftar.' }}
            </p>
            <div class="pt-2">
                <a href="{{ route('beasiswa.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700 transition">
                    Jelajahi Beasiswa
                </a>
            </div>
        </div>
    @else
        <!-- Grid Kartu 2 Kolom -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($applications as $application)
                @php
                    $submittedDate = $application->submitted_at ?? $application->created_at;
                    $formattedDate = $submittedDate
                        ? $submittedDate->copy()->locale('id')->translatedFormat('d F Y')
                        : '-';
                @endphp
                <div class="bg-white rounded-2xl border border-gray-200/90 shadow-xs p-5 flex flex-col justify-between gap-4 hover:border-brand-300 transition">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-base font-bold text-navy-900 leading-snug truncate">
                                {{ $application->scholarship?->name ?? 'Program Beasiswa' }}
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5 truncate">
                                {{ $application->scholarship?->organizer ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] text-gray-400">Tanggal pengajuan</p>
                            <p class="text-xs sm:text-sm font-bold text-navy-900 mt-0.5">{{ $formattedDate }}</p>
                        </div>

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $application->studentStatusBadgeStyle() }}">
                            {{ $application->studentStatusLabel() }}
                        </span>

                        <a href="{{ route('student.applications.show', $application) }}"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-brand-600 text-white text-xs sm:text-sm font-semibold hover:bg-brand-700 transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="text-xs text-gray-500 pt-1">
            Menampilkan {{ $applications->count() }} pendaftaran
        </p>
    @endif

    @if ($riwayatLain > 0)
        <p class="text-sm text-gray-500">
            Ada {{ $riwayatLain }} pendaftaran lain, termasuk yang sudah dibatalkan.
            <a href="{{ route('pendaftaran.index') }}" class="font-semibold text-brand-700 hover:underline">Lihat riwayat</a>
        </p>
    @endif
</main>
</body>
</html>
