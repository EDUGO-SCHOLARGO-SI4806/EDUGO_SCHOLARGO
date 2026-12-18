<?php $__env->startSection('title', 'Manajemen Akun'); ?>
<?php $__env->startSection('breadcrumb', 'Manajemen Akun'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Akun</h1>
            <p class="mt-1 text-sm text-gray-500">Daftar seluruh akun di ScholarGO.</p>
        </div>

        <?php if($pendingCount > 0): ?>
            <a href="<?php echo e(route('admin.accounts.index', ['role' => 'penyelenggara', 'status' => 'pending'])); ?>"
               class="rounded-xl bg-yellow-50 px-4 py-2 text-sm font-medium text-yellow-800 ring-1 ring-yellow-200 hover:bg-yellow-100">
                <?php echo e($pendingCount); ?> penyelenggara menunggu verifikasi
            </a>
        <?php endif; ?>
    </div>

    
    <form method="GET" action="<?php echo e(route('admin.accounts.index')); ?>"
          class="mb-6 grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 md:grid-cols-[1fr_180px_200px_auto]">
        <input type="text" name="q" value="<?php echo e($filters['q'] ?? ''); ?>" placeholder="Cari nama atau email..."
               class="rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">

        <select name="role" class="rounded-xl border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua peran</option>
            <?php $__currentLoopData = \App\Models\User::ROLE_LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(($filters['role'] ?? null) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select name="status" class="rounded-xl border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua status verifikasi</option>
            <?php $__currentLoopData = \App\Models\User::STATUS_LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(($filters['status'] ?? null) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Terapkan</button>
            <?php if($hasFilter): ?>
                <a href="<?php echo e(route('admin.accounts.index')); ?>" class="rounded-xl border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">Status Verifikasi</th>
                    <th class="px-4 py-3">Terdaftar</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500"><?php echo e($accounts->firstItem() + $loop->index); ?></td>
                        <td class="px-4 py-3 font-medium"><?php echo e($account->name); ?></td>
                        <td class="px-4 py-3 text-gray-600"><?php echo e($account->email); ?></td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium <?php echo e($account->roleBadgeClass()); ?>"><?php echo e($account->roleLabel()); ?></span>
                        </td>
                        <td class="px-4 py-3">
                            <?php if($account->statusBadgeClass()): ?>
                                <span class="whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium <?php echo e($account->statusBadgeClass()); ?>"><?php echo e($account->verificationLabel()); ?></span>
                            <?php else: ?>
                                <span class="text-gray-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-gray-600"><?php echo e($account->created_at?->format('d M Y')); ?></td>
                        <td class="px-4 py-3 text-right">
                            <a href="<?php echo e(route('admin.accounts.show', $account)); ?>"
                               class="rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700">
                                <?php echo e($account->organizerProfile?->isPending() ? 'Tinjau' : 'Detail'); ?>

                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                            <?php echo e($hasFilter ? 'Tidak ada akun yang cocok dengan pencarian atau filter.' : 'Belum ada akun.'); ?>

                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4"><?php echo e($accounts->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views\admin\accounts\index.blade.php ENDPATH**/ ?>