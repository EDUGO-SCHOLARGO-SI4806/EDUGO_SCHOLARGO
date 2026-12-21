<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tinjau Pendaftaran - ScholarGO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --green-btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:'Plus Jakarta Sans',system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { color:inherit; text-decoration:none; }
        header { background:#fff; border-bottom:1px solid #e5e7eb; min-height:64px; padding:12px 32px; display:flex; align-items:center; }
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --green-btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Inter,system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { color:inherit; text-decoration:none; }
        header { background:#fff; border-bottom:1px solid #e5e7eb; padding:16px 32px; }
        .logo { font-size:20px; font-weight:700; }.logo b { color:var(--green-btn); font-weight:500; }
        main { max-width:900px; margin:32px auto; padding:0 20px 48px; }
        .back { color:var(--green); font-size:13px; font-weight:600; }
        h1 { margin:20px 0 6px; font-size:26px; }.subtitle { color:var(--muted); font-size:14px; margin:0 0 22px; }
        .steps { display:flex; gap:10px; margin:20px 0; }.step { flex:1; padding:12px; border-radius:10px; background:#fff; border:1px solid #e5e7eb; color:var(--muted); font-size:12px; font-weight:600; }.step.active { border-color:#6ee7b7; background:#ecfdf5; color:var(--green); }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:24px; margin-bottom:18px; }
        h2 { font-size:16px; margin:0 0 16px; }.scholarship { color:var(--green); font-weight:600; }
        dl { display:grid; grid-template-columns:200px 1fr; gap:12px 20px; margin:0; font-size:13px; }
        dt { color:var(--muted); } dd { margin:0; font-weight:600; overflow-wrap:anywhere; }
        .motivation { white-space:pre-wrap; line-height:1.6; font-weight:400; }
        .confirm { display:flex; align-items:flex-start; gap:10px; color:#334155; font-size:13px; line-height:1.5; }
        .confirm input { margin-top:3px; accent-color:var(--green-btn); }
        .actions { display:flex; justify-content:space-between; align-items:center; gap:12px; }
        .btn { border:0; border-radius:9px; padding:12px 18px; font:inherit; font-size:13px; font-weight:700; cursor:pointer; }
        .primary { background:var(--green-btn); color:#fff; }.secondary { background:#fff; border:1px solid #cbd5e1; color:#334155; }
        .docs { list-style:none; margin:0; padding:0; font-size:13px; }.docs li { display:flex; justify-content:space-between; gap:12px; padding:10px 0; border-top:1px solid #f1f5f9; }.docs li:first-child { border-top:0; }
        .docs .file { color:var(--muted); overflow-wrap:anywhere; text-align:right; }.docs .empty { color:#b45309; }
        .card-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }.card-head h2 { margin:0; }.link { color:var(--green); font-size:12px; font-weight:600; }
        @media(max-width:600px) { header{padding:15px 18px} main{margin-top:24px;padding:0 14px 36px}.card{padding:18px}dl{grid-template-columns:1fr;gap:4px}dd{margin-bottom:8px}.steps{gap:6px}.step{padding:10px 6px;text-align:center;font-size:10px}.actions{align-items:stretch;flex-direction:column-reverse}.btn{width:100%} }
    </style>
</head>
<body>
@include('partials.student-header')
<main>
    <a class="back" href="{{ route('student.applications.create', $scholarship) }}">← Kembali ke formulir</a>
    <h1>Tinjau Pendaftaran</h1>
    <p class="subtitle">Pastikan data di bawah ini benar sebelum mengirim.</p>
    <div class="steps"><div class="step">1 · Isi formulir</div><div class="step active">2 · Tinjau data</div><div class="step">3 · Kirim</div></div>
<header><a href="{{ route('beasiswa.index') }}" class="logo">🎓 Scholar<b>GO</b></a></header>
<main>
    <a class="back" href="{{ route('pendaftaran.lampiran.index', $pendaftaran) }}">← Kembali ke lampiran prestasi</a>
    <h1>Tinjau Pendaftaran</h1>
    <p class="subtitle">Pastikan data di bawah ini benar sebelum mengirim.</p>
    <div class="steps"><div class="step">1 · Isi formulir</div><div class="step">2 · Dokumen wajib</div><div class="step">3 · Lampiran prestasi</div><div class="step active">4 · Tinjau &amp; kirim</div></div>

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
    <div style="display:flex;justify-content:flex-end;margin-bottom:12px">
        <form method="POST" action="{{ route('student.applications.drafts.store', $scholarship) }}">
            @csrf
            @foreach (['nim', 'kampus', 'program_studi', 'jenjang', 'phone', 'tanggal_lahir', 'alamat', 'motivation'] as $field)
                <input type="hidden" name="{{ $field }}" value="{{ $data[$field] }}">
            @endforeach
            <button class="btn secondary" type="submit">Simpan perubahan sebagai draf</button>
        </form>
    </div>
    <form method="POST" action="{{ route('student.applications.submit', $scholarship) }}">
        @csrf
        <section class="card">
            <label class="confirm">
                <input type="checkbox" name="confirmation" value="1" required>
                <span>Saya menyatakan data pendaftaran ini benar dan bersedia mengirimkannya untuk ditinjau.</span>
            </label>
            @error('confirmation')<div style="margin-top:8px;color:#b91c1c;font-size:12px">{{ $message }}</div>@enderror
        </section>
        <div class="actions">
            <a class="btn secondary" href="{{ route('student.applications.create', $scholarship) }}">Ubah data</a>
            <button class="btn primary" type="submit">Kirim Pendaftaran →</button>
        </div>
    </form>
</main>
</body>
</html>
