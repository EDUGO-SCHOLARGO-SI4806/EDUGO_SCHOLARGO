{{--
    FR-09 - Penanda langkah pendaftaran beasiswa (Salsabila)
    Dipakai di halaman Dokumen Wajib (#25) dan Lampiran Prestasi (#26).

    @include('pendaftaran.langkah', ['aktif' => 2, 'pendaftaran' => $pendaftaran, 'beasiswaDidaftar' => $beasiswaDidaftar])
--}}
@php
    $lengkap = $pendaftaran->dokumenWajibLengkap();
    // Langkah 3 opsional: dianggap selesai kalau sudah ada lampiran.
    $lampiranSelesai = $lengkap && $pendaftaran->lampiranPrestasi()->exists();

    $daftarLangkah = [
        1 => ['label' => 'Isi formulir', 'url' => route('student.applications.create', $beasiswaDidaftar), 'selesai' => true, 'bisa' => true],
        2 => ['label' => 'Dokumen wajib', 'url' => route('pendaftaran.dokumen.index', $pendaftaran), 'selesai' => $lengkap, 'bisa' => true],
        3 => ['label' => 'Lampiran prestasi', 'url' => route('pendaftaran.lampiran.index', $pendaftaran), 'selesai' => $lampiranSelesai, 'bisa' => $lengkap],
        4 => ['label' => 'Tinjau & kirim', 'url' => route('student.applications.confirm', $beasiswaDidaftar), 'selesai' => false, 'bisa' => $lengkap],
    ];
@endphp

<nav class="sg-langkah mb-4" aria-label="Langkah pendaftaran" dusk="langkah-pendaftaran">
    @foreach ($daftarLangkah as $nomor => $langkah)
        @php
            $kelas = $nomor === $aktif ? 'aktif' : ($langkah['selesai'] ? 'selesai' : '');
            $bisaDiklik = $nomor !== $aktif && $langkah['bisa'];
        @endphp
        @if ($bisaDiklik)
            <a href="{{ $langkah['url'] }}" class="sg-langkah-item {{ $kelas }}" dusk="langkah-{{ $nomor }}">
        @else
            <div class="sg-langkah-item {{ $kelas }} {{ $langkah['bisa'] ? '' : 'terkunci' }}" dusk="langkah-{{ $nomor }}" @if ($nomor === $aktif) aria-current="step" @endif>
        @endif
                <span class="sg-langkah-nomor">
                    @if ($langkah['selesai'] && $nomor !== $aktif)
                        <i class="bi bi-check-lg"></i>
                    @else
                        {{ $nomor }}
                    @endif
                </span>
                <span class="sg-langkah-label">{{ $langkah['label'] }}</span>
        @if ($bisaDiklik)
            </a>
        @else
            </div>
        @endif
    @endforeach
</nav>

@once
    @push('styles')
        <style>
            .sg-langkah { display: flex; gap: .5rem; flex-wrap: wrap; }
            .sg-langkah-item {
                flex: 1 1 0; min-width: 140px; display: flex; align-items: center; gap: .5rem;
                padding: .65rem .8rem; border-radius: 12px; border: 1px solid #e2e8f0;
                background: #fff; color: #64748b; font-size: .85rem; font-weight: 600; text-decoration: none;
            }
            a.sg-langkah-item:hover { border-color: var(--sg-primary); color: var(--sg-primary); }
            .sg-langkah-item.terkunci { opacity: .55; }
            .sg-langkah-item.selesai { color: #047857; border-color: #a7f3d0; }
            .sg-langkah-item.aktif { background: #ecfdf5; border-color: #6ee7b7; color: #047857; }
            .sg-langkah-nomor {
                width: 24px; height: 24px; flex: 0 0 24px; border-radius: 50%;
                display: inline-flex; align-items: center; justify-content: center;
                background: #f1f5f9; font-size: .75rem;
            }
            .sg-langkah-item.selesai .sg-langkah-nomor { background: #d1fae5; }
            .sg-langkah-item.aktif .sg-langkah-nomor { background: var(--sg-primary); color: #fff; }
        </style>
    @endpush
@endonce
