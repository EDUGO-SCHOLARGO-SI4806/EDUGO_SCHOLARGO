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
        .hold-delete .remove { position:relative; overflow:hidden; touch-action:none; user-select:none; }
        .hold-delete .remove::before { content:''; position:absolute; inset:0 auto 0 0; width:0; background:#fecaca; transition:width .15s ease; }
        .hold-delete .remove.holding::before { width:100%; transition:width .6s linear; }
        .hold-delete .remove span { position:relative; }
        @media(prefers-reduced-motion:reduce) { .hold-delete .remove::before { transition:none; } }
        .empty { background:#fff; border:1px dashed #cbd5e1; border-radius:12px; padding:48px; text-align:center; color:var(--muted); grid-column:1/-1; }
        .empty a { display:inline-block; margin-top:12px; background:var(--green-btn); color:#fff; border-radius:8px; padding:11px 16px; }
        .pages { margin-top:24px; }
        @media(max-width:800px) { .grid{grid-template-columns:repeat(2,1fr)} }
        @media(max-width:560px) { .grid{grid-template-columns:1fr} main{padding:24px 16px} .nav{padding:16px} }
    </style>
</head>
<body>
<?php echo $__env->make('partials.student-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main>
    <h1>Beasiswa Tersimpan</h1>
    <p class="sub">Kumpulan beasiswa yang kamu bookmark untuk dilihat kembali.</p>
    <?php if(session('status')): ?> <div class="notice" role="status"><?php echo e(session('status')); ?></div> <?php endif; ?>
    <div class="grid">
        <?php $__empty_1 = true; $__currentLoopData = $beasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beasiswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="card" data-favorite-card>
                <div class="org"><?php echo e($beasiswa->penyelenggara); ?></div>
                <h2><?php echo e($beasiswa->nama); ?></h2>
                <div class="meta"><?php echo e($beasiswa->jenjang); ?> · <?php echo e($beasiswa->lokasi ?: 'Lokasi fleksibel'); ?></div>
                <div class="actions">
                    <a class="detail" href="<?php echo e(route('student.scholarships.show', $beasiswa->id)); ?>">Lihat Detail</a>
                    <form method="POST" class="hold-delete" action="<?php echo e(route('student.bookmarks.destroy', $beasiswa)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="remove" type="submit"><span>Tahan untuk hapus</span></button>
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
<script>
    document.querySelectorAll('.hold-delete').forEach(form => {
        const button = form.querySelector('button');
        let timer = null;
        let completed = false;
        function cancel() {
            clearTimeout(timer);
            timer = null;
            button.classList.remove('holding');
        }
        function start() {
            if (timer || completed) return;
            button.classList.add('holding');
            timer = setTimeout(() => {
                completed = true;
                form.requestSubmit();
            }, 600);
        }
        button.addEventListener('pointerdown', event => {
            if (event.button !== 0) return;
            button.setPointerCapture(event.pointerId);
            start();
        });
        button.addEventListener('pointermove', event => {
            const rect = button.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) cancel();
        });
        ['pointerup', 'pointercancel', 'lostpointercapture', 'blur'].forEach(type => button.addEventListener(type, cancel));
        button.addEventListener('keydown', event => {
            if (![' ', 'Enter'].includes(event.key)) return;
            event.preventDefault();
            if (!event.repeat) start();
        });
        button.addEventListener('keyup', event => {
            if ([' ', 'Enter'].includes(event.key)) { event.preventDefault(); cancel(); }
        });
        form.addEventListener('submit', event => {
            if (!completed) event.preventDefault();
        });
    });
</script>
</body>
</html>
<?php /**PATH C:\laragon\www\EDUGO_SCHOLARGO\resources\views/beasiswa/favorites.blade.php ENDPATH**/ ?>