<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beasiswa Tersimpan - ScholarGO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --green:#047857; --green-btn:#059669; --navy:#0f2744; --bg:#f5f7fb; --muted:#6b7280; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Inter,system-ui,sans-serif; background:var(--bg); color:var(--navy); }
        a { color:inherit; text-decoration:none; }
        .nav { background:#fff; border-bottom:1px solid #e5e7eb; padding:16px 32px; display:flex; align-items:center; justify-content:space-between; }
        .logo { font-size:20px; font-weight:700; }.logo b { color:var(--green-btn); font-weight:500; }
        .nav a:last-child { color:var(--green-btn); font-size:14px; font-weight:600; }
        main { max-width:1216px; margin:auto; padding:32px; }
        h1 { margin:0; font-size:26px; } .sub { color:var(--muted); font-size:14px; margin:8px 0 24px; }
        .notice { padding:12px 16px; margin-bottom:18px; background:#ecfdf5; border:1px solid #a7f3d0; border-radius:10px; color:var(--green); font-size:13px; }
        .grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:18px; display:flex; flex-direction:column; gap:14px; }
        .org { color:var(--muted); font-size:13px; } h2 { font-size:18px; margin:0; }
        .meta { color:var(--muted); font-size:12px; }
        .actions { display:flex; gap:10px; margin-top:auto; padding-top:8px; }
        .actions form { flex:1; display:flex; }
        .actions a,.actions button { flex:1; text-align:center; border:0; border-radius:8px; padding:11px 10px; font:inherit; font-size:13px; font-weight:600; cursor:pointer; }
        .actions button { width:100%; }
        .detail { background:var(--green-btn); color:#fff; }.remove { background:#fff; border:1px solid #fecaca !important; color:#b91c1c; }
        .empty { background:#fff; border:1px dashed #cbd5e1; border-radius:12px; padding:48px; text-align:center; color:var(--muted); grid-column:1/-1; }
        .empty a { display:inline-block; margin-top:12px; background:var(--green-btn); color:#fff; border-radius:8px; padding:11px 16px; }
        .pages { margin-top:24px; }
        @media(max-width:800px) { .grid{grid-template-columns:repeat(2,1fr)} }
        @media(max-width:560px) { .grid{grid-template-columns:1fr} main{padding:24px 16px} .nav{padding:16px} }
    </style>
</head>
<body>
<header class="nav">
    <a href="<?php echo e(route('beasiswa.index')); ?>" class="logo">🎓 Scholar<b>GO</b></a>
    <a href="<?php echo e(route('beasiswa.index')); ?>">← Kembali ke katalog</a>
</header>
<main>
    <h1>🔖 Beasiswa Tersimpan</h1>
    <p class="sub">Kumpulan beasiswa yang kamu bookmark untuk dilihat kembali.</p>
    <?php if(session('status')): ?> <div class="notice" role="status"><?php echo e(session('status')); ?></div> <?php endif; ?>
    <div class="grid">
        <?php $__empty_1 = true; $__currentLoopData = $beasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beasiswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="card">
                <div class="org"><?php echo e($beasiswa->penyelenggara); ?></div>
                <h2><?php echo e($beasiswa->nama); ?></h2>
                <div class="meta"><?php echo e($beasiswa->jenjang); ?> · <?php echo e($beasiswa->lokasi ?: 'Lokasi fleksibel'); ?></div>
                <div class="actions">
                    <a class="detail" href="<?php echo e(route('student.scholarships.show', $beasiswa->id)); ?>">Lihat Detail</a>
                    <form method="POST" action="<?php echo e(route('student.bookmarks.destroy', $beasiswa)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="remove" type="submit">Hapus bookmark</button>
                    </form>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty">
                <h2>Belum ada beasiswa tersimpan</h2>
                <p>Tekan tombol Simpan di kartu beasiswa untuk menambahkannya ke sini.</p>
                <a href="<?php echo e(route('beasiswa.index')); ?>">Jelajahi beasiswa</a>
            </div>
        <?php endif; ?>
    </div>
    <div class="pages"><?php echo e($beasiswas->links()); ?></div>
</main>
</body>
</html>
<?php /**PATH C:\laragon\www\EDUGO_SCHOLARGO\resources\views/beasiswa/favorites.blade.php ENDPATH**/ ?>