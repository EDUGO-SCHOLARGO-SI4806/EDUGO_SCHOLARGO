<?php $__env->startSection('title', 'Data Pendaftar Beasiswa'); ?>
<?php $__env->startSection('breadcrumb', 'Data Pendaftar'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 bg-brand-50 text-brand-700 text-xs font-semibold rounded-full mb-2 border border-brand-200">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-600"></span>
                PBI-28 • Kelola Data Pendaftar & Dokumen
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Daftar Pendaftar per Beasiswa</h2>
            <p class="text-sm text-gray-500 mt-1">
                Pantau mahasiswa yang sudah mengirim pendaftaran beserta status pendaftarannya.
            </p>
        </div>

        <form method="GET" action="<?php echo e(route('applicants.index')); ?>" class="flex items-center gap-2">
            <label for="scholarship_id" class="sr-only">Program Beasiswa</label>
            <select id="scholarship_id" name="scholarship_id" onchange="this.form.submit()"
                    class="px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm font-medium text-gray-700 bg-white focus:border-brand-500 focus:outline-none">
                <option value="">Semua Program Beasiswa</option>
                <?php $__currentLoopData = $scholarships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scholarship): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($scholarship->id); ?>" <?php if($selectedScholarship && $selectedScholarship->id === $scholarship->id): echo 'selected'; endif; ?>>
                        <?php echo e($scholarship->name); ?> (<?php echo e($scholarship->submitted_applications_count); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php if($selectedScholarship): ?>
                <a href="<?php echo e(route('applicants.index')); ?>" class="px-3 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Ringkasan Status Pendaftar -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Total Pendaftar</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-1"><?php echo e($statusCounts['total']); ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-blue-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-500">Menunggu</p>
            <p class="text-2xl font-extrabold text-blue-700 mt-1"><?php echo e($statusCounts['submitted']); ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-indigo-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-indigo-500">Diverifikasi</p>
            <p class="text-2xl font-extrabold text-indigo-700 mt-1"><?php echo e($statusCounts['verified']); ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-500">Perlu Revisi</p>
            <p class="text-2xl font-extrabold text-amber-700 mt-1"><?php echo e($statusCounts['revision']); ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-500">Lolos</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1"><?php echo e($statusCounts['passed']); ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200 shadow-sm p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-rose-500">Tidak Lolos</p>
            <p class="text-2xl font-extrabold text-rose-700 mt-1"><?php echo e($statusCounts['failed']); ?></p>
        </div>
    </div>

    <!-- Tabel Pendaftar -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800 text-sm">
                <?php echo e($selectedScholarship ? 'Pendaftar ' . $selectedScholarship->name : 'Seluruh Pendaftar Beasiswa'); ?>

            </h3>
            <span class="text-xs text-gray-400"><?php echo e($applications->total()); ?> pendaftar</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold tracking-wider">
                        <th class="py-3.5 px-6">Mahasiswa</th>
                        <th class="py-3.5 px-6">Program Beasiswa</th>
                        <th class="py-3.5 px-6">IPK / Semester</th>
                        <th class="py-3.5 px-6">Dokumen</th>
                        <th class="py-3.5 px-6">Tanggal Daftar</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $profile = $application->user?->studentProfile;
                            $docTotal = $application->documents->count();
                            $docValid = $application->documents->filter(function ($doc) {
                                return $doc->is_valid === true || $doc->verification_status === 'valid';
                            })->count();
                        ?>
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-4 px-6">
                                <a href="<?php echo e(route('applicants.show', $application)); ?>" class="font-semibold text-gray-900 hover:text-brand-700 transition">
                                    <?php echo e($application->user?->name ?? '-'); ?>

                                </a>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    <?php echo e($profile?->nim ?? 'NIM belum diisi'); ?> • <?php echo e($profile?->program_studi ?? '-'); ?>

                                </p>
                            </td>
                            <td class="py-4 px-6 text-gray-700">
                                <?php echo e($application->scholarship?->name ?? '-'); ?>

                            </td>
                            <td class="py-4 px-6 text-gray-700">
                                <span class="font-semibold"><?php echo e($profile?->ipk ?? '-'); ?></span>
                                <span class="text-xs text-gray-400">/ Smt <?php echo e($profile?->semester ?? '-'); ?></span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                    <?php echo e($docTotal); ?> Berkas
                                    <?php if($docTotal > 0): ?>
                                        <span class="text-purple-400">• <?php echo e($docValid); ?> valid</span>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-600">
                                <?php echo e($application->submitted_at?->translatedFormat('d M Y') ?? '-'); ?>

                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border <?php echo e($application->statusBadgeClass()); ?>">
                                    <?php echo e($application->statusLabel()); ?>

                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="<?php echo e(route('applicants.show', $application)); ?>"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-50 text-brand-700 border border-brand-200 text-xs font-semibold hover:bg-brand-600 hover:text-white transition">
                                    <span>Periksa Berkas</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="py-10 text-center text-gray-400 text-sm">
                                Belum ada mahasiswa yang mengirim pendaftaran<?php echo e($selectedScholarship ? ' untuk beasiswa ini' : ''); ?>.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($applications->hasPages()): ?>
            <div class="px-6 py-4 border-t border-gray-100">
                <?php echo e($applications->links()); ?>

            </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views/applicants/index.blade.php ENDPATH**/ ?>