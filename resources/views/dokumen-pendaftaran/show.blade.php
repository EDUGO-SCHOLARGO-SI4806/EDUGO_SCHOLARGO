{{-- FR-09 / PBI #27 - Detail & pratinjau dokumen yang sudah diunggah (Salsabila) --}}
@extends('layouts.app')

@section('title', 'Lihat Dokumen - ScholarGo')

@section('content')
    @php
        $bolehKelola = auth()->user()->can('kelolaDokumen', $pendaftaran);
        // Sebelum dikirim kelola di halaman Dokumen Wajib (#25), sesudahnya di Dokumen yang Dikirim (#27).
        $urlKelola = $pendaftaran->bisaUnggahDokumen()
            ? route('pendaftaran.dokumen.index', $pendaftaran)
            : route('pendaftaran.dokumen-terkirim.index', $pendaftaran);
        $urlFile = route('pendaftaran.dokumen.file', [$pendaftaran, $dokumen]);
        $urlUnduh = route('pendaftaran.dokumen.file', ['pendaftaran' => $pendaftaran, 'dokumen' => $dokumen, 'unduh' => 1]);
        $verifBadge = match($dokumen->status_verifikasi) {
            'valid' => 'bg-success',
            'tidak_valid' => 'bg-danger',
            default => 'bg-secondary',
        };
    @endphp

    <div class="container py-4" style="max-width: 900px;">
        <div class="mb-4">
            <a href="{{ $bolehKelola ? $urlKelola : url('/') }}"
               class="text-decoration-none d-inline-flex align-items-center gap-1 mb-2"
               style="color: var(--sg-primary); font-weight: 500;"
               dusk="kembali">
                <i class="bi bi-arrow-left"></i> {{ $bolehKelola ? 'Kembali ke daftar dokumen' : 'Kembali' }}
            </a>
            <h1 class="h3 fw-bold mb-1" style="color: var(--sg-secondary);">{{ $dokumen->persyaratan->nama_dokumen }}</h1>
            <p class="text-muted mb-0">{{ $pendaftaran->beasiswa->nama }} &middot; Pendaftar: {{ $pendaftaran->user->name }}</p>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-muted small">Nama file</div>
                        <div class="fw-semibold" dusk="detail-nama-file">{{ $dokumen->nama_file_asli }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small">Jenis file</div>
                        <div class="fw-semibold" dusk="detail-jenis-file">{{ $dokumen->jenisFile() }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small">Ukuran</div>
                        <div class="fw-semibold">{{ $dokumen->ukuranTerbaca() }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Diunggah</div>
                        <div class="fw-semibold">{{ $dokumen->diunggah_pada?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Versi</div>
                        <div class="fw-semibold" dusk="detail-versi">{{ $dokumen->versi }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Status verifikasi</div>
                        <div>
                            <span class="badge {{ $verifBadge }} rounded-pill px-3 py-2" dusk="detail-status">
                                {{ $dokumen->labelStatusVerifikasi() }}
                            </span>
                        </div>
                    </div>
                    @if ($dokumen->catatan_verifikasi)
                        <div class="col-12">
                            <div class="alert alert-warning mb-0 py-2 px-3 small">
                                <strong>Catatan admin:</strong> {{ $dokumen->catatan_verifikasi }}
                            </div>
                        </div>
                    @endif
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <a href="{{ $urlUnduh }}"
                       class="btn text-white"
                       style="background-color: var(--sg-primary);"
                       dusk="unduh-dokumen">
                        <i class="bi bi-download me-1"></i> Unduh
                    </a>
                    <a href="{{ $urlFile }}" class="btn btn-outline-secondary" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka di tab baru
                    </a>
                    @if ($bolehKelola && $dokumen->bisaDiganti())
                        <a href="{{ $urlKelola }}#{{ $pendaftaran->bisaUnggahDokumen() ? 'dokumen' : 'modal-dokumen' }}-{{ $dokumen->dokumen_persyaratan_id }}"
                           class="btn btn-outline-primary">
                            <i class="bi bi-arrow-repeat me-1"></i> Ganti File
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 12px;" dusk="pratinjau-dokumen">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3" style="color: var(--sg-secondary);">Pratinjau</h2>
                @if ($dokumen->isPdf())
                    <iframe src="{{ $urlFile }}"
                            title="Pratinjau {{ $dokumen->nama_file_asli }}"
                            class="w-100 border rounded"
                            style="height: 600px;"></iframe>
                @else
                    <div class="text-center">
                        <img src="{{ $urlFile }}"
                             alt="Pratinjau {{ $dokumen->nama_file_asli }}"
                             class="img-fluid rounded border"
                             style="max-height: 600px;">
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
