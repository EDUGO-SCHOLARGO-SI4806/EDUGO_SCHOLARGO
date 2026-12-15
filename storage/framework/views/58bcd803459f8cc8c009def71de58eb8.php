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
<?php
    $nama = auth()->user()?->name ?? 'Mahasiswa';
?>

<header class="nav">
    <a href="<?php echo e(route('beasiswa.index')); ?>" class="logo"><span class="emo">🎓</span><span>Scholar<b>GO</b></span></a>

    <div class="search">
        <input form="filter-form" type="search" name="q" value="<?php echo e($keyword); ?>"
               maxlength="100" placeholder="Cari Beasiswa" autocomplete="off">
    </div>

    <nav class="menu">
        <a href="<?php echo e(route('beasiswa.index')); ?>" class="<?php echo e(request()->routeIs('beasiswa.*') ? 'on' : ''); ?>">Beranda</a>
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('student.applications.index')); ?>" class="<?php echo e(request()->routeIs('student.applications.*') ? 'on' : ''); ?>">Pendaftaranku</a>
            <a href="#notifikasi" title="Notifikasi">Notifikasi</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline; margin:0;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="background:none; border:none; color:#ef4444; font:inherit; font-size:14px; font-weight:500; cursor:pointer; padding:0;">Keluar</button>
            </form>
            <a href="<?php echo e(route('profile.show')); ?>" class="avatar" title="<?php echo e($nama); ?>"><?php echo e(strtoupper(substr($nama, 0, 1))); ?></a>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>">Masuk</a>
            <a href="<?php echo e(route('register')); ?>">Daftar</a>
        <?php endif; ?>
    </nav>
</header>

