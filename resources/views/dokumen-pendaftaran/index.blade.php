{{--
    FR-09 Upload Dokumen Persyaratan - Salsabila
    PBI #25 Unggah dokumen wajib + validasi PDF/JPG maks. 2 MB (langkah 2 pendaftaran)
    Lihat & ganti dokumen sebelum dikirim juga ada di halaman ini.
--}}
@extends('layouts.app')

@section('title', 'Upload Dokumen Persyaratan - ScholarGo')

@section('content')
    @php
        $daftarPersyaratan = $pendaftaran->beasiswa->dokumenPersyaratan;
        $jumlahWajib = $pendaftaran->jumlahDokumenWajib();
        $jumlahTerunggah = $pendaftaran->jumlahDokumenWajibTerunggah();
        $persen = $jumlahWajib > 0 ? (int) round($jumlahTerunggah / $jumlahWajib * 100) : 100;
        $bisaUnggah = $pendaftaran->bisaUnggahDokumen();

        // Baris (jenis dokumen) yang terakhir dikirim, untuk menaruh pesan error di tempat yang tepat.
        $idBarisError = (int) old('dokumen_persyaratan_id');
        $errorPunyaBaris = $errors->any() && $daftarPersyaratan->contains('id', $idBarisError);

        $statusBadgeClass = match($pendaftaran->status) {
            'draft' => 'bg-secondary',
            'perlu_revisi' => 'bg-warning text-dark',
            'dikirim' => 'bg-info text-dark',
            'diterima' => 'bg-success',
            'ditolak' => 'bg-danger',
            default => 'bg-secondary',
        };
    @endphp

    <div class="container py-4" style="max-width: 900px;">
        <div class="mb-4">
            @if ($beasiswaDidaftar)
                <a href="{{ route('student.applications.create', $beasiswaDidaftar) }}" class="text-decoration-none d-inline-flex align-items-center gap-1 mb-2" style="color: var(--sg-primary); font-weight: 500;" dusk="kembali-ke-formulir">
                    <i class="bi bi-arrow-left"></i> Kembali ke formulir
                </a>
            @else
                <a href="{{ route('pendaftaran.dokumen.list') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 mb-2" style="color: var(--sg-primary); font-weight: 500;">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dokumen Saya
                </a>
            @endif
            <h1 class="h3 fw-bold mb-1" style="color: var(--sg-secondary);">Upload Dokumen Persyaratan</h1>
            <p class="text-muted mb-0">{{ $pendaftaran->beasiswa->nama }} &middot; {{ $pendaftaran->beasiswa->penyelenggara }}</p>
        </div>

        {{-- Langkah pendaftaran: formulir + semua dokumen dikirim bersamaan di langkah 5 --}}
        @if ($beasiswaDidaftar)
            @include('pendaftaran.langkah', ['aktif' => 2])
        @endif

        {{-- Pesan sukses/gagal sudah ditampilkan oleh layouts.app, jadi tidak diulang di sini. --}}

        @if ($errors->any())
            <div class="alert alert-danger" role="alert" dusk="alert-validasi">
                @if ($errorPunyaBaris)
                    <i class="bi bi-exclamation-circle-fill me-1"></i>
                    Dokumen gagal diunggah. Periksa pesan di bawah, lalu pilih file yang sesuai.
                @else
                    @foreach ($errors->all() as $pesan)
                        <div>{{ $pesan }}</div>
                    @endforeach
                @endif
            </div>
        @endif

        {{-- Ringkasan Progres --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;" dusk="ringkasan-dokumen">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold text-secondary">Status pendaftaran</span>
                    <span class="badge {{ $statusBadgeClass }} px-3 py-2 rounded-pill" dusk="status-pendaftaran">{{ $pendaftaran->labelStatus() }}</span>
                </div>

                @if ($jumlahWajib > 0)
                    <p class="mb-2"><strong>{{ $jumlahTerunggah }} dari {{ $jumlahWajib }}</strong> dokumen wajib sudah diunggah</p>
                    <div class="progress mb-2" style="height: 10px; border-radius: 999px;" aria-hidden="true">
                        <div class="progress-bar {{ $persen >= 100 ? 'bg-success' : '' }}"
                             role="progressbar"
                             style="width: {{ $persen }}%; {{ $persen < 100 ? 'background-color: var(--sg-primary);' : '' }}"></div>
                    </div>
                    @if ($jumlahTerunggah >= $jumlahWajib)
                        <p class="text-success fw-medium small mb-2" dusk="dokumen-lengkap">
                            <i class="bi bi-check-circle-fill me-1"></i> Semua dokumen wajib sudah lengkap.
                        </p>
                    @endif
                @else
                    <p class="mb-2">Beasiswa ini tidak mensyaratkan dokumen wajib.</p>
                @endif

                <p class="text-muted small mb-0" dusk="aturan-file">
                    <i class="bi bi-info-circle me-1"></i> Format yang diterima: PDF atau JPG, ukuran maksimal 2 MB per file.
                </p>

                @unless ($bisaUnggah)
                    <div class="alert alert-info mt-3 mb-0" dusk="info-terkunci">
                        Pendaftaran berstatus <strong>{{ $pendaftaran->labelStatus() }}</strong>. Dokumen terkunci dan tidak dapat diubah.
                    </div>
                @endunless
            </div>
        </div>

        {{-- Daftar Persyaratan Dokumen --}}
        @forelse ($daftarPersyaratan as $persyaratan)
            @php
                $dokumen = $dokumenPerJenis->get($persyaratan->id);
                $errorDiBarisIni = $errorPunyaBaris && $idBarisError === (int) $persyaratan->id;
            @endphp

            <div class="card border-0 shadow-sm mb-3 {{ $errorDiBarisIni ? 'border border-danger' : '' }}"
                 style="border-radius: 12px;"
                 id="dokumen-{{ $persyaratan->id }}"
                 dusk="kartu-dokumen-{{ $persyaratan->id }}">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                        <div>
                            <h2 class="h5 fw-bold mb-1" style="color: var(--sg-secondary);">{{ $persyaratan->nama_dokumen }}</h2>
                            @if ($persyaratan->keterangan)
                                <p class="text-muted small mb-0">{{ $persyaratan->keterangan }}</p>
                            @endif
                        </div>
                        <span class="badge {{ $persyaratan->wajib ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }} rounded-pill px-3 py-2">
                            {{ $persyaratan->wajib ? 'Wajib' : 'Opsional' }}
                        </span>
                    </div>

                    @if ($dokumen)
                        @php
                            $verifBadge = match($dokumen->status_verifikasi) {
                                'valid' => 'bg-success',
                                'tidak_valid' => 'bg-danger',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <div class="bg-light rounded-3 p-3 mt-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-semibold text-dark">
                                        <i class="bi bi-file-earmark-check me-1" style="color: var(--sg-primary);"></i>
                                        {{ $dokumen->nama_file_asli }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ $dokumen->jenisFile() }} &middot; {{ $dokumen->ukuranTerbaca() }} &middot; Versi {{ $dokumen->versi }}
                                        &middot; Diunggah {{ $dokumen->diunggah_pada?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                    </div>
                                </div>
                                <span class="badge {{ $verifBadge }} rounded-pill px-3 py-2" dusk="status-verifikasi-{{ $persyaratan->id }}">
                                    {{ $dokumen->labelStatusVerifikasi() }}
                                </span>
                            </div>

                            @if ($dokumen->catatan_verifikasi)
                                <div class="alert alert-warning py-2 px-3 mt-2 mb-0 small">
                                    <strong>Catatan admin:</strong> {{ $dokumen->catatan_verifikasi }}
                                </div>
                            @endif

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <a href="{{ route('pendaftaran.dokumen.show', [$pendaftaran, $dokumen]) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   dusk="lihat-dokumen-{{ $persyaratan->id }}">
                                    <i class="bi bi-eye me-1"></i> Lihat Detail
                                </a>
                                <a href="{{ route('pendaftaran.dokumen.file', ['pendaftaran' => $pendaftaran, 'dokumen' => $dokumen, 'unduh' => 1]) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   dusk="unduh-dokumen-{{ $persyaratan->id }}">
                                    <i class="bi bi-download me-1"></i> Unduh
                                </a>
                            </div>

                            @if ($bisaUnggah && $dokumen->bisaDiganti())
                                <form action="{{ route('pendaftaran.dokumen.update', [$pendaftaran, $dokumen]) }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      class="mt-3 pt-3 border-top"
                                      dusk="form-ganti-{{ $persyaratan->id }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="dokumen_persyaratan_id" value="{{ $persyaratan->id }}">
                                    <label class="form-label small fw-semibold mb-1" for="file-ganti-{{ $persyaratan->id }}">Ganti file (PDF/JPG, maks. 2 MB)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="file"
                                               class="form-control"
                                               id="file-ganti-{{ $persyaratan->id }}"
                                               name="dokumen"
                                               accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg"
                                               dusk="input-file-{{ $persyaratan->id }}">
                                        <button type="submit"
                                                class="btn text-white"
                                                style="background-color: var(--sg-primary);"
                                                dusk="tombol-ganti-{{ $persyaratan->id }}">
                                            <i class="bi bi-arrow-repeat me-1"></i> Ganti File
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @else
                        @if ($bisaUnggah)
                            <form action="{{ route('pendaftaran.dokumen.store', $pendaftaran) }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  class="mt-3 pt-3 border-top"
                                  dusk="form-unggah-{{ $persyaratan->id }}">
                                @csrf
                                <input type="hidden" name="dokumen_persyaratan_id" value="{{ $persyaratan->id }}">
                                <label class="form-label small fw-semibold mb-1" for="file-unggah-{{ $persyaratan->id }}">Pilih file (PDF/JPG, maks. 2 MB)</label>
                                <div class="input-group">
                                    <input type="file"
                                           class="form-control"
                                           id="file-unggah-{{ $persyaratan->id }}"
                                           name="dokumen"
                                           accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg"
                                           dusk="input-file-{{ $persyaratan->id }}">
                                    <button type="submit"
                                            class="btn text-white"
                                            style="background-color: var(--sg-primary);"
                                            dusk="tombol-unggah-{{ $persyaratan->id }}">
                                        <i class="bi bi-upload me-1"></i> Unggah
                                    </button>
                                </div>
                            </form>
                        @else
                            <p class="text-muted small fst-italic mt-3 mb-0">Belum ada dokumen yang diunggah.</p>
                        @endif
                    @endif

                    @if ($errorDiBarisIni)
                        <div class="text-danger small mt-2" dusk="error-baris-{{ $persyaratan->id }}">
                            @foreach ($errors->all() as $pesan)
                                <div><i class="bi bi-exclamation-circle me-1"></i>{{ $pesan }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4 text-center text-muted">
                    Belum ada jenis dokumen persyaratan yang ditetapkan untuk beasiswa ini.
                </div>
            </div>
        @endforelse

        {{-- Navigasi langkah pendaftaran --}}
        @if ($beasiswaDidaftar)
            <div class="card border-0 shadow-sm mt-4" style="border-radius: 12px;" dusk="navigasi-langkah">
                <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <a href="{{ route('student.applications.create', $beasiswaDidaftar) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke formulir
                    </a>
                    @if ($jumlahTerunggah >= $jumlahWajib)
                        <a href="{{ route('pendaftaran.lampiran.index', $pendaftaran) }}" class="btn text-white" style="background-color: var(--sg-primary);" dusk="lanjut-lampiran">
                            Lanjut: Lampiran Prestasi <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    @else
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary" disabled dusk="lanjut-lampiran-nonaktif">
                                Lanjut: Lampiran Prestasi <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                            <div class="text-muted small mt-1">Unggah semua dokumen wajib dulu untuk lanjut.</div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
