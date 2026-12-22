<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tinjau Pendaftaran - ScholarGO</title>
    @include('pendaftaran.gaya')
    <style>
        .scholarship { color:#047857; font-weight:600; }
        dl { display:grid; grid-template-columns:200px 1fr; gap:12px 20px; margin:0; font-size:14px; }
        dt { color:var(--muted); } dd { margin:0; font-weight:600; overflow-wrap:anywhere; }
        .motivation { white-space:pre-wrap; line-height:1.6; font-weight:400; }
        .confirm { display:flex; align-items:flex-start; gap:10px; color:#334155; font-size:14px; line-height:1.5; }
        .confirm input { margin-top:4px; accent-color:#059669; }
        .docs { list-style:none; margin:0; padding:0; font-size:14px; } .docs li { display:flex; justify-content:space-between; gap:12px; padding:10px 0; border-top:1px solid #f1f5f9; } .docs li:first-child { border-top:0; }
        .docs .file { color:var(--muted); overflow-wrap:anywhere; text-align:right; } .docs .empty { color:#b45309; }
        .card-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; } .alur-daftar .card-head h2 { margin:0; } .link { color:#047857; font-size:13px; font-weight:600; text-decoration:none; }
        @media(max-width:600px) { dl { grid-template-columns:1fr; gap:4px; } dd { margin-bottom:8px; } }
    </style>
</head>
<body>
@include('partials.student-header')
<main class="alur-daftar">
    <a class="alur-kembali" href="{{ route('pendaftaran.lampiran.index', $pendaftaran) }}">← Kembali ke lampiran prestasi</a>
    <h1>Tinjau Pendaftaran</h1>
    <p class="subtitle">Pastikan data di bawah ini benar sebelum mengirim.</p>
    @include('pendaftaran.langkah', ['aktif' => 4, 'beasiswaDidaftar' => $scholarship])

    <section class="card">
        <h2>Beasiswa yang dipilih</h2>
        <div class="scholarship">{{ $scholarship->name }}</div>
        <div style="margin-top:6px;color:var(--muted);font-size:12px">Penyelenggara: {{ $scholarship->organizer }}</div>
    </section>

    <section class="card">
        <h2>Data pendaftar</h2>
        <dl>
            <dt>Nama lengkap</dt><dd>{{ $applicant['name'] }}</dd>
            <dt>Email</dt><dd>{{ $applicant['email'] }}</dd>
            <dt>NIM</dt><dd>{{ $applicant['nim'] }}</dd>
            <dt>Kampus</dt><dd>{{ $applicant['kampus'] }}</dd>
            <dt>Program studi</dt><dd>{{ $applicant['program_studi'] }} ({{ $applicant['jenjang'] }})</dd>
            <dt>Nomor telepon</dt><dd>{{ $applicant['phone'] }}</dd>
            <dt>IPK</dt><dd>{{ $applicant['ipk'] !== null ? number_format((float) $applicant['ipk'], 2) : 'Belum diisi' }}</dd>
            <dt>Semester</dt><dd>{{ $applicant['semester'] ?? 'Belum diisi' }}</dd>
            <dt>Tanggal lahir</dt><dd>{{ \Illuminate\Support\Carbon::parse($applicant['tanggal_lahir'])->translatedFormat('d F Y') }}</dd>
            <dt>Alamat</dt><dd>{{ $applicant['alamat'] }}</dd>
            <dt>Alasan mendaftar</dt><dd class="motivation">{{ $applicant['motivation'] }}</dd>
        </dl>
    </section>

    {{-- Langkah 2-3 (FR-09 Salsabila): ikut dikirim bersama formulir --}}
    @php
        $pendaftaran->loadMissing(['beasiswa.dokumenPersyaratan', 'dokumen', 'lampiranPrestasi']);
        $dokumenPerJenis = $pendaftaran->dokumen->keyBy('dokumen_persyaratan_id');
    @endphp
    <section class="card" dusk="tinjau-dokumen-wajib">
        <div class="card-head">
            <h2>Dokumen wajib</h2>
            <a class="link" href="{{ route('pendaftaran.dokumen.index', $pendaftaran) }}">Ubah</a>
        </div>
        <ul class="docs">
            @foreach ($pendaftaran->beasiswa->dokumenPersyaratan as $persyaratan)
                @php $dokumen = $dokumenPerJenis->get($persyaratan->id); @endphp
                <li>
                    <span>{{ $persyaratan->nama_dokumen }}@unless($persyaratan->wajib) <span style="color:var(--muted)">(opsional)</span>@endunless</span>
                    @if ($dokumen)
                        <span class="file">✓ {{ $dokumen->nama_file_asli }}</span>
                    @else
                        <span class="file empty">Belum diunggah</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>

    <section class="card" dusk="tinjau-lampiran">
        <div class="card-head">
            <h2>Lampiran prestasi</h2>
            <a class="link" href="{{ route('pendaftaran.lampiran.index', $pendaftaran) }}">Ubah</a>
        </div>
        @if ($pendaftaran->lampiranPrestasi->isEmpty())
            <p style="margin:0;color:var(--muted);font-size:13px">Tidak ada lampiran (langkah ini dilewati).</p>
        @else
            <ul class="docs">
                @foreach ($pendaftaran->lampiranPrestasi as $item)
                    <li><span>{{ $item->judul }}</span><span class="file">✓ {{ $item->nama_file_asli }}</span></li>
                @endforeach
            </ul>
        @endif
    </section>

    @error('application')<div role="alert" style="margin-bottom:12px;color:#b91c1c;font-size:12px">{{ $message }}</div>@enderror
    <form id="form-draf" method="POST" action="{{ route('student.applications.drafts.store', $scholarship) }}">
        @csrf
        @foreach (['nim', 'kampus', 'program_studi', 'jenjang', 'phone', 'tanggal_lahir', 'alamat', 'motivation'] as $field)
            <input type="hidden" name="{{ $field }}" value="{{ $data[$field] }}">
        @endforeach
    </form>
    <form method="POST" action="{{ route('student.applications.submit', $scholarship) }}">
        @csrf
        <section class="card">
            <label class="confirm">
                <input type="checkbox" name="confirmation" value="1" required>
                <span>Saya menyatakan data pendaftaran ini benar dan bersedia mengirimkannya untuk ditinjau.</span>
            </label>
            @error('confirmation')<div style="margin-top:8px;color:#b91c1c;font-size:12px">{{ $message }}</div>@enderror
        </section>
        <div class="alur-navigasi">
            <a class="btn btn-kedua" href="{{ route('student.applications.create', $scholarship) }}">Ubah data</a>
            <div class="kanan">
                <button class="btn btn-kedua" type="submit" form="form-draf">Simpan sebagai draf</button>
                <button class="btn btn-utama" type="submit">Kirim Pendaftaran →</button>
            </div>
        </div>
    </form>
</main>
</body>
</html>
