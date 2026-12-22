<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ScholarGO - Beranda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --green-btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { text-decoration:none; color:inherit; }

        /*navbar*/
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

        /*heroo*/
        .hero { background:var(--green); color:#fff; border-radius:16px; padding:24px; }
        .hero h1 { margin:0 0 6px; font-size:26px; font-weight:500; }
        .hero p { margin:0 0 20px; font-size:13px; opacity:.9; }
        .filters { display:flex; flex-wrap:wrap; gap:12px; align-items:center; }
        .sel { background:#fff; color:var(--navy); border-radius:8px; padding:8px 14px; width:220px; }
        .sel small { display:block; font-size:10px; color:var(--muted); }
        .sel select { width:100%; border:0; background:transparent; font:inherit; font-size:13px; font-weight:500; outline:none; padding:2px 0; }
        .btn-cari { background:var(--navy); color:#fff; border:0; border-radius:8px; height:50px; padding:0 28px;
                    font:inherit; font-size:14px; font-weight:600; cursor:pointer; }
        .count { font-size:13px; opacity:.9; }
        .btn-reset { color:#fff; font-size:13px; text-decoration:underline; opacity:.9; }

        /*heading*/
        .head { display:flex; justify-content:space-between; align-items:flex-end; margin:28px 0 16px; }
        .head h2 { margin:0; font-size:20px; }
        .head p { margin:4px 0 0; font-size:12px; color:var(--muted); }
        .sort { font-size:12px; color:var(--muted); }
        .sort select { border:0; background:transparent; font:inherit; font-weight:600; color:var(--navy); cursor:pointer; outline:none; }

        /*card*/
        .grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:16px; display:flex; flex-direction:column; }
        .org { display:flex; align-items:center; gap:10px; font-size:12px; color:var(--muted); }
        .org span.ic { width:36px; height:36px; background:#eef2f9; border-radius:8px; display:flex; align-items:center; justify-content:center; }
        .card h3 { margin:16px 0 28px; font-size:18px; }
        .row { display:flex; justify-content:space-between; align-items:center; }
        .badge { background:#e7f6ef; color:var(--green); font-size:11px; font-weight:600; padding:5px 10px; border-radius:999px; }
        .sisa { font-size:11px; font-weight:600; color:#b45309; }
        .meta { font-size:11px; color:var(--muted); }
        .btn-detail { background:var(--green-btn); color:#fff; font-weight:600; font-size:14px; padding:12px 16px; border-radius:8px; }
        .btn-bookmark { background:#fff; color:var(--green); border:1px solid #a7f3d0; border-radius:8px; padding:8px 10px; font:inherit; font-size:12px; font-weight:600; cursor:pointer; }
        .btn-bookmark:hover { background:#ecfdf5; }
        .card .row + .row { margin-top:14px; }

        .empty { background:#fff; border:1px dashed #cbd5e1; border-radius:12px; padding:48px; text-align:center; color:var(--muted); grid-column:1/-1; }

        /*search & filter*/
        .result-info { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; background:#fff; border:1px solid #e5e7eb;
                       border-radius:10px; padding:12px 16px; margin-bottom:16px; font-size:13px; }
        .result-info b { color:var(--green); }
        .result-info a { color:var(--green-btn); font-weight:600; }
        .chips { display:flex; gap:8px; flex-wrap:wrap; }
        .chip { background:#e7f6ef; color:var(--green); font-size:12px; font-weight:600; padding:4px 10px; border-radius:999px; }
        .empty h4 { margin:0 0 6px; font-size:16px; color:var(--navy); }
        .empty p { margin:0 0 14px; font-size:13px; }
        .empty a { display:inline-block; background:var(--green-btn); color:#fff; font-weight:600; font-size:13px; padding:10px 16px; border-radius:8px; }

        .foot { margin-top:24px; font-size:12px; color:var(--muted); }

        /*faq (PBI-32)*/
        .faq-section { margin-top:48px; padding-top:36px; border-top:1px solid #e5e7eb; display:grid; grid-template-columns:1fr 1.6fr; gap:36px; align-items:start; }
        .faq-badge { display:inline-block; background:#e7f6ef; color:var(--green); font-size:12px; font-weight:600; padding:5px 12px; border-radius:999px; margin-bottom:12px; }
        .faq-intro h2 { margin:0 0 10px; font-size:24px; line-height:1.3; color:var(--navy); }
        .faq-intro p { margin:0; font-size:13px; line-height:1.65; color:var(--muted); }
        .faq-list { display:flex; flex-direction:column; gap:12px; }
        .faq-item { background:#fff; border:1px solid #e5e7eb; border-radius:12px; overflow:hidden; transition:border-color .18s ease, box-shadow .18s ease; }
        .faq-item.open { border-color:#a7f3d0; box-shadow:0 4px 14px rgba(5,150,105,.07); }
        .faq-trigger { width:100%; background:transparent; border:0; padding:16px 20px; display:flex; align-items:center; justify-content:space-between; gap:16px; text-align:left; font:inherit; font-size:14px; font-weight:600; color:var(--navy); cursor:pointer; }
        .faq-trigger:hover { color:var(--green-btn); }
        .faq-icon { width:28px; height:28px; border-radius:50%; background:#f1f5f9; color:var(--navy); display:inline-flex; align-items:center; justify-content:center; font-size:18px; font-weight:500; line-height:1; flex-shrink:0; transition:transform .2s ease, background .2s ease, color .2s ease; }
        .faq-item.open .faq-icon { background:#e7f6ef; color:var(--green); transform:rotate(45deg); }
        .faq-panel { display:none; padding:0 20px 18px; font-size:13px; line-height:1.65; color:#4b5563; }
        .faq-item.open .faq-panel { display:block; }

        @media (min-width: 1600px) { body { zoom: 1.2; } }
        @media (max-width: 900px) { .grid { grid-template-columns:repeat(2,1fr); } .search { display:none; } .faq-section { grid-template-columns:1fr; gap:20px; } }
        @media (max-width: 600px) { .grid { grid-template-columns:1fr; } .menu { display:none; } .sel { width:100%; } }
    </style>
</head>
<body>
@php
    $nama = auth()->user()?->name ?? 'Mahasiswa';
@endphp

@include('partials.student-header')
<header class="nav">
    <a href="{{ route('beasiswa.index') }}" class="logo"><span class="emo">🎓</span><span>Scholar<b>GO</b></span></a>

    <div class="search">
        <input form="filter-form" type="search" name="q" value="{{ $keyword }}"
               maxlength="100" placeholder="Cari Beasiswa" autocomplete="off">
    </div>

    <nav class="menu">
        <a href="{{ route('beasiswa.index') }}" class="{{ request()->routeIs('beasiswa.*') ? 'on' : '' }}">Beranda</a>
        @auth
            <a href="{{ route('student.applications.index') }}" class="{{ request()->routeIs('student.applications.*') ? 'on' : '' }}">Pendaftaranku</a>
            <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'on' : '' }}" title="Notifikasi" style="display:inline-flex; align-items:center; gap:6px;">
                Notifikasi
                @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
                @if($unread)
                    <span style="background:#ef4444; color:#fff; font-size:11px; font-weight:700; padding:1px 6px; border-radius:999px; line-height:1.4;">{{ $unread }}</span>
                @endif
            </a>
            <a href="{{ route('pendaftaran.index') }}">Pendaftaranku</a>
            @if(auth()->user()->role === \App\Models\User::ROLE_STUDENT)
                <a href="{{ route('student.bookmarks.index') }}">🔖 Tersimpan</a>
                <a href="{{ route('student.applications.drafts.index') }}">Draf Saya</a>
            @if (auth()->user()->role === \App\Models\User::ROLE_STUDENT)
                <a href="{{ route('student.dashboard') }}">Dashboard</a>
            @endif
            <a href="{{ route('profile.show') }}">Profil</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline; margin:0;">
                @csrf
                <button type="submit" style="background:none; border:none; color:#ef4444; font:inherit; font-size:14px; font-weight:500; cursor:pointer; padding:0;">Keluar</button>
            </form>
            <a href="{{ route('profile.show') }}" class="avatar" title="{{ $nama }}">{{ strtoupper(substr($nama, 0, 1)) }}</a>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>
</header>

<main class="wrap">
    @if (session('status'))
        <div role="status" style="margin-bottom:16px;padding:12px 16px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;color:#047857;font-size:13px;font-weight:600;">
            {{ session('status') }}
        </div>
    @endif
    <form id="filter-form" method="GET" action="{{ route('beasiswa.index') }}">
        <section class="hero">
            <h1>Temukan &amp; Daftar Beasiswa Impianmu dengan Mudah</h1>
            <p>Halo, {{ $nama }}! Langkah besar masa depanmu dimulai dari sini.</p>

            <div class="filters">
                <label class="sel">
                    <small>Batas Waktu</small>
                    <select name="batas_waktu">
                        <option value="">Semua batas waktu</option>
                        @foreach ([7 => '7 hari ke depan', 14 => '14 hari ke depan', 30 => '30 hari ke depan'] as $v => $l)
                            <option value="{{ $v }}" @selected(request('batas_waktu') == $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="sel">
                    <small>Jenjang</small>
                    <select name="jenjang">
                        <option value="">Semua jenjang</option>
                        @foreach (['D3', 'D4', 'S1', 'S2', 'S3'] as $j)
                            <option value="{{ $j }}" @selected(request('jenjang') == $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="sel">
                    <small>Jenis Pendanaan</small>
                    <select name="pendanaan">
                        <option value="">Semua pendanaan</option>
                        @foreach (['Pendanaan Penuh', 'Pendanaan Parsial'] as $p)
                            <option value="{{ $p }}" @selected(request('pendanaan') == $p)>{{ $p }}</option>
                        @endforeach
                    </select>
                </label>

                <button type="submit" class="btn-cari">Cari Beasiswa</button>
                <span class="count">{{ $beasiswas->total() }} peluang tersedia</span>
                @if ($filter)
                    <a href="{{ route('beasiswa.index', array_filter(['q' => $keyword])) }}" class="btn-reset">Reset filter</a>
                @endif
            </div>
        </section>

        <div class="head">
            <div>
                <h2>Pilihan beasiswa untukmu</h2>
                <p>Temukan dukungan yang sesuai dengan mimpi dan potensimu.</p>
            </div>
            <label class="sort">Urutkan:
                <select name="urutan" onchange="this.form.submit()">
                    <option value="" @selected(!request('urutan'))>Paling relevan</option>
                    <option value="deadline" @selected(request('urutan') == 'deadline')>Deadline terdekat</option>
                    <option value="terbaru" @selected(request('urutan') == 'terbaru')>Terbaru</option>
                </select>
            </label>
        </div>
    </form>

    @if ($keyword !== '' || $filter)
        <div class="result-info">
            <span>
                {{ $beasiswas->total() }} beasiswa ditemukan
                @if ($keyword !== '') untuk <b>"{{ $keyword }}"</b> @endif
            </span>
            <div class="chips">
                @if (request('batas_waktu')) <span class="chip">≤ {{ request('batas_waktu') }} hari</span> @endif
                @if (request('jenjang')) <span class="chip">{{ request('jenjang') }}</span> @endif
                @if (request('pendanaan')) <span class="chip">{{ request('pendanaan') }}</span> @endif
            </div>
            <a href="{{ route('beasiswa.index') }}">Reset semua</a>
        </div>
    @endif

    <div class="grid">
        @forelse ($beasiswas as $b)
            <article class="card">
                <div class="org">
                    <span class="ic">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0f2744" stroke-width="1.6">
                            <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>
                        </svg>
                    </span>
                    {{ $b->penyelenggara }}
                    @auth
                        @if(auth()->user()->role === \App\Models\User::ROLE_STUDENT)
                            @include('partials.liquid-heart', ['beasiswa' => $b, 'saved' => in_array($b->id, $bookmarkedIds, true)])
                            @if(in_array($b->id, $bookmarkedIds, true))
                                <form method="POST" action="{{ route('student.bookmarks.destroy', $b) }}" style="margin-left:auto">
                                    @csrf @method('DELETE')
                                    <button class="btn-bookmark" type="submit" aria-label="Hapus {{ $b->nama }} dari bookmark">🔖 Tersimpan</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('student.bookmarks.store', $b) }}" style="margin-left:auto">
                                    @csrf
                                    <button class="btn-bookmark" type="submit" aria-label="Simpan {{ $b->nama }} ke bookmark">♧ Simpan</button>
                                </form>
                            @endif
                        @endif
                    @endauth
                </div>

                <h3>{{ $b->nama }}</h3>

                <div class="row">
                    <span class="badge">{{ $b->jenis_pendanaan }}</span>
                    <span class="sisa">Sisa {{ $b->sisa_hari }} hari</span>
                </div>

                <div class="row">
                    <span class="meta">{{ $b->jenjang }} · {{ $b->lokasi }}</span>
                    <a href="{{ route('student.scholarships.show', $b->id) }}" class="btn-detail">Lihat Detail</a>
                </div>
            </article>
        @empty
            <div class="empty">
                @if ($keyword !== '' || $filter)
                    <h4>Tidak ada beasiswa yang cocok</h4>
                    <p>Coba ubah atau kurangi filter, atau pakai kata kunci lain.</p>
                @else
                    <h4>Belum ada beasiswa yang tersedia</h4>
                    <p>Silakan cek kembali nanti.</p>
                @endif
                <a href="{{ route('beasiswa.index') }}">Lihat semua beasiswa</a>
            </div>
        @endforelse
    </div>

    <div class="foot">
        @if ($beasiswas->total())
            Menampilkan {{ $beasiswas->firstItem() }}–{{ $beasiswas->lastItem() }} dari {{ $beasiswas->total() }} beasiswa
        @endif
    </div>

    <!-- Pusat Bantuan / FAQ (PBI-32) -->
    @php
        $faqItems = request()->boolean('empty_faq') ? [] : [
            [
                'question' => 'Bagaimana cara mendaftar program beasiswa di ScholarGO?',
                'answer'   => 'Pilih program beasiswa yang tersedia di halaman Beranda, lalu klik Lihat Detail untuk memeriksa syarat, dokumen wajib, dan jadwal pendaftaran. Pastikan profil akademik sudah lengkap sebelum mengirimkan pendaftaran.',
            ],
            [
                'question' => 'Bagaimana cara mengetahui status kelengkapan dokumen persyaratan saya?',
                'answer'   => 'Buka menu Pendaftaranku di bilah navigasi atas, lalu klik Lihat Detail pada program beasiswa yang kamu ikuti. Di sana tercantum status setiap dokumen persyaratan: Valid, Tidak Valid, atau Belum diperiksa.',
            ],
            [
                'question' => "Apa yang harus saya lakukan jika dokumen ditandai 'Tidak Valid'?",
                'answer'   => 'Masuk ke halaman detail pendaftaran melalui menu Pendaftaranku dan baca kotak Catatan revisi penyelenggara pada dokumen yang ditandai Tidak Valid. Segera perbaiki berkas sesuai arahan revisi sebelum batas waktu pendaftaran berakhir.',
            ],
            [
                'question' => 'Apa perbedaan status Menunggu Verifikasi dan Diverifikasi?',
                'answer'   => 'Menunggu Verifikasi berarti berkasmu sedang dalam pemeriksaan penyelenggara. Diverifikasi berarti seluruh dokumen persyaratanmu telah dinyatakan valid.',
            ],
            [
                'question' => 'Apakah saya bisa memantau batas waktu pendaftaran setiap beasiswa?',
                'answer'   => 'Ya, sisa hari pendaftaran ditampilkan pada setiap kartu beasiswa di Beranda serta pada halaman Detail Beasiswa. Kamu juga dapat memakai filter Batas Waktu untuk mencari beasiswa yang akan segera ditutup.',
            ],
        ];
    @endphp

    <section class="faq-section" aria-labelledby="faq-heading">
        <div class="faq-intro">
            <span class="faq-badge">Pusat Bantuan</span>
            <h2 id="faq-heading">Pertanyaan yang sering ditanyakan</h2>
            <p>Temukan jawaban cepat seputar alur pendaftaran beasiswa, kelengkapan berkas, dan status verifikasi dokumen di ScholarGO.</p>
        </div>

        <div class="faq-list" id="faq-accordion">
            @forelse ($faqItems as $index => $faq)
                <div class="faq-item">
                    <button type="button"
                            class="faq-trigger"
                            aria-expanded="false"
                            aria-controls="faq-panel-{{ $index }}">
                        <span>{{ $faq['question'] }}</span>
                        <span class="faq-icon" aria-hidden="true">+</span>
                    </button>
                    <div id="faq-panel-{{ $index }}" class="faq-panel">
                        {{ $faq['answer'] }}
                    </div>
                </div>
            @empty
                <div class="faq-empty" style="background:#fff;border:1px dashed #cbd5e1;border-radius:16px;padding:28px 24px;text-align:center;color:#64748b;font-size:14px;">
                    <strong style="display:block;color:#0f172a;font-size:15px;margin-bottom:4px;">Belum ada pertanyaan FAQ yang tersedia</strong>
                    <span>Informasi pertanyaan yang sering ditanyakan akan segera ditampilkan di sini.</span>
                </div>
            @endforelse
        </div>
    </section>
</main>

<script>
    document.querySelectorAll('#faq-accordion .faq-trigger').forEach(function (button) {
        button.addEventListener('click', function () {
            const item = button.closest('.faq-item');
            const isOpen = item.classList.contains('open');

            document.querySelectorAll('#faq-accordion .faq-item.open').forEach(function (openItem) {
                if (openItem !== item) {
                    openItem.classList.remove('open');
                    const openBtn = openItem.querySelector('.faq-trigger');
                    if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
                }
            });

            item.classList.toggle('open', !isOpen);
            button.setAttribute('aria-expanded', String(!isOpen));
        });
    });
</script>
</body>
</html>
