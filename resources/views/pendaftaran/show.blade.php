<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tabs[$tab] }} - {{ $pendaftaran->beasiswa->nama }} - ScholarGO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; --line:#e5e7eb; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { text-decoration:none; color:inherit; }

        /*navbar (sama dengan halaman Pendaftaranku)*/
        .nav { background:#fff; border-bottom:1px solid var(--line); padding:16px 32px; display:flex; align-items:center; gap:32px; }
        .logo { display:flex; align-items:center; gap:8px; font-size:20px; }
        .logo .emo { font-size:24px; line-height:1; }
        .logo b { color:var(--btn); font-weight:400; }
        .search { flex:0 1 296px; margin:0 auto 0 80px; }
        .search input { width:100%; border:0; background:#f1f4f8; border-radius:8px; padding:11px 14px; font:inherit; font-size:14px; outline:none; }
        .menu { display:flex; align-items:center; gap:30px; }
        .menu a { font-size:14px; font-weight:500; }
        .menu a.on { color:var(--btn); }
        .avatar { width:32px; height:32px; border-radius:50%; background:var(--green); color:#fff; display:flex; align-items:center; justify-content:center; font-size:14px; }

        .wrap { max-width:1216px; margin:0 auto; padding:32px; }
        .back { display:inline-flex; align-items:center; gap:8px; font-size:14px; font-weight:500; color:var(--green); margin-bottom:20px; }

        /*header pendaftaran*/
        .head { background:#fff; border:1px solid var(--line); border-radius:12px; padding:24px; display:flex; gap:16px; align-items:flex-start; }
        .ic { width:48px; height:48px; flex:none; background:#eef2f9; border-radius:8px; display:flex; align-items:center; justify-content:center; }
        .head h1 { margin:0 0 8px; font-size:26px; font-weight:700; }
        .head .org { margin:0 0 6px; font-size:14px; color:var(--muted); }
        .head .tgl { margin:0; font-size:12px; color:var(--muted); }
        .head .status { margin-left:auto; text-align:right; }
        .head .status small { display:block; font-size:12px; color:var(--muted); margin-bottom:6px; }
        .badge { display:inline-block; font-size:12px; font-weight:500; padding:5px 12px; border-radius:999px; }
        .badge.menunggu { background:#fff4dc; color:#92600a; }
        .badge.seleksi  { background:#e8effc; color:#1e4fa3; }
        .badge.lain     { background:#eef0f4; color:#44506b; }

        /*tab*/
        .tabs { display:flex; gap:40px; border-bottom:1px solid var(--line); margin:12px 0 0; }
        .tabs a { padding:14px 0 12px; font-size:15px; color:var(--muted); border-bottom:3px solid transparent; margin-bottom:-1px; }
        .tabs a.on { color:var(--green); font-weight:600; border-color:var(--btn); }

        .panel { background:#fff; border:1px solid var(--line); border-radius:12px; padding:24px; margin-top:0; }
        .panel h2 { margin:0 0 6px; font-size:20px; }
        .panel .sub { margin:0 0 20px; font-size:13px; color:var(--muted); }

        /*jadwal*/
        .jadwal { list-style:none; margin:0; padding:0; border-top:1px solid var(--line); }
        .jadwal li { display:flex; gap:16px; padding:16px 0; border-bottom:1px solid var(--line); }
        .jadwal li:last-child { border-bottom:0; padding-bottom:0; }
        .no { width:32px; height:32px; flex:none; background:#f1f4f8; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:600; color:var(--muted); }
        .jadwal h3 { margin:0 0 6px; font-size:16px; }
        .jadwal .waktu { margin:0 0 6px; font-size:13px; font-weight:500; }
        .jadwal .desk { margin:0; font-size:13px; color:var(--muted); }

        /*ringkasan*/
        .info { display:grid; grid-template-columns:repeat(2,1fr); gap:16px 32px; margin:0; }
        .info dt { font-size:12px; color:var(--muted); margin-bottom:4px; }
        .info dd { margin:0; font-size:14px; font-weight:500; }

        .empty { border:1px dashed #cbd5e1; border-radius:12px; padding:40px; text-align:center; color:var(--muted); font-size:13px; }
        .empty h4 { margin:0 0 6px; font-size:16px; color:var(--navy); }
        .empty p { margin:0; }

        @media (max-width:900px) { .search { display:none; } }
        @media (max-width:600px) {
            .menu { display:none; } .wrap { padding:20px; }
            .head { flex-wrap:wrap; } .head .status { margin-left:0; text-align:left; width:100%; }
            .tabs { gap:20px; overflow-x:auto; } .tabs a { white-space:nowrap; font-size:14px; }
            .info { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>
@php
    $nama = auth()->user()->name;
    $b = $pendaftaran->beasiswa;
@endphp

<header class="nav">
    <a href="{{ route('beasiswa.index') }}" class="logo"><span class="emo">🎓</span><span>Scholar<b>GO</b></span></a>

    <form class="search" method="GET" action="{{ route('beasiswa.index') }}">
        <input type="search" name="q" placeholder="Cari Beasiswa" autocomplete="off">
    </form>

    <nav class="menu">
        <a href="{{ route('beasiswa.index') }}">Beranda</a>
        <a href="{{ route('pendaftaran.index') }}" class="on">Pendaftaranku</a>
        <a href="{{ route('profile.show') }}">Profil</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline; margin:0;">
            @csrf
            <button type="submit" style="background:none; border:none; color:#ef4444; font:inherit; font-size:14px; font-weight:500; cursor:pointer; padding:0;">Keluar</button>
        </form>
        <a href="{{ route('profile.show') }}" class="avatar" title="{{ $nama }}">{{ strtoupper(substr($nama, 0, 1)) }}</a>
    </nav>
</header>

<main class="wrap">
    <a href="{{ route('pendaftaran.index') }}" class="back">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
        Kembali ke Pendaftaranku
    </a>

    <section class="head">
        <span class="ic">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0f2744" stroke-width="1.6">
                <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>
            </svg>
        </span>
        <div>
            <h1>{{ $b->nama }}</h1>
            <p class="org">{{ $b->penyelenggara }}</p>
            <p class="tgl">Diajukan pada {{ $pendaftaran->tanggal_pengajuan->locale('id')->translatedFormat('j F Y') }}</p>
        </div>
        <div class="status">
            <small>Status pendaftaran</small>
            <span class="badge {{ $pendaftaran->status_class }}">{{ $pendaftaran->status_label }}</span>
        </div>
    </section>

    <nav class="tabs">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('pendaftaran.show', [$pendaftaran, 'tab' => $key]) }}"
               class="{{ $tab === $key ? 'on' : '' }}"
               @if ($tab === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    <section class="panel">
        @if ($tab === 'jadwal')
            {{-- PBI #35 --}}
            <h2>Jadwal Seleksi</h2>
            <p class="sub">Seluruh waktu dalam WIB.</p>

            @if ($b->tahapanSeleksi->isEmpty())
                <div class="empty">
                    <h4>Jadwal seleksi belum tersedia</h4>
                    <p>Penyelenggara belum mengumumkan jadwal tahapan seleksi. Silakan cek kembali nanti.</p>
                </div>
            @else
                <ol class="jadwal">
                    @foreach ($b->tahapanSeleksi as $t)
                        <li>
                            <span class="no">{{ $t->nomor }}</span>
                            <div>
                                <h3>{{ $t->nama }}</h3>
                                <p class="waktu">{{ $t->jadwal_label }}</p>
                                @if ($t->deskripsi)
                                    <p class="desk">{{ $t->deskripsi }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif

        @elseif ($tab === 'progres')
            {{-- PBI #36 (sprint berikutnya) --}}
            <h2>Progres Seleksi</h2>
            <div class="empty" style="margin-top:16px;">
                <h4>Progres seleksi belum tersedia</h4>
                <p>Hasil setiap tahapan akan tampil di sini setelah diumumkan.</p>
            </div>

        @else
            <h2>Ringkasan Pendaftaran</h2>
            <p class="sub">Informasi beasiswa yang kamu daftarkan.</p>
            <dl class="info">
                <div><dt>Nama beasiswa</dt><dd>{{ $b->nama }}</dd></div>
                <div><dt>Penyelenggara</dt><dd>{{ $b->penyelenggara }}</dd></div>
                <div><dt>Jenjang</dt><dd>{{ $b->jenjang }}</dd></div>
                <div><dt>Lokasi</dt><dd>{{ $b->lokasi }}</dd></div>
                <div><dt>Jenis pendanaan</dt><dd>{{ $b->jenis_pendanaan }}</dd></div>
                <div><dt>Tanggal pengajuan</dt><dd>{{ $pendaftaran->tanggal_pengajuan->locale('id')->translatedFormat('j F Y') }}</dd></div>
            </dl>
        @endif
    </section>
</main>
</body>
</html>