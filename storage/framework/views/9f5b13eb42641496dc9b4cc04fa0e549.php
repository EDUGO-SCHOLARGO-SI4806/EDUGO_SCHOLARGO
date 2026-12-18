<?php $__env->startSection('title', $account->name); ?>
<?php $__env->startSection('breadcrumb', $account->name); ?>

<?php $__env->startSection('content'); ?>
    <a href="<?php echo e(route('admin.accounts.index')); ?>" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke daftar akun</a>

    <?php if(session('status')): ?>
        <div class="mt-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-800 ring-1 ring-green-200"><?php echo e(session('status')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        
        <section class="rounded-2xl border border-gray-200 bg-white p-6 lg:col-span-1">
            <h1 class="text-xl font-bold text-gray-900"><?php echo e($account->name); ?></h1>
            <dl class="mt-4 space-y-4 text-sm">
                <div>
                    <dt class="text-gray-500">Email</dt>
                    <dd class="font-medium"><?php echo e($account->email); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Peran</dt>
                    <dd class="mt-1"><span class="rounded-full px-2.5 py-0.5 text-xs font-medium <?php echo e($account->roleBadgeClass()); ?>"><?php echo e($account->roleLabel()); ?></span></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Status Verifikasi</dt>
                    <dd class="mt-1">
                        <?php if($account->statusBadgeClass()): ?>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium <?php echo e($account->statusBadgeClass()); ?>"><?php echo e($account->verificationLabel()); ?></span>
                        <?php else: ?>
                            <span class="text-gray-400">-</span>
                        <?php endif; ?>
                    </dd>
                </div>
                <?php if($profile): ?>
                    <div>
                        <dt class="text-gray-500">Lembaga</dt>
                        <dd class="font-medium"><?php echo e($profile->institution_name); ?></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Perwakilan</dt>
                        <dd class="font-medium"><?php echo e($profile->representative_name); ?></dd>
                    </div>
                    <?php if($profile->submitted_at): ?>
                        <div>
                            <dt class="text-gray-500">Diajukan</dt>
                            <dd class="font-medium"><?php echo e($profile->submitted_at->format('d M Y, H:i')); ?></dd>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <div>
                    <dt class="text-gray-500">Terdaftar</dt>
                    <dd class="font-medium"><?php echo e($account->created_at?->format('d M Y, H:i')); ?></dd>
                </div>
            </dl>
        </section>

        
        <?php if($account->isOrganizer()): ?>
            <section class="space-y-6 lg:col-span-2">
                <?php if(! $profile): ?>
                    <div class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="text-lg font-bold text-gray-900">Dokumen Legalitas</h2>
                        <p class="mt-3 rounded-xl bg-gray-50 px-4 py-6 text-center text-sm text-gray-500">Penyelenggara ini belum mengirim dokumen legalitas.</p>
                    </div>
                <?php else: ?>
                    <?php ($complete = $profile->documents->count() >= count($types)); ?>

                    <div class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="text-lg font-bold text-gray-900">Dokumen Legalitas</h2>

                        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php ($document = $profile->documentOfType($type)); ?>
                            <div class="mt-3 flex items-center justify-between gap-4 rounded-xl border border-gray-200 px-4 py-3 text-sm">
                                <div class="min-w-0">
                                    <p class="font-medium"><?php echo e($type->label()); ?></p>
                                    <?php if($document): ?>
                                        <p class="truncate text-gray-500"><?php echo e($document->original_name); ?> &middot; <?php echo e($document->sizeForHumans()); ?></p>
                                    <?php else: ?>
                                        <p class="text-red-600">Belum diunggah</p>
                                    <?php endif; ?>
                                </div>
                                <?php if($document): ?>
                                    <a href="<?php echo e(route('admin.documents.show', $document)); ?>" target="_blank" rel="noopener"
                                       class="shrink-0 rounded-xl border border-gray-300 px-3 py-1.5 text-xs font-medium hover:bg-gray-100">Lihat</a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php if($profile->isRejected()): ?>
                        <div class="rounded-2xl border border-red-200 bg-red-50 p-6 text-sm">
                            <h3 class="font-semibold text-red-800">Catatan penolakan</h3>
                            <p class="mt-1 text-red-700"><?php echo e($profile->verification_note ?: 'Tidak ada catatan.'); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if($profile->reviewed_at): ?>
                        <p class="text-xs text-gray-500">
                            Ditinjau oleh <?php echo e($profile->reviewer?->name ?? 'Admin'); ?> pada <?php echo e($profile->reviewed_at->format('d M Y, H:i')); ?>.
                        </p>
                    <?php endif; ?>

                    <?php if($profile->isPending()): ?>
                        <div class="rounded-2xl border border-gray-200 bg-white p-6">
                            <h2 class="text-lg font-bold text-gray-900">Keputusan Verifikasi</h2>

                            <?php if (! ($complete)): ?>
                                <p class="mt-3 rounded-xl bg-yellow-50 px-4 py-3 text-sm text-yellow-800 ring-1 ring-yellow-200">Dokumen belum lengkap, akun belum bisa disetujui. Kamu bisa menolak dengan catatan.</p>
                            <?php endif; ?>

                            <div class="mt-4 grid gap-6 md:grid-cols-2">
                                <form method="POST" action="<?php echo e(route('admin.accounts.approve', $account)); ?>" class="flex flex-col justify-between rounded-xl border border-green-200 bg-green-50 p-4">
                                    <?php echo csrf_field(); ?>
                                    <p class="text-sm text-green-800">Dokumen sudah sesuai? Setujui akun agar penyelenggara dapat mempublikasikan beasiswa.</p>
                                    <button type="submit" <?php if(! $complete): echo 'disabled'; endif; ?>
                                            class="mt-4 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">Setujui</button>
                                </form>

                                <form method="POST" action="<?php echo e(route('admin.accounts.reject', $account)); ?>" class="rounded-xl border border-red-200 bg-red-50 p-4">
                                    <?php echo csrf_field(); ?>
                                    <label for="note" class="text-sm font-medium text-red-800">Catatan penolakan (wajib)</label>
                                    <textarea id="note" name="note" rows="3" placeholder="Jelaskan alasan penolakan..."
                                              class="mt-2 w-full rounded-xl border border-red-300 bg-white px-3 py-2 text-sm focus:outline-none"><?php echo e(old('note')); ?></textarea>
                                    <?php $__errorArgs = ['note'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-xs text-red-700"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    <button type="submit" class="mt-3 rounded-xl bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Tolak</button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views\admin\accounts\show.blade.php ENDPATH**/ ?>