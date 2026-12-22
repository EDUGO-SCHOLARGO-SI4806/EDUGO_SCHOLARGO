<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pendaftaran - ScholarGO</title>
    @include('pendaftaran.gaya')
    <style>
        .scholarship { color:#047857; font-weight:600; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
        label { display:block; font-size:13px; font-weight:600; margin-bottom:6px; }
        .field input, .field textarea { display:block; width:100%; padding:10px 12px; background:#fff; }
        .field textarea { min-height:115px; resize:vertical; } .field.full { grid-column:1/-1; }
        .field .readonly { background:#f8fafc; }
        .hint { color:var(--muted); font-size:12px; margin-top:6px; } .error { color:#b91c1c; font-size:12px; margin-top:5px; }
        @media(max-width:600px) { .grid { grid-template-columns:1fr; } .field.full { grid-column:auto; } }
    </style>
</head>
<body>
@include('partials.student-header')
<main class="alur-daftar">
    <a class="alur-kembali" href="{{ route('student.scholarships.show', $scholarship) }}">← Kembali ke detail beasiswa</a>
    @if(session('application_error'))
        <div role="alert" style="margin-bottom:16px;padding:12px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:10px;color:#92400e;font-size:13px">{{ session('application_error') }}</div>
    @endif
    <h1>Formulir Pendaftaran</h1>
    <p class="subtitle">Lengkapi dan tinjau data sebelum mengirim pendaftaran.</p>
    @include('pendaftaran.langkah', ['aktif' => 1, 'beasiswaDidaftar' => $scholarship])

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
                <div class="field full">
                    <label for="motivation">Alasan mendaftar beasiswa ini <span style="color:#dc2626">*</span></label>
                    <textarea id="motivation" name="motivation" minlength="20" maxlength="2000" placeholder="Ceritakan alasan dan tujuanmu mendaftar (20–2.000 karakter)." required>{{ old('motivation', $values['motivation'] ?? '') }}</textarea>
                    @error('motivation')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
        </section>

        <div class="alur-navigasi">
            <a class="btn btn-kedua" href="{{ route('student.applications.drafts.index') }}">Draf Saya</a>
            <div class="kanan">
                <button class="btn btn-kedua" type="submit" formaction="{{ route('student.applications.drafts.store', $scholarship) }}" formnovalidate>Simpan sebagai draf</button>
                <button class="btn btn-utama" type="submit" dusk="lanjut-dokumen">Lanjut: Dokumen Wajib →</button>
            </div>
        </div>
    </form>
</main>
</body>
</html>
