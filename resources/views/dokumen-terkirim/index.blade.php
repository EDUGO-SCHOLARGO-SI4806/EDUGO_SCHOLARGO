{{--
    FR-09 / PBI #27 - Melihat dan mengganti dokumen yang sudah diunggah - Salsabila
    Halaman "Dokumen yang Dikirim" ala halaman pengumpulan tugas di LMS.
    Klik file -> popup pratinjau. File boleh diganti dari popup selama admin belum memverifikasinya.
--}}
@extends('layouts.app')

@section('title', 'Dokumen yang Dikirim - ScholarGo')

@section('content')
    @php
        $daftarPersyaratan = $pendaftaran->beasiswa->dokumenPersyaratan;
        $idBarisError = (int) old('dokumen_persyaratan_id');
        $errorPunyaBaris = $errors->any() && $daftarPersyaratan->contains('id', $idBarisError);
        $scholarshipId = $pendaftaran->beasiswa->scholarship_id;
        $lampiran = $pendaftaran->lampiranPrestasi;
        $badgeVerifikasi = fn (?string $status) => match ($status) {
            'valid' => 'bg-success',
            'tidak_valid' => 'bg-danger',
            default => 'bg-secondary',
        };
    @endphp

    <div class="container py-4" style="max-width: 960px;">
        <div class="mb-4">
            @if ($scholarshipId && Route::has('student.scholarships.show'))
                <a href="{{ route('student.scholarships.show', $scholarshipId) }}" class="text-decoration-none d-inline-flex align-items-center gap-1 mb-2" style="color: var(--sg-primary); font-weight: 500;" dusk="kembali">
                    <i class="bi bi-arrow-left"></i> Kembali ke detail beasiswa
                </a>
            @else
                <a href="{{ route('pendaftaran.dokumen.list') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 mb-2" style="color: var(--sg-primary); font-weight: 500;" dusk="kembali">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dokumen Saya
                </a>
            @endif
            <h1 class="h3 fw-bold mb-1" style="color: var(--sg-secondary);">Dokumen yang Dikirim</h1>
            <p class="text-muted mb-0">{{ $pendaftaran->beasiswa->nama }} &middot; {{ $pendaftaran->beasiswa->penyelenggara }}</p>
        </div>

        {{-- Ringkasan pengumpulan (seperti status tugas di LMS) --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;" dusk="ringkasan-pengumpulan">
            <div class="card-body p-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="text-muted small">Status pengumpulan</div>
                        <div class="fw-bold text-success" dusk="status-pengumpulan"><i class="bi bi-check-circle-fill me-1"></i> Diserahkan</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Dikirim pada</div>
                        <div class="fw-semibold">{{ $pendaftaran->tanggal_kirim?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }} WIB</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Status pendaftaran</div>
                        <span class="badge bg-info text-dark px-3 py-2 rounded-pill" dusk="status-pendaftaran">{{ $pendaftaran->labelStatus() }}</span>
                    </div>
                </div>
                <hr class="my-3">
                @if ($jumlahBisaDiganti > 0)
                    <p class="small mb-0" dusk="info-bisa-ganti">
                        <i class="bi bi-hand-index me-1"></i> Klik file untuk melihat isinya. Salah unggah? File yang masih
                        <strong>Menunggu verifikasi</strong> bisa diganti dari jendela pratinjau (PDF/JPG, maks. 2 MB).
                    </p>
                @else
                    <p class="small mb-0" dusk="info-semua-terkunci">
                        <i class="bi bi-lock-fill me-1"></i> Semua dokumen sudah diperiksa admin. Klik file untuk melihat isinya.
                    </p>
                @endif
            </div>
        </div>

        @if ($errors->any() && ! $errorPunyaBaris)
            <div class="alert alert-danger" role="alert">
                @foreach ($errors->all() as $pesan)
                    <div>{{ $pesan }}</div>
                @endforeach
            </div>
        @endif

        {{-- Dokumen wajib --}}
        <h2 class="h6 fw-bold text-uppercase text-muted mb-3" style="letter-spacing: .04em;">Dokumen wajib ({{ $dokumenPerJenis->count() }})</h2>
        <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
            @foreach ($daftarPersyaratan as $persyaratan)
                @php $dokumen = $dokumenPerJenis->get($persyaratan->id); @endphp
                <div class="col">
                    @if ($dokumen)
                        <button type="button" class="sg-file w-100 text-start" data-bs-toggle="modal"
                                data-bs-target="#modal-dokumen-{{ $persyaratan->id }}" dusk="buka-dokumen-{{ $persyaratan->id }}">
                            <span class="sg-file-ikon {{ $dokumen->isPdf() ? 'pdf' : 'jpg' }}">
                                <i class="bi {{ $dokumen->isPdf() ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-image-fill' }}"></i>
                            </span>
                            <span class="flex-grow-1 overflow-hidden">
                                <span class="d-block small text-muted">{{ $persyaratan->nama_dokumen }}</span>
                                <span class="d-block fw-semibold text-truncate text-dark" dusk="nama-file-{{ $persyaratan->id }}">{{ $dokumen->nama_file_asli }}</span>
                                <span class="d-block small text-muted" dusk="info-file-{{ $persyaratan->id }}">{{ $dokumen->jenisFile() }} &middot; {{ $dokumen->ukuranTerbaca() }} &middot; Versi {{ $dokumen->versi }}</span>
                            </span>
                            <span class="badge {{ $badgeVerifikasi($dokumen->status_verifikasi) }} rounded-pill align-self-start" dusk="status-verifikasi-{{ $persyaratan->id }}">
                                @unless ($dokumen->bisaDiganti())<i class="bi bi-lock-fill me-1"></i>@endunless{{ $dokumen->labelStatusVerifikasi() }}
                            </span>
                        </button>
                    @else
                        <div class="sg-file sg-file-kosong">
                            <span class="sg-file-ikon"><i class="bi bi-file-earmark-x"></i></span>
                            <span>
                                <span class="d-block small text-muted">{{ $persyaratan->nama_dokumen }}</span>
                                <span class="d-block fst-italic text-muted">Tidak diunggah</span>
                            </span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Lampiran prestasi (PBI #26), hanya bisa dilihat --}}
        <h2 class="h6 fw-bold text-uppercase text-muted mb-3" style="letter-spacing: .04em;">Lampiran prestasi ({{ $lampiran->count() }})</h2>
        <div class="row row-cols-1 row-cols-md-2 g-3" dusk="lampiran-terkirim">
            @forelse ($lampiran as $item)
                <div class="col">
                    <button type="button" class="sg-file w-100 text-start" data-bs-toggle="modal"
                            data-bs-target="#modal-lampiran-{{ $item->id }}" dusk="buka-lampiran-{{ $item->id }}">
                        <span class="sg-file-ikon {{ $item->isPdf() ? 'pdf' : 'jpg' }}">
                            <i class="bi {{ $item->isPdf() ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-image-fill' }}"></i>
                        </span>
                        <span class="flex-grow-1 overflow-hidden">
                            <span class="d-block small text-muted text-truncate">{{ $item->judul }}</span>
                            <span class="d-block fw-semibold text-truncate text-dark">{{ $item->nama_file_asli }}</span>
                            <span class="d-block small text-muted">{{ $item->jenisFile() }} &middot; {{ $item->ukuranTerbaca() }}</span>
                        </span>
                    </button>
                </div>
            @empty
                <div class="col"><p class="text-muted small mb-0">Tidak ada lampiran prestasi.</p></div>
            @endforelse
        </div>
    </div>

    {{-- Popup pratinjau dokumen wajib --}}
    @foreach ($daftarPersyaratan as $persyaratan)
        @php
            $dokumen = $dokumenPerJenis->get($persyaratan->id);
            $errorDiBarisIni = $errorPunyaBaris && $idBarisError === (int) $persyaratan->id;
        @endphp
        @continue(! $dokumen)
        <div class="modal fade" id="modal-dokumen-{{ $persyaratan->id }}" tabindex="-1"
             aria-labelledby="judul-modal-{{ $persyaratan->id }}" aria-hidden="true" dusk="modal-dokumen-{{ $persyaratan->id }}">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content" style="border-radius: 14px;">
                    <div class="modal-header">
                        <div class="overflow-hidden me-auto">
                            <h3 class="modal-title h5 fw-bold mb-0" id="judul-modal-{{ $persyaratan->id }}" style="color: var(--sg-secondary);">{{ $persyaratan->nama_dokumen }}</h3>
                            <div class="small text-muted text-truncate">
                                {{ $dokumen->nama_file_asli }} &middot; {{ $dokumen->ukuranTerbaca() }} &middot; Versi {{ $dokumen->versi }}
                                &middot; Diunggah {{ $dokumen->diunggah_pada?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                            </div>
                        </div>
                        <span class="badge {{ $badgeVerifikasi($dokumen->status_verifikasi) }} rounded-pill ms-3">{{ $dokumen->labelStatusVerifikasi() }}</span>
                        <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Tutup" dusk="tutup-modal-{{ $persyaratan->id }}"></button>
                    </div>
                    <div class="modal-body p-0 bg-light text-center">
                        @if ($dokumen->isPdf())
                            <iframe class="sg-pratinjau w-100 border-0 d-block" style="height: 70vh;"
                                    data-src="{{ route('pendaftaran.dokumen.file', [$pendaftaran, $dokumen]) }}"
                                    title="Pratinjau {{ $dokumen->nama_file_asli }}" dusk="pratinjau-{{ $persyaratan->id }}"></iframe>
                        @else
                            <img class="sg-pratinjau img-fluid my-3" style="max-height: 58vh;" alt="Pratinjau {{ $dokumen->nama_file_asli }}"
                                 data-src="{{ route('pendaftaran.dokumen.file', [$pendaftaran, $dokumen]) }}" dusk="pratinjau-{{ $persyaratan->id }}">
                        @endif
                    </div>
                    <div class="modal-footer d-block">
                        @if ($dokumen->catatan_verifikasi)
                            <div class="alert alert-warning py-2 px-3 small"><strong>Catatan admin:</strong> {{ $dokumen->catatan_verifikasi }}</div>
                        @endif

                        @if ($dokumen->bisaDiganti())
                            <form action="{{ route('pendaftaran.dokumen-terkirim.update', [$pendaftaran, $dokumen]) }}"
                                  method="POST" enctype="multipart/form-data" dusk="form-ganti-{{ $persyaratan->id }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="dokumen_persyaratan_id" value="{{ $persyaratan->id }}">
                                <label class="form-label small fw-semibold mb-1" for="ganti-file-{{ $persyaratan->id }}">Salah unggah? Ganti file (PDF/JPG, maks. 2 MB)</label>
                                <div class="input-group input-group-sm">
                                    <input type="file" class="form-control {{ $errorDiBarisIni ? 'is-invalid' : '' }}" id="ganti-file-{{ $persyaratan->id }}" name="dokumen"
                                           accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg" dusk="input-ganti-{{ $persyaratan->id }}">
                                    <button type="submit" class="btn text-white" style="background-color: var(--sg-primary);" dusk="tombol-ganti-{{ $persyaratan->id }}">
                                        <i class="bi bi-arrow-repeat me-1"></i> Ganti File
                                    </button>
                                </div>
                                @if ($errorDiBarisIni)
                                    <div class="text-danger small mt-2" dusk="error-ganti-{{ $persyaratan->id }}">
                                        @foreach ($errors->all() as $pesan)
                                            <div><i class="bi bi-exclamation-circle me-1"></i>{{ $pesan }}</div>
                                        @endforeach
                                    </div>
                                @endif
                            </form>
                        @else
                            <div class="small text-muted" dusk="terkunci-{{ $persyaratan->id }}">
                                <i class="bi bi-lock-fill me-1"></i> {{ $dokumen->alasanTerkunci() }}
                            </div>
                        @endif

                        <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                            <a href="{{ route('pendaftaran.dokumen.file', ['pendaftaran' => $pendaftaran, 'dokumen' => $dokumen, 'unduh' => 1]) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download me-1"></i> Unduh
                            </a>
                            <a href="{{ route('pendaftaran.dokumen.file', [$pendaftaran, $dokumen]) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Buka di tab baru
                            </a>
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Popup pratinjau lampiran prestasi --}}
    @foreach ($lampiran as $item)
        <div class="modal fade" id="modal-lampiran-{{ $item->id }}" tabindex="-1" aria-labelledby="judul-lampiran-{{ $item->id }}" aria-hidden="true" dusk="modal-lampiran-{{ $item->id }}">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content" style="border-radius: 14px;">
                    <div class="modal-header">
                        <div class="overflow-hidden me-auto">
                            <h3 class="modal-title h5 fw-bold mb-0" id="judul-lampiran-{{ $item->id }}" style="color: var(--sg-secondary);">{{ $item->judul }}</h3>
                            <div class="small text-muted text-truncate">{{ $item->keterangan ? $item->keterangan.' · ' : '' }}{{ $item->nama_file_asli }}</div>
                        </div>
                        <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-0 bg-light text-center">
                        @if ($item->isPdf())
                            <iframe class="sg-pratinjau w-100 border-0 d-block" style="height: 70vh;"
                                    data-src="{{ route('pendaftaran.lampiran.file', [$pendaftaran, $item]) }}" title="Pratinjau {{ $item->nama_file_asli }}"></iframe>
                        @else
                            <img class="sg-pratinjau img-fluid my-3" style="max-height: 58vh;" alt="Pratinjau {{ $item->nama_file_asli }}"
                                 data-src="{{ route('pendaftaran.lampiran.file', [$pendaftaran, $item]) }}">
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('styles')
    <style>
        .sg-file {
            display: flex; align-items: center; gap: .85rem; padding: .9rem 1rem;
            background: #fff; border: 1px solid #e2e8f0; border-radius: 12px;
            box-shadow: 0 1px 2px rgba(15, 39, 68, .04); transition: border-color .15s, box-shadow .15s;
        }
        button.sg-file:hover, button.sg-file:focus-visible { border-color: var(--sg-primary); box-shadow: 0 4px 14px rgba(13, 107, 94, .12); }
        .sg-file-kosong { background: #f8fafc; border-style: dashed; }
        .sg-file-ikon {
            width: 44px; height: 44px; flex: 0 0 44px; border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center; font-size: 1.35rem;
            background: #f1f5f9; color: #94a3b8;
        }
        .sg-file-ikon.pdf { background: #fee2e2; color: #dc2626; }
        .sg-file-ikon.jpg { background: #dbeafe; color: #2563eb; }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Pratinjau baru dimuat saat popup dibuka, supaya halaman tidak berat.
            document.querySelectorAll('.modal').forEach(function (modal) {
                modal.addEventListener('show.bs.modal', function () {
                    modal.querySelectorAll('.sg-pratinjau[data-src]').forEach(function (el) {
                        if (!el.getAttribute('src')) {
                            el.setAttribute('src', el.dataset.src);
                        }
                    });
                });
            });

            if (typeof bootstrap === 'undefined') {
                return;
            }

            // Buka lagi popup yang gagal diganti (pesan error ada di dalamnya),
            // atau popup yang dituju dari tautan (#modal-dokumen-ID).
            var target = @json($errorPunyaBaris ? 'modal-dokumen-'.$idBarisError : null) || window.location.hash.replace('#', '');
            var modalAwal = target ? document.getElementById(target) : null;
            if (modalAwal && modalAwal.classList.contains('modal')) {
                bootstrap.Modal.getOrCreateInstance(modalAwal).show();
            }
        });
    </script>
@endpush
