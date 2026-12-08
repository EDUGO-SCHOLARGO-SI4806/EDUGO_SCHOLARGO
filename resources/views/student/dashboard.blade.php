<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ScholarGO - Dashboard Saya</title>
    <style>
        :root { --green:#047857; --green-btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { text-decoration:none; color:inherit; }

        /*navbar (sama dengan katalog)*/
        .nav { background:#fff; border-bottom:1px solid #e5e7eb; padding:16px 32px;
               display:flex; align-items:center; gap:32px; }
        .logo { display:flex; align-items:center; gap:8px; font-size:20px; color:var(--navy); }
        .logo .emo { font-size:24px; line-height:1; }
        .logo b { color:var(--green-btn); font-weight:400; }
        .search { flex:0 1 296px; margin:0 auto 0 80px; }
        .search input { width:100%; border:0; background:#f1f4f8; border-radius:8px; padding:11px 14px; font:inherit; font-size:14px; outline:none; }
        .menu { display:flex; align-items:center; gap:30px; }
        .menu a { font-size:14px; font-weight:500; color:var(--navy); }
        .menu a.on { color:var(--green-btn); }
        .avatar { width:32px; height:32px; border-radius:50%; background:var(--green); color:#fff;
                  display:flex; align-items:center; justify-content:center; font-size:14px; }

        .wrap { max-width:1216px; margin:0 auto; padding:24px 32px 48px; }

        /*hero*/
        .hero { background:var(--green); color:#fff; border-radius:16px; padding:24px;
                display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; }
        .hero h1 { margin:0 0 6px; font-size:26px; font-weight:500; }
        .hero p { margin:0; font-size:13px; opacity:.9; }
        .btn-cari { background:var(--navy); color:#fff; border-radius:8px; padding:14px 28px; font-size:14px; font-weight:600; }

        /*kartu*/
        .stats { display:grid; grid-template-columns:repeat(2,1fr); gap:20px; margin:24px 0 8px; }
        .stats4 { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin:0 0 20px; }
        .stat { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:16px; }
        .stat .lbl { font-size:12px; color:var(--muted); }
        .stat .val { margin-top:6px; font-size:30px; font-weight:700; }
        .stat a.lnk { display:inline-block; margin-top:8px; font-size:12px; font-weight:600; color:var(--green-btn); }
        .stat.draft { background:#f1f4f8; border-color:#d9e0ea; }
        .stat.proses { background:#fef3c7; border-color:#fcd34d; }
        .stat.proses .lbl { color:#b45309; }
        .stat.terima { background:#e7f6ef; border-color:#a7e3c9; }
        .stat.terima .lbl { color:var(--green); }
        .stat.tolak { background:#fee2e2; border-color:#fca5a5; }
        .stat.tolak .lbl { color:#b91c1c; }
        .bar { height:6px; background:#e5e7eb; border-radius:999px; margin-top:10px; overflow:hidden; }
        .bar span { display:block; height:100%; background:var(--green-btn); }

        /*judul bagian*/
        .head { margin:28px 0 14px; }
        .head h2 { margin:0; font-size:20px; }
        .head p { margin:4px 0 0; font-size:12px; color:var(--muted); }

        /*tabel*/
        .panel { background:#fff; border:1px solid #e5e7eb; border-radius:12px; overflow:hidden; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th { text-align:left; font-size:12px; color:var(--muted); font-weight:600; background:#f9fafb; padding:12px 16px; }
        td { padding:14px 16px; border-top:1px solid #e5e7eb; }
        td.nm { font-weight:600; }
        .badge { font-size:11px; font-weight:600; padding:5px 10px; border-radius:999px; }
        .badge.draft { background:#f1f4f8; color:#475569; }
        .badge.diproses { background:#fef3c7; color:#b45309; }
        .badge.diterima { background:#e7f6ef; color:var(--green); }
        .badge.ditolak { background:#fee2e2; color:#b91c1c; }
        .btn-detail { background:var(--green-btn); color:#fff; font-weight:600; font-size:13px; padding:8px 14px; border-radius:8px; }
        .btn-lanjut { background:var(--navy); color:#fff; font-weight:600; font-size:13px; padding:8px 14px; border-radius:8px; }
        .empty { padding:40px; text-align:center; color:var(--muted); font-size:14px; }

        @media (min-width: 1600px) { body { zoom: 1.2; } }
        @media (max-width: 900px) { .search { display:none; } .stats4 { grid-template-columns:repeat(2,1fr); } }
        @media (max-width: 600px) { .stats, .stats4 { grid-template-columns:1fr; } .menu { display:none; } }
    </style>
</head>
<body>
@php
    $nama = $user->name ?? 'Mahasiswa';
    $statusLabel = ['draft' => 'Draft', 'diproses' => 'Diproses', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'];
@endphp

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
        <a href="{{ route('beasiswa.index') }}" class="btn-cari">Cari Beasiswa</a>
    </section>

    {{-- Kesiapan sebelum mendaftar --}}
    <div class="stats">
        <div class="stat">
            <div class="lbl">Kelengkapan Profil</div>
            <div class="val">{{ $profilePercent }}%</div>
            <div class="bar"><span style="width: {{ $profilePercent }}%"></span></div>
            <a href="{{ route('profile.edit') }}" class="lnk">Lengkapi profil</a>
        </div>
        <div class="stat">
            <div class="lbl">Dokumen Utama</div>
            <div class="val">{{ $docUploaded }}/{{ $docTotal }}</div>
            <a href="{{ route('profile.documents') }}" class="lnk">Kelola dokumen</a>
        </div>
    </div>

    {{-- Pendaftaran saya --}}
    <div class="head">
        <h2>Pendaftaran Saya</h2>
        <p>Total {{ $regCounts['total'] }} pendaftaran beasiswa yang kamu ikuti.</p>
    </div>

    <div class="stats4">
        <div class="stat draft">
            <div class="lbl">Draft</div>
            <div class="val">{{ $regCounts['draft'] }}</div>
        </div>
        <div class="stat proses">
            <div class="lbl">Diproses</div>
            <div class="val">{{ $regCounts['diproses'] }}</div>
        </div>
        <div class="stat terima">
            <div class="lbl">Diterima</div>
            <div class="val">{{ $regCounts['diterima'] }}</div>
        </div>
        <div class="stat tolak">
            <div class="lbl">Ditolak</div>
            <div class="val">{{ $regCounts['ditolak'] }}</div>
        </div>
    </div>

    <div class="panel">
        @if ($registrations->isEmpty())
            <div class="empty">Belum ada pendaftaran. Pilih beasiswa lalu daftar untuk melihat statusnya di sini.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Beasiswa</th>
                        <th>Penyelenggara</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $r)
                        <tr>
                            <td class="nm">{{ $r['nama'] }}</td>
                            <td>{{ $r['penyelenggara'] }}</td>
                            <td>{{ $r['tanggal'] ? $r['tanggal']->translatedFormat('d M Y') : '-' }}</td>
                            <td><span class="badge {{ $r['status'] }}">{{ $statusLabel[$r['status']] ?? $r['status'] }}</span></td>
                            <td style="text-align:right">
                                @if ($r['status'] === 'draft')
                                    <a href="{{ route('student.scholarships.show', $r['scholarship_id']) }}" class="btn-lanjut">Lanjutkan</a>
                                @else
                                    <a href="{{ route('student.scholarships.show', $r['scholarship_id']) }}" class="btn-detail">Lihat Detail</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</main>
</body>
</html>