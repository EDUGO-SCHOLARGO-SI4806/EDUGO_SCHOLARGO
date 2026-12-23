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

    {{-- PBI 36: pesan hasil pembatalan --}}
    @if (session('success') && ! session('dibatalkan'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>
    @endif
    @error('alasan_pembatalan')
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    @php
        // Pendaftaran aktif dan riwayat (dibatalkan) memakai bentuk kartu yang sama.
        $tanggal = fn ($nilai) => $nilai ? $nilai->copy()->locale('id')->translatedFormat('d F Y') : '-';
        $kartu = $applications->toBase()->map(fn ($a) => [
            'nama' => $a->scholarship?->name ?? 'Program Beasiswa',
            'penyelenggara' => $a->scholarship?->organizer ?? '-',
            'tanggal' => $tanggal($a->submitted_at ?? $a->created_at),
            'status' => $a->studentStatusLabel(),
            'gaya' => $a->studentStatusBadgeStyle(),
            'batal' => $bisaDibatalkan->get($a->scholarship_id),
            'detail' => route('student.applications.show', $a),
        ])->concat($riwayat->toBase()->map(fn ($p) => [
            'nama' => $p->beasiswa?->nama ?? 'Program Beasiswa',
            'penyelenggara' => $p->beasiswa?->penyelenggara ?? '-',
            'tanggal' => $tanggal($p->tanggal_pengajuan),
            'status' => $p->status_label,
            'gaya' => match ($p->status) {
                'menunggu_verifikasi' => 'bg-amber-50 text-amber-700 border-amber-200',
                'dalam_seleksi' => 'bg-blue-50 text-blue-700 border-blue-200',
                'lolos' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'dibatalkan', 'tidak_lolos' => 'bg-rose-50 text-rose-700 border-rose-200',
                default => 'bg-gray-50 text-gray-600 border-gray-200',
            },
            'batal' => $bisaDibatalkan->get($p->beasiswa_id),
            'detail' => route('pendaftaran.show', $p),
        ]));
    @endphp

    @if ($kartu->isEmpty())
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
            @foreach ($kartu as $k)
                <div class="bg-white rounded-2xl border border-gray-200/90 shadow-xs p-5 flex flex-col justify-between gap-4 hover:border-brand-300 transition">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-base font-bold text-navy-900 leading-snug truncate">
                                {{ $k['nama'] }}
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5 truncate">
                                {{ $k['penyelenggara'] }}
                            </p>
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] text-gray-400">Tanggal pengajuan</p>
                            <p class="text-xs sm:text-sm font-bold text-navy-900 mt-0.5">{{ $k['tanggal'] }}</p>
                        </div>

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $k['gaya'] }}">
                            {{ $k['status'] }}
                        </span>

                        <div class="flex items-center gap-2">
                            {{-- PBI 36: hanya untuk yang belum diverifikasi --}}
                            @if ($k['batal'])
                                <button type="button"
                                        class="js-buka-batal inline-flex items-center justify-center px-4 py-2 rounded-lg border border-rose-200 bg-white text-rose-700 text-xs sm:text-sm font-semibold hover:bg-rose-50 transition"
                                        data-action="{{ route('pendaftaran.batal', $k['batal']) }}"
                                        data-nama="{{ $k['nama'] }}">Batalkan</button>
                            @endif
                            <a href="{{ $k['detail'] }}"
                               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-brand-600 text-white text-xs sm:text-sm font-semibold hover:bg-brand-700 transition">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="text-xs text-gray-500 pt-1">
            Menampilkan {{ $kartu->count() }} pendaftaran
        </p>
    @endif

    {{-- PBI 36: satu pop-up konfirmasi dipakai bersama oleh semua kartu --}}
    <dialog id="dialog-batal" aria-labelledby="judul-batal"
            class="m-auto w-[min(460px,calc(100%-32px))] rounded-2xl p-6 text-navy-900 backdrop:bg-navy-900/50">
        <form method="POST" id="form-batal" action="">
            @csrf
            @method('PATCH')
            <h3 id="judul-batal" class="text-lg font-bold">Batalkan pendaftaran ini?</h3>
            <p class="text-sm text-gray-500 mt-2">Pendaftaran ke <b id="nama-batal"></b> akan dibatalkan dan tidak diproses lagi oleh penyelenggara. Kamu masih bisa mendaftar ulang selama periode pendaftaran masih dibuka.</p>
            <label for="alasan_pembatalan" class="block text-sm font-medium mt-4 mb-1.5">Alasan pembatalan (opsional)</label>
            <textarea id="alasan_pembatalan" name="alasan_pembatalan" maxlength="500" rows="3"
                      class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm"
                      placeholder="Contoh: Saya sudah diterima di beasiswa lain"></textarea>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" id="btn-tutup-batal" class="px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium hover:bg-gray-50">Kembali</button>
                <button type="submit" id="btn-konfirmasi-batal" class="px-4 py-2 rounded-lg bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700">Ya, Batalkan</button>
            </div>
        </form>
    </dialog>
</main>
@include('partials.popup-dihapus')
<script>
    (function () {
        const dialog = document.getElementById('dialog-batal');

        document.querySelectorAll('.js-buka-batal').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('form-batal').action = btn.dataset.action;
                document.getElementById('nama-batal').textContent = btn.dataset.nama;
                document.getElementById('alasan_pembatalan').value = '';
                dialog.showModal();
            });
        });

        document.getElementById('btn-tutup-batal').addEventListener('click', function () {
            dialog.close();
        });
    })();
</script>
</body>
</html>
