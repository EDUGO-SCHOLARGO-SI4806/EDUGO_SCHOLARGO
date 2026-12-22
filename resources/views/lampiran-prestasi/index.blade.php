{{--
    FR-09 / PBI #26 - Upload Lampiran Prestasi (opsional) - Salsabila
    Langkah 3 pendaftaran: sertifikat lomba, organisasi, atau penghargaan beserta keterangannya.
--}}
@extends('layouts.app')

@section('title', 'Lampiran Prestasi - ScholarGo')

@section('content')
    @php
        $bisaUbah = $pendaftaran->bisaUnggahDokumen();
        $jumlah = $lampiran->count();
        $masihBisaTambah = $bisaUbah && $jumlah < $maksLampiran;
    @endphp

    <div class="container py-4" style="max-width: 900px;">
        <div class="mb-4">
            <a href="{{ route('pendaftaran.dokumen.index', $pendaftaran) }}" class="text-decoration-none d-inline-flex align-items-center gap-1 mb-2" style="color: var(--sg-primary); font-weight: 500;" dusk="kembali-ke-dokumen">
                <i class="bi bi-arrow-left"></i> {{ $bisaUbah ? 'Kembali ke Dokumen Wajib' : 'Kembali ke Dokumen Pendaftaran' }}
            </a>
            <h1 class="h3 fw-bold mb-1" style="color: var(--sg-secondary);">Lampiran Prestasi <span class="badge bg-secondary-subtle text-secondary align-middle fs-6 rounded-pill">Opsional</span></h1>
            <p class="text-muted mb-0">{{ $pendaftaran->beasiswa->nama }} &middot; {{ $pendaftaran->beasiswa->penyelenggara }}</p>
        </div>

        @if ($beasiswaDidaftar)
            @include('pendaftaran.langkah', ['aktif' => 3])
        @endif

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;" dusk="info-lampiran">
            <div class="card-body p-4">
                <p class="mb-2">
                    Punya sertifikat lomba, pengalaman organisasi, atau penghargaan? Lampirkan di sini supaya penyeleksi
                    bisa melihat prestasimu. Langkah ini <strong>boleh dilewati</strong>.
                </p>
                <p class="text-muted small mb-0" dusk="aturan-lampiran">
                    <i class="bi bi-info-circle me-1"></i>
                    PDF atau JPG, maksimal 2 MB per file, paling banyak {{ $maksLampiran }} lampiran.
                    Sudah ditambahkan: <strong dusk="jumlah-lampiran">{{ $jumlah }} dari {{ $maksLampiran }}</strong>.
                </p>

                @unless ($bisaUbah)
                    <div class="alert alert-info mt-3 mb-0" dusk="info-terkunci">
                        Pendaftaran berstatus <strong>{{ $pendaftaran->labelStatus() }}</strong>. Lampiran terkunci dan tidak dapat diubah.
                    </div>
                @endunless
            </div>
        </div>

        {{-- Daftar lampiran --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3" style="color: var(--sg-secondary);">Lampiran yang sudah ditambahkan</h2>

                @forelse ($lampiran as $item)
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 bg-light rounded-3 p-3 mb-2" dusk="lampiran-{{ $item->id }}">
                        <div>
                            <div class="fw-semibold text-dark">
                                <i class="bi bi-award me-1" style="color: var(--sg-primary);"></i>{{ $item->judul }}
                            </div>
                            @if ($item->keterangan)
                                <div class="small text-secondary">{{ $item->keterangan }}</div>
                            @endif
                            <div class="text-muted small">
                                {{ $item->nama_file_asli }} &middot; {{ $item->jenisFile() }} &middot; {{ $item->ukuranTerbaca() }}
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('pendaftaran.lampiran.file', [$pendaftaran, $item]) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" dusk="lihat-lampiran-{{ $item->id }}">
                                <i class="bi bi-eye me-1"></i> Lihat
                            </a>
                            @if ($bisaUbah)
                                <form action="{{ route('pendaftaran.lampiran.destroy', [$pendaftaran, $item]) }}" method="POST"
                                      onsubmit="return confirm('Hapus lampiran ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" dusk="hapus-lampiran-{{ $item->id }}">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted fst-italic mb-0" dusk="lampiran-kosong">Belum ada lampiran prestasi.</p>
                @endforelse
            </div>
        </div>

        {{-- Form tambah lampiran --}}
        @if ($masihBisaTambah)
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3" style="color: var(--sg-secondary);">Tambah lampiran</h2>

                    <form action="{{ route('pendaftaran.lampiran.store', $pendaftaran) }}" method="POST" enctype="multipart/form-data" dusk="form-lampiran" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="judul" class="form-label fw-semibold">Judul prestasi</label>
                            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" maxlength="150"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   placeholder="Contoh: Juara 1 Lomba Karya Tulis Ilmiah Nasional 2025" dusk="input-judul">
                            @error('judul')<div class="invalid-feedback" dusk="error-judul">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label fw-semibold">Keterangan <span class="text-muted fw-normal">(opsional)</span></label>
                            <textarea id="keterangan" name="keterangan" rows="2" maxlength="255"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Contoh: Diselenggarakan Kemendikbud, tingkat nasional" dusk="input-keterangan">{{ old('keterangan') }}</textarea>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="lampiran" class="form-label fw-semibold">File sertifikat (PDF/JPG, maks. 2 MB)</label>
                            <input type="file" id="lampiran" name="lampiran" accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg"
                                   class="form-control @error('lampiran') is-invalid @enderror" dusk="input-lampiran">
                            @error('lampiran')<div class="invalid-feedback" dusk="error-lampiran">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn text-white" style="background-color: var(--sg-primary);" dusk="tombol-tambah-lampiran">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Lampiran
                        </button>
                    </form>
                </div>
            </div>
        @elseif ($bisaUbah)
            <div class="alert alert-warning" dusk="lampiran-penuh">
                Sudah mencapai batas {{ $maksLampiran }} lampiran. Hapus salah satu untuk menambah yang baru.
            </div>
        @endif

        {{-- Navigasi langkah --}}
        @if ($beasiswaDidaftar)
            <div class="card border-0 shadow-sm" style="border-radius: 12px;" dusk="navigasi-langkah">
                <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <a href="{{ route('pendaftaran.dokumen.index', $pendaftaran) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Dokumen Wajib
                    </a>
                    @if ($jumlah === 0)
                        <a href="{{ route('student.applications.confirm', $beasiswaDidaftar) }}" class="btn btn-outline-primary" dusk="lewati-lampiran">
                            Lewati langkah ini <i class="bi bi-skip-forward ms-1"></i>
                        </a>
                    @else
                        <a href="{{ route('student.applications.confirm', $beasiswaDidaftar) }}" class="btn text-white" style="background-color: var(--sg-primary);" dusk="lanjut-tinjau">
                            Lanjut: Tinjau &amp; Kirim <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
