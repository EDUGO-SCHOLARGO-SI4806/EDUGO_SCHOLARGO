<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Draf Pendaftaran - ScholarGO</title>
    @include('pendaftaran.gaya')
    <style>
        .notice { padding:12px 16px; margin-bottom:18px; background:#ecfdf5; border:1px solid #a7f3d0; border-radius:10px; color:#047857; font-size:14px; font-weight:600; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
        article.card { padding:20px; display:flex; flex-direction:column; gap:12px; }
        .alur-daftar article.card { margin-bottom:0 !important; } .alur-daftar article.card h2 { margin:0; }
        .tag { align-self:flex-start; border:1px solid #fde68a; border-radius:999px; padding:4px 12px; background:#fffbeb; color:#b45309; font-size:12px; font-weight:600; }
        .org,.updated { color:var(--muted); font-size:12px; }
        .actions { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:auto; padding-top:8px; }
        .empty { grid-column:1/-1; background:#fff; border:1px dashed #cbd5e1; border-radius:16px; padding:48px 20px; text-align:center; color:var(--muted); }
        .empty h2 { color:#0f2744; }
        .pages { margin-top:20px; }
        @media(max-width:650px) { .grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
@include('partials.student-header')
<main class="alur-daftar lebar">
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
                        <a class="btn btn-utama" href="{{ route('student.applications.create', $application->scholarship) }}">Lanjutkan draf →</a>
                    @else
                        <span class="org">Beasiswa sudah tidak tersedia</span>
                    @endif
                </div>
            </article>
        @empty
            <div class="empty">
                <h2>Belum ada draf pendaftaran</h2>
                <p>Saat mengisi formulir, pilih “Simpan sebagai draf” untuk melanjutkannya nanti.</p>
                <a class="btn btn-utama" href="{{ route('beasiswa.index') }}">Cari beasiswa</a>
            </div>
        @endforelse
    </div>
    <div class="pages">{{ $applications->links() }}</div>
</main>
</body>
</html>
