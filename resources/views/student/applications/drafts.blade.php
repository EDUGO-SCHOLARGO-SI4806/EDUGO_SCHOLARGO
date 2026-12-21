<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Draf Pendaftaran - ScholarGO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --green-btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:'Plus Jakarta Sans',system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { color:inherit; text-decoration:none; }
        header { background:#fff; border-bottom:1px solid #e5e7eb; min-height:64px; padding:12px 32px; display:flex; align-items:center; justify-content:space-between; }
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --green-btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Inter,system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { color:inherit; text-decoration:none; }
        header { background:#fff; border-bottom:1px solid #e5e7eb; padding:16px 32px; display:flex; align-items:center; justify-content:space-between; }
        .logo { font-size:20px; font-weight:700; }.logo b { color:var(--green-btn); font-weight:500; }
        .back { color:var(--green); font-size:13px; font-weight:600; }
        main { max-width:1000px; margin:32px auto; padding:0 20px 48px; }
        h1 { margin:0 0 6px; font-size:26px; }.subtitle { color:var(--muted); font-size:14px; margin:0 0 22px; }
        .notice { padding:12px 16px; margin-bottom:18px; background:#ecfdf5; border:1px solid #a7f3d0; border-radius:10px; color:var(--green); font-size:13px; font-weight:600; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:20px; display:flex; flex-direction:column; gap:12px; }
        .tag { align-self:flex-start; border-radius:999px; padding:5px 10px; background:#fef3c7; color:#92400e; font-size:11px; font-weight:700; }
        h2 { margin:0; font-size:18px; }.org,.updated { color:var(--muted); font-size:12px; }
        .actions { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:auto; padding-top:8px; }
        .continue { background:var(--green-btn); color:#fff; border-radius:8px; padding:10px 14px; font-size:13px; font-weight:700; }
        .empty { grid-column:1/-1; background:#fff; border:1px dashed #cbd5e1; border-radius:14px; padding:48px 20px; text-align:center; color:var(--muted); }
        .empty h2 { color:var(--navy); margin-bottom:8px; }.empty p { font-size:13px; }
        .pages { margin-top:20px; }
        @media(max-width:650px) { header{padding:15px 18px}main{margin-top:24px;padding:0 14px 36px}.grid{grid-template-columns:1fr}.card{padding:18px} }
    </style>
</head>
<body>
@include('partials.student-header')
<header>
    <a href="{{ route('beasiswa.index') }}" class="logo">🎓 Scholar<b>GO</b></a>
    <a href="{{ route('beasiswa.index') }}" class="back">← Katalog beasiswa</a>
</header>
<main>
    <h1>Draf Pendaftaran</h1>
    <p class="subtitle">Formulir yang belum dikirim tersimpan di sini. Kamu bisa melanjutkannya kapan saja.</p>
    @if(session('draft_status')) <div role="status" class="notice">{{ session('draft_status') }}</div> @endif
    <div class="grid">
        @forelse($applications as $application)
            <article class="card">
                <span class="tag">Belum dikirim</span>
                <h2>{{ $application->scholarship?->name ?? 'Beasiswa tidak tersedia' }}</h2>
                @if($application->scholarship)
                    <div class="org">Penyelenggara: {{ $application->scholarship->organizer }}</div>
                @endif
                <div class="updated">Terakhir diperbarui {{ $application->updated_at->translatedFormat('d F Y, H:i') }}</div>
                <div class="actions">
                    <span class="org">Status: Draf</span>
                    @if($application->scholarship)
                        <a class="continue" href="{{ route('student.applications.create', $application->scholarship) }}">Lanjutkan draf →</a>
                    @else
                        <span class="org">Beasiswa sudah tidak tersedia</span>
                    @endif
                </div>
            </article>
        @empty
            <div class="empty">
                <h2>Belum ada draf pendaftaran</h2>
                <p>Saat mengisi formulir, pilih “Simpan sebagai draf” untuk melanjutkannya nanti.</p>
                <a class="continue" href="{{ route('beasiswa.index') }}">Cari beasiswa</a>
            </div>
        @endforelse
    </div>
    <div class="pages">{{ $applications->links() }}</div>
</main>
</body>
</html>
