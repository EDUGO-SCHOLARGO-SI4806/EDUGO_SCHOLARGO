<?php $__env->startSection('title', 'Profil Saya - ScholarGo'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-in">
    
    <div class="profile-header">
        <div class="d-flex align-items-center gap-4">
            <div class="profile-avatar">
                <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

            </div>
            <div>
                <h3 class="mb-1" style="font-weight: 700;"><?php echo e($user->name); ?></h3>
                <p class="mb-0 opacity-75"><i class="bi bi-envelope me-1"></i> <?php echo e($user->email); ?></p>
                <?php if($profile->kampus): ?>
                    <p class="mb-0 opacity-75"><i class="bi bi-building me-1"></i> <?php echo e($profile->kampus); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="mt-3">
            <div class="d-flex align-items-center gap-2">
                <span style="font-size: 0.85rem; opacity: 0.8;">Kelengkapan Profil</span>
                <span class="fw-bold"><?php echo e($completionPercentage); ?>%</span>
            </div>
            <div class="progress mt-1" style="height: 6px; background: rgba(255,255,255,0.2); border-radius: 10px;">
                <div class="progress-bar" role="progressbar" style="width: <?php echo e($completionPercentage); ?>%; background: #48bb78; border-radius: 10px;" aria-valuenow="<?php echo e($completionPercentage); ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-md-6">
            <div class="sg-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-vcard me-2" style="color: var(--sg-primary);"></i>Data Pribadi</span>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-sg-outline btn-sm">
                        <i class="bi bi-pencil me-1"></i> Ubah
                    </a>
                </div>
                <div class="card-body">
                    <div class="profile-info-item">
                        <span class="profile-info-label">Nama Lengkap</span>
                        <span class="profile-info-value"><?php echo e($user->name); ?></span>
                    </div>
                    <div class="profile-info-item">
                        <span class="profile-info-label">Email</span>
                        <span class="profile-info-value"><?php echo e($user->email); ?></span>
                    </div>
                    <div class="profile-info-item">
                        <span class="profile-info-label">No. HP</span>
                        <span class="profile-info-value <?php echo e($profile->phone ? '' : 'empty'); ?>">
                            <?php echo e($profile->phone ?? 'Belum diisi'); ?>

                        </span>
                    </div>
                    <div class="profile-info-item">
                        <span class="profile-info-label">Tanggal Lahir</span>
                        <span class="profile-info-value <?php echo e($profile->tanggal_lahir ? '' : 'empty'); ?>">
                            <?php echo e($profile->tanggal_lahir ? $profile->tanggal_lahir->format('d F Y') : 'Belum diisi'); ?>

                        </span>
                    </div>
                    <div class="profile-info-item">
                        <span class="profile-info-label">Alamat</span>
                        <span class="profile-info-value <?php echo e($profile->alamat ? '' : 'empty'); ?>">
                            <?php echo e($profile->alamat ?? 'Belum diisi'); ?>

                        </span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-6">
            <div class="sg-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-mortarboard me-2" style="color: var(--sg-primary);"></i>Data Akademik</span>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-sg-outline btn-sm">
                        <i class="bi bi-pencil me-1"></i> Ubah
                    </a>
                </div>
                <div class="card-body">
                    <div class="profile-info-item">
                        <span class="profile-info-label">NIM</span>
                        <span class="profile-info-value <?php echo e($profile->nim ? '' : 'empty'); ?>">
                            <?php echo e($profile->nim ?? 'Belum diisi'); ?>

                        </span>
                    </div>
                    <div class="profile-info-item">
                        <span class="profile-info-label">Kampus</span>
                        <span class="profile-info-value <?php echo e($profile->kampus ? '' : 'empty'); ?>">
                            <?php echo e($profile->kampus ?? 'Belum diisi'); ?>

                        </span>
                    </div>
                    <div class="profile-info-item">
                        <span class="profile-info-label">Program Studi</span>
                        <span class="profile-info-value <?php echo e($profile->program_studi ? '' : 'empty'); ?>">
                            <?php echo e($profile->program_studi ?? 'Belum diisi'); ?>

                        </span>
                    </div>
                    <div class="profile-info-item">
                        <span class="profile-info-label">Jenjang</span>
                        <span class="profile-info-value <?php echo e($profile->jenjang ? '' : 'empty'); ?>">
                            <?php echo e($profile->jenjang ?? 'Belum diisi'); ?>

                        </span>
                    </div>
                    <div class="profile-info-item">
                        <span class="profile-info-label">Semester</span>
                        <span class="profile-info-value <?php echo e($profile->semester ? '' : 'empty'); ?>">
                            <?php echo e($profile->semester ? 'Semester ' . $profile->semester : 'Belum diisi'); ?>

                        </span>
                    </div>
                    <div class="profile-info-item">
                        <span class="profile-info-label">IPK</span>
                        <span class="profile-info-value <?php echo e($profile->ipk ? '' : 'empty'); ?>">
                            <?php if($profile->ipk): ?>
                                <span class="sg-badge <?php echo e($profile->ipk >= 3.5 ? 'sg-badge-success' : ($profile->ipk >= 3.0 ? 'sg-badge-info' : 'sg-badge-warning')); ?>">
                                    <?php echo e(number_format($profile->ipk, 2)); ?>

                                </span>
                            <?php else: ?>
                                Belum diisi
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-12">
            <div class="sg-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-file-earmark-text me-2" style="color: var(--sg-primary);"></i>Dokumen Profil</span>
                    <a href="<?php echo e(route('profile.documents')); ?>" class="btn btn-sg-primary btn-sm">
                        <i class="bi bi-cloud-upload me-1"></i> Upload Dokumen
                    </a>
                </div>
                <div class="card-body">
                    <?php if($user->profileDocuments->count() > 0): ?>
                        <?php $__currentLoopData = $user->profileDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="doc-item">
                                <div class="doc-icon <?php echo e(strtolower($doc->file_extension)); ?>">
                                    <i class="bi bi-file-earmark-<?php echo e(strtolower($doc->file_extension) === 'pdf' ? 'pdf' : 'image'); ?>"></i>
                                </div>
                                <div class="doc-info">
                                    <div class="doc-name"><?php echo e($doc->document_type_label); ?></div>
                                    <div class="doc-meta"><?php echo e($doc->original_name); ?> • <?php echo e($doc->file_size_formatted); ?> • <?php echo e($doc->created_at->format('d M Y')); ?></div>
                                </div>
                                <div>
                                    <a href="<?php echo e(route('profile.documents.download', $doc->id)); ?>" class="btn btn-sm btn-sg-outline">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-folder2-open" style="font-size: 3rem; color: var(--sg-border);"></i>
                            <p class="mt-2 text-muted">Belum ada dokumen yang diunggah</p>
                            <a href="<?php echo e(route('profile.documents')); ?>" class="btn btn-sg-primary btn-sm">
                                <i class="bi bi-cloud-upload me-1"></i> Upload Dokumen Pertama
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views/profile/show.blade.php ENDPATH**/ ?>