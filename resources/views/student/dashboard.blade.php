<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ScholarGO - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --green-btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { text-decoration:none; color:inherit; }

        /* navbar */
        .nav { background:#fff; border-bottom:1px solid #e5e7eb; padding:16px 32px; display:flex; align-items:center; gap:32px; }
        .logo { display:flex; align-items:center; gap:8px; font-size:20px; color:var(--navy); }
        .logo .emo { font-size:24px; line-height:1; }
        .logo b { color:var(--green-btn); font-weight:400; }
        .search { flex:0 1 296px; margin:0 auto 0 80px; }
        .search input { width:100%; border:0; background:#f1f4f8; border-radius:8px; padding:11px 14px; font:inherit; font-size:14px; outline:none; }
        .menu { display:flex; align-items:center; gap:30px; }
        .menu a { font-size:14px; font-weight:500; color:var(--navy); }
        .menu a.on { color:var(--green-btn); }
        .avatar { width:32px; height:32px; border-radius:50%; background:var(--green); color:#fff; display:flex; align-items:center; justify-content:center; font-size:14px; }

        .wrap { max-width:1216px; margin:0 auto; padding:24px 32px 48px; }

        /* hero */
        .hero { background:var(--green); color:#fff; border-radius:16px; padding:24px 28px; display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; }
        .hero h1 { margin:0 0 6px; font-size:26px; font-weight:600; }
        .hero p { margin:0; font-size:13px; opacity:.9; }
        .btn-navy { background:var(--navy); color:#fff; border-radius:8px; padding:16px 32px; font-size:14px; font-weight:600; }

        /* kartu info */
        .info { display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-top:24px; }
        .panel { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:20px; }
        .panel small { display:block; font-size:12px; color:var(--muted); }
        .panel .big { font-size:32px; font-weight:700; margin:8px 0 12px; }
        .bar { height:6px; background:#e5e7eb; border-radius:999px; overflow:hidden; margin-bottom:14px; }
        .bar > i { display:block; height:100%; background:var(--green-btn); }
        .link { font-size:12px; font-weight:600; color:var(--green); }

        /* pendaftaran */
        .sec { margin:32px 0 14px; }
        .sec h2 { margin:0; font-size:22px; }
        .sec p { margin:4px 0 0; font-size:12px; color:var(--muted); }
        .stats { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; }
        .stat { border-radius:12px; padding:18px 20px; border:1px solid; }
        .stat small { display:block; font-size:12px; }
        .stat .big { font-size:30px; font-weight:700; margin-top:8px; color:var(--navy); }
        .s-draft    { background:#f1f4f8; border-color:#dbe1ea; } .s-draft small { color:#475569; }
        .s-diproses { background:#fdf1c7; border-color:#f5d76e; } .s-diproses small { color:#b45309; }
        .s-diterima { background:#e7f6ef; border-color:#a7dfc4; } .s-diterima small { color:var(--green); }
        .s-ditolak  { background:#fde2e2; border-color:#f5b5b5; } .s-ditolak small { color:#b91c1c; }

        .box { background:#fff; border:1px solid #e5e7eb; border-radius:12px; margin-top:24px; overflow:hidden; }
        .empty { padding:48px 24px; text-align:center; color:var(--muted); font-size:14px; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th { text-align:left; font-size:11px; letter-spacing:.04em; text-transform:uppercase; color:var(--muted); background:#f8fafc; padding:12px 18px; }
        td { padding:14px 18px; border-top:1px solid #eef2f7; vertical-align:middle; }
        td .org { font-size:12px; color:var(--muted); margin-top:2px; }
        .badge { display:inline-block; font-size:12px; font-weight:600; padding:4px 10px; border-radius:999px; }
        .b-draft { background:#eef2f7; color:#475569; }
        .b-diproses { background:#fdf1c7; color:#b45309; }
        .b-diterima { background:#e7f6ef; color:var(--green); }
        .b-ditolak { background:#fde2e2; color:#b91c1c; }
        .btn { display:inline-block; background:var(--green-btn); color:#fff; font-size:13px; font-weight:600; padding:9px 14px; border-radius:8px; }
        .btn.alt { background:#fff; color:var(--green); border:1px solid var(--green-btn); }

        @media (max-width: 900px) { .search { display:none; } .stats { grid-template-columns:repeat(2,1fr); } }
        @media (max-width: 600px) { .menu { display:none; } .info { grid-template-columns:1fr; } .stats { grid-template-columns:1fr 1fr; gap:12px; } }
    </style>
</head>
<body>

<header class="nav">
    <a href="{{ route('beasiswa.index') }}" class="logo"><span class="emo">🎓</span><span>Scholar<b>GO</b></span></a>

    <form class="search" method="GET" action="{{ route('beasiswa.index') }}">
        <input type="search" name="q" maxlength="100" placeholder="Cari Beasiswa" autocomplete="off">
    </form>

    <nav class="menu">
        <a href="{{ route('beasiswa.index') }}">Beranda</a>
        <a href="{{ route('student.dashboard') }}" class="on">Dashboard</a>
        <a href="{{ route('profile.show') }}">Profil</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline; margin:0;">
            @csrf
            <button type="submit" style="background:none; border:none; color:#ef4444; font:inherit; font-size:14px; font-weight:500; cursor:pointer; padding:0;">Keluar</button>
        </form>
        <a href="{{ route('profile.show') }}" class="avatar" title="{{ $nama }}">{{ strtoupper(substr($nama, 0, 1)) }}</a>
    </nav>
</header>

<main class="wrap">
    <section class="hero">
        <div>
            <h1>Dashboard Saya</h1>
            <p>Halo, {{ $nama }}! Ini ringkasan aktivitas beasiswamu.</p>
        </div>
        <a href="{{ route('beasiswa.index') }}" class="btn-navy">Cari Beasiswa</a>
    </section>

    <section class="info">
        <div class="panel">
            <small>Kelengkapan Profil</small>
            <div class="big">{{ $profilePercent }}%</div>
            <div class="bar"><i style="width: {{ $profilePercent }}%"></i></div>
            <a href="{{ route('profile.edit') }}" class="link">Lengkapi profil</a>
        </div>

        <div class="panel">
            <small>Dokumen Utama</small>
            <div class="big">{{ $docUploaded }}/{{ $docTotal }}</div>
            <a href="{{ route('profile.documents') }}" class="link">Kelola dokumen</a>
        </div>
    </section>

    <div class="sec">
        <h2>Pendaftaran Saya</h2>
        <p>Total {{ $regCounts['total'] }} pendaftaran beasiswa yang kamu ikuti.</p>
    </div>

    <section class="stats">
        <div class="stat s-draft"><small>Draft</small><div class="big">{{ $regCounts['draft'] }}</div></div>
        <div class="stat s-diproses"><small>Diproses</small><div class="big">{{ $regCounts['diproses'] }}</div></div>
        <div class="stat s-diterima"><small>Diterima</small><div class="big">{{ $regCounts['diterima'] }}</div></div>
        <div class="stat s-ditolak"><small>Ditolak</small><div class="big">{{ $regCounts['ditolak'] }}</div></div>
    </section>

    <section class="box">
        @if ($registrations->isEmpty())
            <div class="empty">Belum ada pendaftaran. Pilih beasiswa lalu daftar untuk melihat statusnya di sini.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Beasiswa</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $r)
                        <tr>
                            <td>
                                <strong>{{ $r['nama'] }}</strong>
                                <div class="org">{{ $r['penyelenggara'] }}</div>
                            </td>
                            <td>{{ $r['tanggal']?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td>
                                <span class="badge b-{{ $r['status'] }}">{{ ucfirst($r['status']) }}</span>
                            </td>
                            <td style="text-align:right;">
                                @if ($r['status'] === 'draft')
                                    <a href="{{ route('student.scholarships.show', $r['scholarship_id']) }}" class="btn">Lanjutkan</a>
                                @else
                                    <a href="{{ route('student.scholarships.show', $r['scholarship_id']) }}" class="btn alt">Lihat Detail</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
</main>

</body>
</html>