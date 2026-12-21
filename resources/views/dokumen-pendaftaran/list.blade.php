@extends('layouts.app')

@section('title', 'Dokumen Pendaftaran Saya - ScholarGo')

@section('content')
    <div class="container py-4" style="max-width: 900px;">
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1" style="color: var(--sg-secondary);">Halo, {{ auth()->user()->name }}</h1>
            <p class="text-muted mb-0">Pendaftaran beasiswa kamu. Pilih <strong>Kelola Dokumen</strong> untuk mengunggah berkas persyaratan.</p>
        </div>

        @forelse ($pendaftaranList as $pendaftaran)
            @php
                $wajib = $pendaftaran->jumlahDokumenWajib();
                $terunggah = $pendaftaran->jumlahDokumenWajibTerunggah();
                $badgeClass = match($pendaftaran->status) {
                    'draft' => 'bg-secondary',
                    'perlu_revisi' => 'bg-warning text-dark',
                    'dikirim' => 'bg-info text-dark',
                    'diterima' => 'bg-success',
                    'ditolak' => 'bg-danger',
                    default => 'bg-secondary',
                };
            @endphp

            <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
                <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1" style="color: var(--sg-secondary);">{{ $pendaftaran->beasiswa->nama }}</h2>
                        <p class="text-muted small mb-2">{{ $pendaftaran->beasiswa->penyelenggara }}</p>
                        <div class="small text-secondary">
                            <strong>{{ $terunggah }} dari {{ $wajib }}</strong> dokumen wajib terunggah
                        </div>
                    </div>

                    <div class="d-flex flex-column align-items-end gap-2">
                        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">{{ $pendaftaran->labelStatus() }}</span>
                        <a href="{{ route('pendaftaran.dokumen.index', $pendaftaran) }}"
                           class="btn text-white fw-medium"
                           style="background-color: var(--sg-primary);">
                            <i class="bi bi-folder2-open me-1"></i> Kelola Dokumen
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4 text-center text-muted">
                    Belum ada pendaftaran beasiswa.
                </div>
            </div>
        @endforelse
    </div>
@endsection
