<style>
    .sg-student-header { background:#fff; border-bottom:1px solid #e5e7eb; position:sticky; top:0; z-index:30; padding:0; display:block; }
    .sg-student-header .student-header-inner { max-width:1280px; min-height:64px; margin:auto; padding:10px 24px; display:flex; align-items:center; gap:20px; }
    .sg-student-header .student-header-search { flex:1; max-width:280px; margin-left:auto; }
    .sg-student-header .student-header-search input { width:100%; border:1px solid #e2e8f0; background:#f8fafc; border-radius:999px; padding:9px 14px; font:inherit; font-size:13px; }
    .sg-student-header .student-header-links { display:flex; align-items:center; gap:12px; margin-left:auto; }
    .sg-student-header .student-logout { border:0; background:transparent; color:#b91c1c; font:inherit; font-size:13px; font-weight:600; cursor:pointer; padding:8px; }
    @media(max-width:900px) { .sg-student-header .student-header-search { display:none; } }
    @media(max-width:650px) {
        .sg-student-header .student-header-inner { flex-wrap:wrap; gap:4px; padding:10px 12px; }
        .sg-student-header .student-header-links { width:100%; margin:0; overflow-x:auto; gap:4px; }
        .sg-student-header .student-logout { white-space:nowrap; }
    }
</style>
<header class="sg-student-header">
    <div class="student-header-inner">
        @include('partials.brand')
        <form class="student-header-search" method="GET" action="{{ route('beasiswa.index') }}">
            <input type="search" name="q" placeholder="Cari beasiswa" aria-label="Cari beasiswa">
        </form>
        <nav class="student-header-links" aria-label="Navigasi mahasiswa">
            <div class="pill-nav">
                <a class="pill-link" href="{{ route('beasiswa.index') }}" @if(request()->routeIs('beasiswa.*', 'student.scholarships.*', 'student.applications.*') && !request()->routeIs('student.applications.drafts.*')) aria-current="page" @endif>Beranda</a>
                @if(auth()->user()?->role === \App\Models\User::ROLE_STUDENT)
                    <a class="pill-link" href="{{ route('student.bookmarks.index') }}" @if(request()->routeIs('student.bookmarks.*')) aria-current="page" @endif>Tersimpan</a>
                    <a class="pill-link" href="{{ route('student.applications.drafts.index') }}" @if(request()->routeIs('student.applications.drafts.*')) aria-current="page" @endif>Draf Saya</a>
                @endif
                <a class="pill-link" href="{{ route('profile.show') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>Profil</a>
                <button class="pill-link" type="button" disabled title="Halaman notifikasi belum tersedia" style="border:0;background:transparent;cursor:not-allowed">Notifikasi</button>
            </div>
            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="student-logout" type="submit">Keluar</button>
            </form>
            @else
                <a class="pill-link" href="{{ route('login') }}">Masuk</a>
                <a class="pill-link" href="{{ route('register') }}">Daftar</a>
            @endauth
        </nav>
    </div>
</header>
@include('partials.pill-slide')
