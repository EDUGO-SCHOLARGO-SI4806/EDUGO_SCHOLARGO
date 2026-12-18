<?php $__env->startSection('title', 'Legalitas Lembaga'); ?>
<?php $__env->startSection('breadcrumb', 'Legalitas Lembaga'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $badgeClass = match ($profile->verification_status) {
        \App\Models\OrganizerProfile::STATUS_APPROVED => 'bg-green-100 text-green-700 ring-green-200',
        \App\Models\OrganizerProfile::STATUS_REJECTED => 'bg-red-100 text-red-700 ring-red-200',
        default => 'bg-amber-100 text-amber-700 ring-amber-200',
    };
?>

<div class="max-w-4xl mx-auto space-y-6">

    <?php if(session('success')): ?>
        <div dusk="flash-success" class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div dusk="flash-error" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    
    <div class="rounded-2xl border border-gray-200 bg-white p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Status Verifikasi Akun</p>
                <h2 class="mt-1 text-xl font-bold text-gray-900"><?php echo e($profile->institution_name); ?></h2>
                <p class="text-sm text-gray-500">Perwakilan: <?php echo e($profile->representative_name); ?></p>
                <?php if($profile->submitted_at): ?>
                    <p class="text-xs text-gray-400 mt-1">Diajukan pada <?php echo e($profile->submitted_at->format('d/m/Y H:i')); ?></p>
                <?php endif; ?>
            </div>
            <span dusk="status-badge" class="inline-flex items-center rounded-full px-4 py-1.5 text-sm font-semibold ring-1 <?php echo e($badgeClass); ?>">
                <?php echo e($profile->statusLabel()); ?>

            </span>
        </div>

        <?php if($profile->isPending()): ?>
            <p class="mt-4 text-sm text-gray-600">Dokumen Anda sedang ditinjau oleh Admin. Mohon tunggu hingga proses verifikasi selesai.</p>
        <?php elseif($profile->isApproved()): ?>
            <p class="mt-4 text-sm text-gray-600">Akun Anda sudah terverifikasi sebagai penyelenggara beasiswa.</p>
        <?php elseif($profile->isRejected()): ?>
            <div dusk="rejection-note" class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Catatan penolakan dari Admin</p>
            <p class="mt-1"><?php echo e($profile->verification_note ?: 'Tidak ada catatan dari Admin.'); ?></p>
            </div>
        <?php endif; ?>
        
    </div>

    
    <div class="rounded-2xl border border-gray-200 bg-white overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">Dokumen Legalitas</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Jenis Dokumen</th>
                        <th class="px-6 py-3">File</th>
                        <th class="px-6 py-3">Ukuran</th>
                        <th class="px-6 py-3">Diunggah</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($document = $documents->get($type->value)); ?>
                        <tr dusk="doc-row-<?php echo e($type->value); ?>">
                            <td class="px-6 py-4 font-medium text-gray-800"><?php echo e($type->label()); ?></td>
                            <?php if($document): ?>
                                <td class="px-6 py-4 text-gray-600"><?php echo e($document->original_name); ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo e($document->sizeForHumans()); ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo e($document->updated_at->format('d/m/Y H:i')); ?></td>
                                <td class="px-6 py-4">
                                    <a dusk="download-<?php echo e($type->value); ?>" href="<?php echo e(route('organizer.documents.download', $document)); ?>"
                                       class="font-semibold text-brand-600 hover:text-brand-700">Unduh</a>
                                </td>
                            <?php else: ?>
                                <td class="px-6 py-4 text-gray-400" colspan="4">Belum diunggah</td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php if($profile->isRejected()): ?>
    <form dusk="resubmit-form" method="POST" action="<?php echo e(route('organizer.documents.resubmit')); ?>" enctype="multipart/form-data"
            class="rounded-2xl border border-gray-200 bg-white p-6 space-y-5" novalidate>
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

            <div>
                <h3 class="font-semibold text-gray-900">Unggah Ulang Dokumen</h3>
                <p class="text-sm text-gray-500">
                    Pilih hanya dokumen yang kurang atau tidak sesuai. Format PDF atau JPG, maksimal <?php echo e(\App\Models\OrganizerDocument::MAX_SIZE_KB / 1024); ?> MB per file.
                </p>
                <?php $__errorArgs = ['documents'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p dusk="error-documents" class="mt-2 text-sm font-medium text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <label for="resubmit-<?php echo e($type->value); ?>" class="block text-sm font-medium text-gray-700"><?php echo e($type->label()); ?></label>
                    <input id="resubmit-<?php echo e($type->value); ?>" type="file" name="documents[<?php echo e($type->value); ?>]" accept=".pdf,.jpg,.jpeg"
                           class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                    <?php $__errorArgs = ['documents.'.$type->value];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p dusk="error-resubmit-<?php echo e($type->value); ?>" class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="flex justify-end">
                <button dusk="submit-resubmit" type="submit"
                        class="rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-brand-600/30 hover:bg-brand-700 transition">
                    Kirim Ulang Dokumen
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views\organizer\documents\index.blade.php ENDPATH**/ ?>