<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran - <?php echo e($application->scholarship?->name ?? 'ScholarGO'); ?></title>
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

    $syncedStatus = $application->syncedStatus();
    $submittedDate = $application->submitted_at ?? $application->created_at;
    $formattedDate = $submittedDate
        ? $submittedDate->copy()->locale('id')->translatedFormat('d F Y')
        : '-';
?>

<!-- Navbar Mahasiswa -->
<header class="bg-white border-b border-gray-200 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-6 py-3.5 flex items-center justify-between gap-6">
        <a href="<?php echo e(route('beasiswa.index')); ?>" class="flex items-center gap-2.5 shrink-0">
            <span class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            </span>
            <span class="text-xl font-bold tracking-tight text-navy-900">Scholar<span class="text-brand-600 font-semibold">GO</span></span>
        </a>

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

<main class="max-w-5xl mx-auto px-6 py-8 space-y-6">
    <div>
        <a href="<?php echo e(route('student.applications.index')); ?>"
           class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Pendaftaranku</span>
        </a>
    </div>

    <!-- Ringkasan Pendaftaran -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Kode Pendaftaran: <?php echo e($application->registration_code ?? '-'); ?>

                </p>
                <h1 class="text-2xl font-bold text-navy-900 mt-1">
                    <?php echo e($application->scholarship?->name ?? 'Program Beasiswa'); ?>

                </h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    <?php echo e($application->scholarship?->organizer ?? '-'); ?> · Diajukan <?php echo e($formattedDate); ?>

                </p>
            </div>

            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold border shrink-0 <?php echo e($application->studentStatusBadgeStyle()); ?>">
                <?php echo e($application->studentStatusLabel()); ?>

            </span>
        </div>

        <?php if($syncedStatus === \App\Enums\ApplicationStatus::Passed->value): ?>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 space-y-1">
                <p>
                    <strong class="font-semibold">Selamat! Kamu Lolos Seleksi.</strong>
                    Pendaftaranmu telah dinyatakan lolos oleh penyelenggara.
                </p>
                <?php if($application->status_note): ?>
                    <p class="text-xs text-emerald-800">
                        <span class="font-semibold">Catatan penyelenggara:</span> <?php echo e($application->status_note); ?>

                    </p>
                <?php endif; ?>
            </div>
        <?php elseif($syncedStatus === \App\Enums\ApplicationStatus::Failed->value): ?>
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 space-y-1">
                <p>
                    <strong class="font-semibold">Tidak Lolos Seleksi:</strong>
                    Pendaftaranmu belum memenuhi kriteria seleksi pada tahap ini.
                </p>
                <?php if($application->status_note): ?>
                    <p class="text-xs text-rose-800">
                        <span class="font-semibold">Alasan penyelenggara:</span> <?php echo e($application->status_note); ?>

                    </p>
                <?php endif; ?>
            </div>
        <?php elseif($syncedStatus === \App\Models\ScholarshipApplication::STATUS_REVISION): ?>
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <strong class="font-semibold">Perlu Revisi:</strong> Ada dokumen yang ditandai tidak valid oleh penyelenggara. Periksa catatan revisi di bawah ini.
            </div>
        <?php elseif($syncedStatus === \App\Enums\ApplicationStatus::Verified->value): ?>
            <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900 space-y-1">
                <p>
                    <strong class="font-semibold">Diverifikasi:</strong> Seluruh dokumen persyaratanmu telah diperiksa dan dinyatakan valid oleh penyelenggara.
                </p>
                <?php if($application->status_note): ?>
                    <p class="text-xs text-blue-800">
                        <span class="font-semibold">Catatan penyelenggara:</span> <?php echo e($application->status_note); ?>

                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if($application->status_changed_at): ?>
            <p class="text-xs text-gray-400">
                Status seleksi terakhir diperbarui pada <?php echo e($application->status_changed_at->copy()->locale('id')->translatedFormat('d F Y, H:i')); ?>

            </p>
        <?php endif; ?>
    </div>

    <!-- Daftar Dokumen & Hasil Verifikasi PBI-31 -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-navy-900">Dokumen Persyaratan</h2>
                <p class="text-xs text-gray-500 mt-0.5">Status keabsahan setiap berkas berdasarkan pemeriksaan penyelenggara.</p>
            </div>
            <span class="text-xs font-medium text-gray-500"><?php echo e($application->documents->count()); ?> berkas</span>
        </div>

        <?php if($application->documents->isEmpty()): ?>
            <div class="p-8 text-center text-sm text-gray-500">
                Belum ada dokumen yang tercatat untuk pendaftaran ini.
            </div>
        <?php else: ?>
            <div class="divide-y divide-gray-100">
                <?php $__currentLoopData = $application->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isValid = $doc->is_valid;
                        if ($isValid === null && $doc->verification_status === \App\Models\ApplicationDocument::VERIFICATION_VALID) {
                            $isValid = true;
                        } elseif ($isValid === null && $doc->verification_status === \App\Models\ApplicationDocument::VERIFICATION_INVALID) {
                            $isValid = false;
                        }

                        $note = $doc->validation_note ?? $doc->verification_note;
                        $fileName = $doc->original_name ?: basename((string) $doc->file_path);
                    ?>
                    <div class="p-5 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-gray-50 border border-gray-200 text-brand-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-navy-900"><?php echo e($doc->document_name); ?></p>
                                    <p class="text-xs text-gray-400 truncate"><?php echo e($fileName); ?></p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <?php if($doc->verified_at): ?>
                                    <span class="text-[11px] text-gray-400">
                                        Diperiksa <?php echo e($doc->verified_at->copy()->locale('id')->translatedFormat('d M Y, H:i')); ?>

                                    </span>
                                <?php endif; ?>

                                <?php if($isValid === true): ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Valid
                                    </span>
                                <?php elseif($isValid === false): ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Tidak Valid
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Belum diperiksa
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if($isValid === false && $note): ?>
                            <div class="rounded-xl border border-rose-200 bg-rose-50/70 px-4 py-3 text-xs text-rose-800">
                                <span class="font-bold">Catatan revisi penyelenggara:</span> <?php echo e($note); ?>

                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
<?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views/student/applications/show.blade.php ENDPATH**/ ?>