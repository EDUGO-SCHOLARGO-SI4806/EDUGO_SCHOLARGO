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

        @media (min-width: 1600px) { body { zoom: 1.2; } }
        @media (max-width: 900px) { .grid { grid-template-columns:repeat(2,1fr); } .search { display:none; } }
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
        <a href="<?php echo e(route('beasiswa.index')); ?>" class="on">Beranda</a>
        <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->user()->role === \App\Models\User::ROLE_STUDENT): ?>
                <a href="<?php echo e(route('student.bookmarks.index')); ?>">🔖 Tersimpan</a>
                <a href="<?php echo e(route('student.applications.drafts.index')); ?>">Draf Saya</a>
            <?php endif; ?>
            <a href="<?php echo e(route('profile.show')); ?>">Profil</a>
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
    <?php if(session('status')): ?>
        <div role="status" style="margin-bottom:16px;padding:12px 16px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;color:#047857;font-size:13px;font-weight:600;">
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>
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

                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->role === \App\Models\User::ROLE_STUDENT): ?>
                            <?php if(in_array($b->id, $bookmarkedIds, true)): ?>
                                <form method="POST" action="<?php echo e(route('student.bookmarks.destroy', $b)); ?>" style="margin-left:auto">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn-bookmark" type="submit" aria-label="Hapus <?php echo e($b->nama); ?> dari bookmark">🔖 Tersimpan</button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="<?php echo e(route('student.bookmarks.store', $b)); ?>" style="margin-left:auto">
                                    <?php echo csrf_field(); ?>
                                    <button class="btn-bookmark" type="submit" aria-label="Simpan <?php echo e($b->nama); ?> ke bookmark">♧ Simpan</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endif; ?>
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
</main>
</body>
</html>
<?php /**PATH C:\laragon\www\EDUGO_SCHOLARGO\resources\views/beasiswa/index.blade.php ENDPATH**/ ?>