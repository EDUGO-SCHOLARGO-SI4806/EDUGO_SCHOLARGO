<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaranku - ScholarGO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                        },
                        navy: {
                            900: '#0f2744',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#f7f9fc] text-navy-900 min-h-screen font-sans antialiased">
<?php
    $authUser = auth()->user();
    $userName = $authUser?->name ?? 'Mahasiswa';
    $initials = collect(preg_split('/\s+/', trim($userName)) ?: ['M'])
        ->filter()
        ->take(2)
        ->map(fn (string $w): string => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('') ?: 'M';
?>

<!-- Navbar Mahasiswa -->
<header class="bg-white border-b border-gray-200 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-6 py-3.5 flex items-center justify-between gap-6">
        <!-- Brand -->
        <a href="<?php echo e(route('beasiswa.index')); ?>" class="flex items-center gap-2.5 shrink-0">
            <span class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            </span>
            <span class="text-xl font-bold tracking-tight text-navy-900">Scholar<span class="text-brand-600 font-semibold">GO</span></span>
        </a>

        <!-- Search -->
        <form method="GET" action="<?php echo e(route('student.applications.index')); ?>" class="hidden md:block flex-1 max-w-xs">
            <div class="relative">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="search"
                       name="q"
                       value="<?php echo e($keyword ?? ''); ?>"
                       placeholder="Search"
                       class="w-full bg-gray-100/90 border border-transparent focus:border-brand-500 focus:bg-white rounded-xl pl-10 pr-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none transition">
            </div>
        </form>

        <!-- Menu & Avatar -->
        <nav class="flex items-center gap-6 sm:gap-8 text-sm font-medium">
            <a href="<?php echo e(route('beasiswa.index')); ?>"
               class="<?php echo e(request()->routeIs('beasiswa.*') ? 'text-brand-600 font-semibold' : 'text-navy-900 hover:text-brand-600'); ?> transition">
                Beranda
            </a>
            <a href="<?php echo e(route('student.applications.index')); ?>"
               class="<?php echo e(request()->routeIs('student.applications.*') ? 'text-brand-600 font-semibold' : 'text-navy-900 hover:text-brand-600'); ?> transition">
                Pendaftaranku
            </a>
            <a href="#notifikasi"
               class="text-navy-900 hover:text-brand-600 transition">
                Notifikasi
            </a>
            <?php if(auth()->guard()->check()): ?>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-rose-500 hover:text-rose-600 font-medium cursor-pointer bg-transparent border-0 p-0 transition">
                        Keluar
                    </button>
                </form>
            <?php endif; ?>
            <a href="<?php echo e(route('profile.show')); ?>"
               title="<?php echo e($userName); ?>"
               class="w-9 h-9 rounded-full bg-brand-600 text-white flex items-center justify-center font-bold text-xs shadow-sm hover:bg-brand-700 transition shrink-0">
                <?php echo e($initials); ?>

            </a>
        </nav>
    </div>
</header>

<!-- Main Content -->
<main class="max-w-6xl mx-auto px-6 py-8 space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-navy-900 tracking-tight">Daftar Pendaftaran Saya</h1>
        <p class="text-sm text-gray-500 mt-1">Pantau perkembangan dan status pendaftaran beasiswamu di sini.</p>
    </div>

    <?php if($applications->isEmpty()): ?>
        <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-12 text-center space-y-3">
            <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h2 class="text-base font-bold text-navy-900">
                <?php echo e(($keyword ?? '') !== '' ? 'Pendaftaran tidak ditemukan' : 'Belum ada pendaftaran beasiswa'); ?>

            </h2>
            <p class="text-sm text-gray-500 max-w-md mx-auto">
                <?php echo e(($keyword ?? '') !== '' ? 'Tidak ada pendaftaran yang cocok dengan pencarian "' . $keyword . '".' : 'Kamu belum mengajukan pendaftaran beasiswa apa pun. Jelajahi katalog beasiswa untuk mulai mendaftar.'); ?>

            </p>
            <div class="pt-2">
                <a href="<?php echo e(route('beasiswa.index')); ?>"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700 transition">
                    Jelajahi Beasiswa
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Grid Kartu 2 Kolom -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $submittedDate = $application->submitted_at ?? $application->created_at;
                    $formattedDate = $submittedDate
                        ? $submittedDate->copy()->locale('id')->translatedFormat('d F Y')
                        : '-';
                ?>
                <div class="bg-white rounded-2xl border border-gray-200/90 shadow-xs p-5 flex flex-col justify-between gap-4 hover:border-brand-300 transition">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-base font-bold text-navy-900 leading-snug truncate">
                                <?php echo e($application->scholarship?->name ?? 'Program Beasiswa'); ?>

                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5 truncate">
                                <?php echo e($application->scholarship?->organizer ?? '-'); ?>

                            </p>
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] text-gray-400">Tanggal pengajuan</p>
                            <p class="text-xs sm:text-sm font-bold text-navy-900 mt-0.5"><?php echo e($formattedDate); ?></p>
                        </div>

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($application->studentStatusBadgeStyle()); ?>">
                            <?php echo e($application->studentStatusLabel()); ?>

                        </span>

                        <a href="<?php echo e(route('student.applications.show', $application)); ?>"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-brand-600 text-white text-xs sm:text-sm font-semibold hover:bg-brand-700 transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <p class="text-xs text-gray-500 pt-1">
            Menampilkan <?php echo e($applications->count()); ?> pendaftaran
        </p>
    <?php endif; ?>
</main>
</body>
</html>
<?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views\student\applications\index.blade.php ENDPATH**/ ?>