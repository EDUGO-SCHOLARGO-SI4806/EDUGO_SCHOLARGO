<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pendaftaran - ScholarGO</title>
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
        .steps { display:flex; gap:10px; margin:20px 0; }
        .step { flex:1; padding:12px; border-radius:10px; background:#fff; border:1px solid #e5e7eb; color:var(--muted); font-size:12px; font-weight:600; }
        .step.active { border-color:#6ee7b7; background:#ecfdf5; color:var(--green); }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:24px; margin-bottom:18px; }
        h2 { font-size:16px; margin:0 0 16px; }.scholarship { color:var(--green); font-weight:600; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
        label { display:block; font-size:12px; font-weight:600; margin-bottom:7px; }
        input,select,textarea { display:block; width:100%; border:1px solid #cbd5e1; border-radius:9px; padding:11px 12px; color:#1f2937; font:inherit; font-size:13px; background:#fff; }
        textarea { min-height:115px; resize:vertical; }.field.full { grid-column:1/-1; }
        .hint { color:var(--muted); font-size:11px; margin-top:6px; }.error { color:#b91c1c; font-size:11px; margin-top:5px; }
        .readonly { background:#f8fafc; }
        .actions { display:flex; justify-content:space-between; align-items:center; gap:12px; }
        .btn { border:0; border-radius:9px; padding:12px 18px; font:inherit; font-size:13px; font-weight:700; cursor:pointer; }
        .primary { background:var(--green-btn); color:#fff; }.secondary { background:#fff; border:1px solid #cbd5e1; color:#334155; }
        @media(max-width:600px) { header{padding:15px 18px} main{margin-top:24px;padding:0 14px 36px}.grid{grid-template-columns:1fr}.field.full{grid-column:auto}.card{padding:18px}.steps{gap:6px}.step{padding:10px 6px;text-align:center;font-size:10px}.actions{align-items:stretch;flex-direction:column-reverse}.btn{width:100%} }
    </style>
</head>
<body>
@include('partials.student-header')
<header><a href="{{ route('beasiswa.index') }}" class="logo">🎓 Scholar<b>GO</b></a></header>
<main>
    <a class="back" href="{{ route('student.scholarships.show', $scholarship) }}">← Kembali ke detail beasiswa</a>
    @if(session('application_error'))
        <div role="alert" style="margin-top:16px;padding:12px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:10px;color:#92400e;font-size:13px">{{ session('application_error') }}</div>
    @endif
    <h1>Formulir Pendaftaran</h1>
    <p class="subtitle">Lengkapi dan tinjau data sebelum mengirim pendaftaran.</p>
    <div class="steps"><div class="step active">1 · Isi formulir</div><div class="step">2 · Tinjau data</div><div class="step">3 · Kirim</div></div>
    <div class="steps"><div class="step active">1 · Isi formulir</div><div class="step">2 · Dokumen wajib</div><div class="step">3 · Lampiran prestasi</div><div class="step">4 · Tinjau &amp; kirim</div></div>

    <form method="POST" action="{{ route('student.applications.review', $scholarship) }}">
        @csrf
        <section class="card">
            <h2>Beasiswa yang dipilih</h2>
            <div class="scholarship">{{ $scholarship->name }}</div>
            <div class="hint">Penyelenggara: {{ $scholarship->organizer }}</div>
            @if($isRegistrationOpen)
                <div class="hint">Periode pendaftaran sedang dibuka.</div>
            @else
                <div class="hint" style="color:#b45309">Periode pendaftaran sudah ditutup. Draf tetap bisa disimpan, tetapi belum bisa dikirim.</div>
            @endif
        </section>

        <section class="card">
            <h2>Data diri dan akademik</h2>
            <p class="hint" style="margin-bottom:16px">Data ini diambil dari profil. <a href="{{ route('profile.edit') }}" style="color:#047857;text-decoration:underline">Ubah di profil</a> jika ada data yang perlu diperbarui.</p>
            <div class="grid">
                <div class="field"><label>Nama lengkap</label><input class="readonly" readonly value="{{ auth()->user()->name }}"></div>
                <div class="field"><label>Email</label><input class="readonly" readonly value="{{ auth()->user()->email }}"></div>
            <div class="grid">
                <div class="field"><label>Nama lengkap</label><input class="readonly" value="{{ auth()->user()->name }}" readonly></div>
                <div class="field"><label>Email</label><input class="readonly" value="{{ auth()->user()->email }}" readonly></div>
                @foreach ([
                    'nim' => ['NIM', 'text', 'contoh: 123456789'],
                    'kampus' => ['Nama kampus', 'text', 'Nama perguruan tinggi'],
                    'program_studi' => ['Program studi', 'text', 'Program studi yang sedang ditempuh'],
                    'phone' => ['Nomor telepon', 'tel', 'Nomor yang dapat dihubungi'],
                    'jenjang' => ['Jenjang studi', 'text', 'Belum diisi di profil'],
                    'tanggal_lahir' => ['Tanggal lahir', 'date', ''],
                    'alamat' => ['Alamat domisili', 'text', 'Alamat lengkap'],
                ] as $field => [$label, $type, $placeholder])
                    <div class="field {{ $field === 'alamat' ? 'full' : '' }}">
                        <label for="{{ $field }}">{{ $label }} <span style="color:#dc2626">*</span></label>
                        <input id="{{ $field }}" name="{{ $field }}" class="readonly" type="{{ $type }}" value="{{ $field === 'tanggal_lahir' ? $profile->tanggal_lahir?->format('Y-m-d') : ($profile->$field ?? '') }}" readonly>
                        @error($field)<div class="error">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                <div class="field"><label>IPK saat ini</label><input class="readonly" value="{{ $profile->ipk ?? '' }}" readonly><div class="hint">Diambil dari profil dan digunakan untuk memeriksa syarat.</div></div>
                <div class="field"><label>Semester saat ini</label><input class="readonly" value="{{ $profile->semester ?? '' }}" readonly><div class="hint">Diambil dari profil dan digunakan untuk memeriksa syarat.</div></div>
                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $values[$field] ?? '') }}" placeholder="{{ $placeholder }}" maxlength="{{ in_array($field, ['nim', 'phone'], true) ? 20 : ($field === 'alamat' ? 500 : 255) }}" required>
                        @error($field)<div class="error">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                <div class="field">
                    <label for="jenjang">Jenjang studi <span style="color:#dc2626">*</span></label>
                    <select id="jenjang" name="jenjang" required>
                        <option value="">Pilih jenjang</option>
                        @foreach (['D3', 'D4', 'S1', 'S2', 'S3'] as $level)
                            <option value="{{ $level }}" @selected(old('jenjang', $values['jenjang'] ?? '') === $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                    @error('jenjang')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field"><label>IPK saat ini</label><input class="readonly" value="{{ $profile->ipk ?? 'Belum diisi' }}" readonly><div class="hint">Diambil dari profil dan digunakan untuk memeriksa syarat.</div></div>
                <div class="field"><label>Semester saat ini</label><input class="readonly" value="{{ $profile->semester ?? 'Belum diisi' }}" readonly><div class="hint">Diambil dari profil dan digunakan untuk memeriksa syarat.</div></div>
                <div class="field full">
                    <label for="motivation">Alasan mendaftar beasiswa ini <span style="color:#dc2626">*</span></label>
                    <textarea id="motivation" name="motivation" minlength="20" maxlength="2000" placeholder="Ceritakan alasan dan tujuanmu mendaftar (20–2.000 karakter)." required>{{ old('motivation', $values['motivation'] ?? '') }}</textarea>
                    @error('motivation')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
        </section>

        <div class="actions">
            <a class="btn secondary" href="{{ route('student.applications.drafts.index') }}">Draf Saya</a>
            <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end">
                <button class="btn secondary" type="submit" formaction="{{ route('student.applications.drafts.store', $scholarship) }}" formnovalidate>Simpan sebagai draf</button>
                <button class="btn primary" type="submit">Tinjau Pendaftaran →</button>
                <button class="btn primary" type="submit" dusk="lanjut-dokumen">Lanjut: Dokumen Wajib →</button>
            </div>
        </div>
    </form>
</main>
</body>
</html>
