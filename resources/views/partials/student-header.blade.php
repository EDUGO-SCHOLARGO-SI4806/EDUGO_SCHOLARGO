<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    /* Ukuran dan font dikunci di sini supaya navbar sama persis di semua halaman. */
    html { scrollbar-gutter:stable; }
    .sg-student-header, .sg-student-header * { box-sizing:border-box; font-family:'Plus Jakarta Sans',system-ui,sans-serif; line-height:1.5; }
    .sg-student-header form { margin:0; }
    .sg-student-header a { text-decoration:none; }
    .sg-student-header { background:#fff; border-bottom:1px solid #e5e7eb; position:sticky; top:0; z-index:30; padding:0; display:block; }
    .sg-student-header .student-header-inner { max-width:1400px; min-height:64px; margin:auto; padding:10px 24px; display:flex; align-items:center; gap:20px; }
    .sg-student-header .student-header-search { flex:1; max-width:280px; margin-left:auto; }
    .sg-student-header .student-header-search input { width:100%; border:1px solid #e2e8f0; background:#f8fafc; border-radius:999px; padding:9px 14px; font-size:13px; color:#0f2744; outline-color:#059669; }
    .sg-student-header .student-header-links { display:flex; align-items:center; gap:12px; margin-left:auto; }
    .sg-student-header .student-logout { border:0; background:transparent; color:#b91c1c; font-size:13px; font-weight:600; cursor:pointer; padding:8px; }
    .sg-student-header .student-avatar { width:36px; height:36px; flex:none; border-radius:50%; background:#047857; color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:14px; font-weight:700; }
    .sg-student-header .student-avatar:hover { background:#059669; }
    .sg-student-header .student-avatar:focus-visible { outline:2px solid #059669; outline-offset:2px; }
    .sg-student-header .pill-link { padding:8px 11px; }
    .sg-student-header .student-unread { margin-left:6px; padding:1px 6px; border-radius:999px; background:#ef4444; color:#fff; font-size:11px; font-weight:700; line-height:1.4; }
    @media(max-width:1360px) {
        .sg-student-header .student-header-inner { flex-wrap:wrap; gap:4px 20px; }
        .sg-student-header .student-header-links { width:100%; margin:0; overflow-x:auto; }
        .sg-student-header .student-header-links form { margin-left:auto; }
    }
    @media(max-width:900px) { .sg-student-header .student-header-search { display:none; }
        .sg-student-header .student-header-inner { position:relative; }
        .sg-student-header .student-avatar { position:absolute; top:10px; right:16px; }
    }
    @media(max-width:650px) {
        .sg-student-header .student-header-inner { flex-wrap:wrap; gap:4px; padding:10px 12px; }
        .sg-student-header .student-header-links { width:100%; margin:0; overflow-x:auto; gap:4px; }
        .sg-student-header .student-logout { white-space:nowrap; }
    }
</style>
<header class="sg-student-header">
    <div class="student-header-inner">
        @include('partials.brand')
        @isset($searchForm)
            {{-- Di katalog, kata kunci ikut terkirim bersama filter. --}}
            <div class="student-header-search">
                <input form="{{ $searchForm }}" type="search" name="q" value="{{ $searchValue ?? '' }}" maxlength="100" placeholder="Cari beasiswa" aria-label="Cari beasiswa" autocomplete="off">
            </div>
        @else
            <form class="student-header-search" method="GET" action="{{ $searchAction ?? route('beasiswa.index') }}">
                <input type="search" name="q" value="{{ $searchValue ?? '' }}" maxlength="100" placeholder="{{ $searchLabel ?? 'Cari beasiswa' }}" aria-label="{{ $searchLabel ?? 'Cari beasiswa' }}" autocomplete="off">
            </form>
        @endisset
        <nav class="student-header-links" aria-label="Navigasi mahasiswa">
            <div class="pill-nav">
                <a class="pill-link" href="{{ route('beasiswa.index') }}" @if(request()->routeIs('beasiswa.*', 'student.scholarships.*', 'student.applications.*') && !request()->routeIs('student.applications.drafts.*', 'student.applications.index', 'student.applications.show')) aria-current="page" @endif>Beranda</a>
                @auth
                    <a class="pill-link" href="{{ route('student.applications.index') }}" @if(request()->routeIs('student.applications.index', 'student.applications.show', 'pendaftaran.dokumen.*', 'pendaftaran.dokumen-terkirim.*', 'pendaftaran.lampiran.*')) aria-current="page" @endif>Pendaftaranku</a>
                    @if(auth()->user()->role === \App\Models\User::ROLE_STUDENT)
                        <a class="pill-link" href="{{ route('pendaftaran.index') }}" @if(request()->routeIs('pendaftaran.index', 'pendaftaran.show')) aria-current="page" @endif>Jadwal Seleksi</a>
                        <a class="pill-link" href="{{ route('student.bookmarks.index') }}" @if(request()->routeIs('student.bookmarks.*')) aria-current="page" @endif>Tersimpan</a>
                        <a class="pill-link" href="{{ route('student.applications.drafts.index') }}" @if(request()->routeIs('student.applications.drafts.*')) aria-current="page" @endif>Draf Saya</a>
                        <a class="pill-link" href="{{ route('student.dashboard') }}" @if(request()->routeIs('student.dashboard')) aria-current="page" @endif>Dashboard</a>
                    @endif
                    @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
                    <a class="pill-link" href="{{ route('notifications.index') }}" @if(request()->routeIs('notifications.*')) aria-current="page" @endif>Notifikasi @if($unread)<span class="student-unread">{{ $unread }}</span>@endif</a>
                    <a class="pill-link" href="{{ route('profile.show') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>Profil</a>
                @endauth
            </div>
            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="student-logout" type="submit">Keluar</button>
            </form>
            <a class="student-avatar" href="{{ route('profile.show') }}" title="{{ auth()->user()->name }}" aria-label="Profil {{ auth()->user()->name }}">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</a>
            @else
                <a class="pill-link" href="{{ route('login') }}">Masuk</a>
                <a class="pill-link" href="{{ route('register') }}">Daftar</a>
            @endauth
        </nav>
    </div>
</header>
@include('partials.pill-slide')
