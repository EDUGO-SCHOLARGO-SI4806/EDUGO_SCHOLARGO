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
        <?php echo $__env->make('partials.brand', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <form class="student-header-search" method="GET" action="<?php echo e(route('beasiswa.index')); ?>">
            <input type="search" name="q" placeholder="Cari beasiswa" aria-label="Cari beasiswa">
        </form>
        <nav class="student-header-links" aria-label="Navigasi mahasiswa">
            <div class="pill-nav">
                <a class="pill-link" href="<?php echo e(route('beasiswa.index')); ?>" <?php if(request()->routeIs('beasiswa.*', 'student.scholarships.*', 'student.applications.*') && !request()->routeIs('student.applications.drafts.*')): ?> aria-current="page" <?php endif; ?>>Beranda</a>
                <?php if(auth()->user()?->role === \App\Models\User::ROLE_STUDENT): ?>
                    <a class="pill-link" href="<?php echo e(route('student.bookmarks.index')); ?>" <?php if(request()->routeIs('student.bookmarks.*')): ?> aria-current="page" <?php endif; ?>>Tersimpan</a>
                    <a class="pill-link" href="<?php echo e(route('student.applications.drafts.index')); ?>" <?php if(request()->routeIs('student.applications.drafts.*')): ?> aria-current="page" <?php endif; ?>>Draf Saya</a>
                <?php endif; ?>
                <a class="pill-link" href="<?php echo e(route('profile.show')); ?>" <?php if(request()->routeIs('profile.*')): ?> aria-current="page" <?php endif; ?>>Profil</a>
                <button class="pill-link" type="button" disabled title="Halaman notifikasi belum tersedia" style="border:0;background:transparent;cursor:not-allowed">Notifikasi</button>
            </div>
            <?php if(auth()->guard()->check()): ?>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="student-logout" type="submit">Keluar</button>
            </form>
            <?php else: ?>
                <a class="pill-link" href="<?php echo e(route('login')); ?>">Masuk</a>
                <a class="pill-link" href="<?php echo e(route('register')); ?>">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<?php echo $__env->make('partials.pill-slide', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\laragon\www\EDUGO_SCHOLARGO\resources\views/partials/student-header.blade.php ENDPATH**/ ?>