<main class="wrap">
    <form id="filter-form" method="GET" action="<?php echo e(route('beasiswa.index')); ?>">
        <section class="hero">
            <h1>Temukan &amp; Daftar Beasiswa Impianmu dengan Mudah</h1>
            <p>Halo, <?php echo e($nama); ?>! Langkah besar masa depanmu dimulai dari sini.</p>

            <div class="filters">
                <label class="sel">
                    <small>Batas Waktu</small>
                    <select name="batas_waktu">
                        <option value="">Semua batas waktu</option>
                        <?php $__currentLoopData = [7 => '7 hari ke depan', 14 => '14 hari ke depan', 30 => '30 hari ke depan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($v); ?>" <?php if(request('batas_waktu') == $v): echo 'selected'; endif; ?>><?php echo e($l); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>

                <label class="sel">
                    <small>Jenjang</small>
                    <select name="jenjang">
                        <option value="">Semua jenjang</option>
                        <?php $__currentLoopData = ['D3', 'D4', 'S1', 'S2', 'S3']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($j); ?>" <?php if(request('jenjang') == $j): echo 'selected'; endif; ?>><?php echo e($j); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>

                <label class="sel">
                    <small>Jenis Pendanaan</small>
                    <select name="pendanaan">
                        <option value="">Semua pendanaan</option>
                        <?php $__currentLoopData = ['Pendanaan Penuh', 'Pendanaan Parsial']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p); ?>" <?php if(request('pendanaan') == $p): echo 'selected'; endif; ?>><?php echo e($p); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>

                <button type="submit" class="btn-cari">Cari Beasiswa</button>
                <span class="count"><?php echo e($beasiswas->total()); ?> peluang tersedia</span>
                <?php if($filter): ?>
                    <a href="<?php echo e(route('beasiswa.index', array_filter(['q' => $keyword]))); ?>" class="btn-reset">Reset filter</a>
                <?php endif; ?>
            </div>
        </section>

        <div class="head">
            <div>
                <h2>Pilihan beasiswa untukmu</h2>
                <p>Temukan dukungan yang sesuai dengan mimpi dan potensimu.</p>
            </div>
            <label class="sort">Urutkan:
                <select name="urutan" onchange="this.form.submit()">
                    <option value="" <?php if(!request('urutan')): echo 'selected'; endif; ?>>Paling relevan</option>
                    <option value="deadline" <?php if(request('urutan') == 'deadline'): echo 'selected'; endif; ?>>Deadline terdekat</option>
                    <option value="terbaru" <?php if(request('urutan') == 'terbaru'): echo 'selected'; endif; ?>>Terbaru</option>
                </select>
            </label>
        </div>
    </form>

    <?php if($keyword !== '' || $filter): ?>
        <div class="result-info">
            <span>
                <?php echo e($beasiswas->total()); ?> beasiswa ditemukan
                <?php if($keyword !== ''): ?> untuk <b>"<?php echo e($keyword); ?>"</b> <?php endif; ?>
            </span>
            <div class="chips">
                <?php if(request('batas_waktu')): ?> <span class="chip">≤ <?php echo e(request('batas_waktu')); ?> hari</span> <?php endif; ?>
                <?php if(request('jenjang')): ?> <span class="chip"><?php echo e(request('jenjang')); ?></span> <?php endif; ?>
                <?php if(request('pendanaan')): ?> <span class="chip"><?php echo e(request('pendanaan')); ?></span> <?php endif; ?>
            </div>
            <a href="<?php echo e(route('beasiswa.index')); ?>">Reset semua</a>
        </div>
    <?php endif; ?>

    <div class="grid">
        <?php $__empty_1 = true; $__currentLoopData = $beasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="card">
                <div class="org">
                    <span class="ic">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0f2744" stroke-width="1.6">
                            <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>
                        </svg>
                    </span>
                    <?php echo e($b->penyelenggara); ?>

                </div>

                <h3><?php echo e($b->nama); ?></h3>

                <div class="row">
                    <span class="badge"><?php echo e($b->jenis_pendanaan); ?></span>
                    <span class="sisa">Sisa <?php echo e($b->sisa_hari); ?> hari</span>
                </div>

                <div class="row">
                    <span class="meta"><?php echo e($b->jenjang); ?> · <?php echo e($b->lokasi); ?></span>
                    <a href="<?php echo e(route('student.scholarships.show', $b->id)); ?>" class="btn-detail">Lihat Detail</a>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty">
                <?php if($keyword !== '' || $filter): ?>
                    <h4>Tidak ada beasiswa yang cocok</h4>
                    <p>Coba ubah atau kurangi filter, atau pakai kata kunci lain.</p>
                <?php else: ?>
                    <h4>Belum ada beasiswa yang tersedia</h4>
                    <p>Silakan cek kembali nanti.</p>
                <?php endif; ?>
                <a href="<?php echo e(route('beasiswa.index')); ?>">Lihat semua beasiswa</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="foot">
        <?php if($beasiswas->total()): ?>
            Menampilkan <?php echo e($beasiswas->firstItem()); ?>–<?php echo e($beasiswas->lastItem()); ?> dari <?php echo e($beasiswas->total()); ?> beasiswa
        <?php endif; ?>
    </div>

    <!-- Pusat Bantuan / FAQ (PBI-32) -->
    <?php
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
                'question' => 'Apa perbedaan status Menunggu Verifikasi, Perlu Revisi, dan Terverifikasi?',
                'answer'   => 'Menunggu Verifikasi berarti berkasmu sedang dalam antrean pemeriksaan penyelenggara. Perlu Revisi menandakan ada dokumen yang tidak valid dan perlu diperbaiki. Terverifikasi berarti seluruh dokumen persyaratanmu telah dinyatakan valid.',
            ],
            [
                'question' => 'Apakah saya bisa memantau batas waktu pendaftaran setiap beasiswa?',
                'answer'   => 'Ya, sisa hari pendaftaran ditampilkan pada setiap kartu beasiswa di Beranda serta pada halaman Detail Beasiswa. Kamu juga dapat memakai filter Batas Waktu untuk mencari beasiswa yang akan segera ditutup.',
            ],
        ];
    ?>

    <section class="faq-section" aria-labelledby="faq-heading">
        <div class="faq-intro">
            <span class="faq-badge">Pusat Bantuan</span>
            <h2 id="faq-heading">Pertanyaan yang sering ditanyakan</h2>
            <p>Temukan jawaban cepat seputar alur pendaftaran beasiswa, kelengkapan berkas, dan status verifikasi dokumen di ScholarGO.</p>
        </div>

        <div class="faq-list" id="faq-accordion">
            <?php $__empty_1 = true; $__currentLoopData = $faqItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="faq-item">
                    <button type="button"
                            class="faq-trigger"
                            aria-expanded="false"
                            aria-controls="faq-panel-<?php echo e($index); ?>">
                        <span><?php echo e($faq['question']); ?></span>
                        <span class="faq-icon" aria-hidden="true">+</span>
                    </button>
                    <div id="faq-panel-<?php echo e($index); ?>" class="faq-panel">
                        <?php echo e($faq['answer']); ?>

                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="faq-empty" style="background:#fff;border:1px dashed #cbd5e1;border-radius:16px;padding:28px 24px;text-align:center;color:#64748b;font-size:14px;">
                    <strong style="display:block;color:#0f172a;font-size:15px;margin-bottom:4px;">Belum ada pertanyaan FAQ yang tersedia</strong>
                    <span>Informasi pertanyaan yang sering ditanyakan akan segera ditampilkan di sini.</span>
                </div>
            <?php endif; ?>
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
</html><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views/beasiswa/index.blade.php ENDPATH**/ ?>