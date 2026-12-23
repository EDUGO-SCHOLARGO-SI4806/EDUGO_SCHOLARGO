{{--
    FR-09 - Penanda langkah pendaftaran beasiswa (Salsabila)
    Dipakai di semua langkah pendaftaran. Gayanya ada di pendaftaran/gaya.blade.php.
    Di langkah 1 data pendaftaran belum tentu ada, jadi langkah berikutnya masih terkunci.

    @include('pendaftaran.langkah', ['aktif' => 2, 'pendaftaran' => $pendaftaran, 'beasiswaDidaftar' => $beasiswaDidaftar])
--}}
@php
    $pendaftaran ??= null;
    $lengkap = (bool) $pendaftaran?->dokumenWajibLengkap();
    // Langkah 3 opsional: dianggap selesai kalau sudah ada lampiran.
    $lampiranSelesai = $lengkap && $pendaftaran->lampiranPrestasi()->exists();

    $daftarLangkah = [
        1 => ['label' => 'Isi formulir', 'url' => route('student.applications.create', $beasiswaDidaftar), 'selesai' => true, 'bisa' => true],
        2 => ['label' => 'Dokumen wajib', 'url' => $pendaftaran ? route('pendaftaran.dokumen.index', $pendaftaran) : null, 'selesai' => $lengkap, 'bisa' => (bool) $pendaftaran],
        3 => ['label' => 'Lampiran prestasi', 'url' => $pendaftaran ? route('pendaftaran.lampiran.index', $pendaftaran) : null, 'selesai' => $lampiranSelesai, 'bisa' => $lengkap],
        4 => ['label' => 'Tinjau & kirim', 'url' => route('student.applications.confirm', $beasiswaDidaftar), 'selesai' => false, 'bisa' => $lengkap],
    ];
@endphp

<nav class="sg-langkah" aria-label="Langkah pendaftaran" @if ($pendaftaran) dusk="langkah-pendaftaran" @endif>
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
                        ✓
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
