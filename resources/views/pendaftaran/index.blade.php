<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaranku - ScholarGO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { text-decoration:none; color:inherit; }
        .nav { background:#fff; border-bottom:1px solid #e5e7eb; padding:16px 32px; display:flex; align-items:center; gap:32px; }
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
        h1 { margin:0 0 6px; font-size:28px; }
        .sub { margin:0 0 24px; font-size:14px; color:var(--muted); }
        .grid { display:grid; grid-template-columns:repeat(2,1fr); gap:20px; }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:24px; }
        .top { display:flex; align-items:center; gap:14px; padding-bottom:18px; border-bottom:1px solid #e5e7eb; }
        .ic { width:40px; height:40px; background:#eef2f9; border-radius:8px; display:flex; align-items:center; justify-content:center; }
        .top h3 { margin:0; font-size:18px; }
        .top p { margin:2px 0 0; font-size:13px; color:var(--muted); }
        .bottom { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:16px; }
        .tgl small { display:block; font-size:12px; color:var(--muted); }
        .tgl b { font-size:15px; font-weight:600; }
        .badge { font-size:12px; font-weight:500; padding:5px 12px; border-radius:999px; }
        .badge.menunggu { background:#fff4dc; color:#92600a; }
        .badge.seleksi  { background:#e8effc; color:#1e4fa3; }
        .badge.lain     { background:#eef0f4; color:#44506b; }
        .btn { background:var(--btn); color:#fff; font-weight:600; font-size:14px; padding:12px 16px; border-radius:8px; }
        .empty { background:#fff; border:1px dashed #cbd5e1; border-radius:12px; padding:48px; text-align:center; color:var(--muted); }
        .empty h4 { margin:0 0 6px; font-size:16px; color:var(--navy); }
        .empty a { display:inline-block; margin-top:12px; background:var(--btn); color:#fff; font-weight:600; font-size:13px; padding:10px 16px; border-radius:8px; }
        .foot { margin-top:20px; font-size:12px; color:var(--muted); }
        @media (max-width:900px) { .grid { grid-template-columns:1fr; } .search { display:none; } }
    </style>
</head>
<body>
@php $nama = auth()->user()->name; @endphp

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
    <h1>Daftar Pendaftaran Saya</h1>
    <p class="sub">Pantau perkembangan dan status pendaftaran beasiswamu di sini.</p>

    @forelse ($pendaftarans as $p)
        @if ($loop->first) <div class="grid"> @endif

        <article class="card">
            <div class="top">
                <span class="ic">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0f2744" stroke-width="1.6">
                        <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>
                    </svg>
                </span>
                <div>
                    <h3>{{ $p->beasiswa->nama }}</h3>
                    <p>{{ $p->beasiswa->penyelenggara }}</p>
                </div>
            </div>

            <div class="bottom">
                <div class="tgl">
                    <small>Tanggal pengajuan</small>
                    <b>{{ $p->tanggal_pengajuan->locale('id')->translatedFormat('j F Y') }}</b>
                </div>
                <span class="badge {{ $p->status_class }}">{{ $p->status_label }}</span>
                <a href="{{ route('pendaftaran.show', $p) }}" class="btn">Lihat Detail</a>
            </div>
        </article>

        @if ($loop->last) </div> @endif
    @empty
        <div class="empty">
            <h4>Belum ada pendaftaran</h4>
            <p>Kamu belum mengajukan beasiswa apa pun.</p>
            <a href="{{ route('beasiswa.index') }}">Cari beasiswa</a>
        </div>
    @endforelse

    @if ($pendaftarans->count())
        <p class="foot">Menampilkan {{ $pendaftarans->count() }} pendaftaran</p>
    @endif
</main>
</body>
</html>