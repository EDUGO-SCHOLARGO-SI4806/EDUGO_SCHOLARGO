

<?php $__env->startSection('title', 'Katalog Beasiswa'); ?>
<?php $__env->startSection('breadcrumb', 'Admin / Katalog Beasiswa'); ?>

<?php $__env->startPush('styles'); ?>
<style>
        /* ── Reset & Base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brand:          #1a7a4a;
            --brand-dark:     #155f39;
            --brand-light:    #e8f5ee;
            --brand-ring:     rgba(26,122,74,.18);
            --bg-page:        #f0f2f5;
            --bg-card:        #ffffff;
            --border:         #e5e7eb;
            --border-hover:   #d1d5db;
            --text-primary:   #111827;
            --text-secondary: #6b7280;
            --text-muted:     #9ca3af;
            --success-bg:     #f0fdf4;
            --success-border: #22c55e;
            --success-text:   #15803d;
            --radius:         12px;
            --radius-sm:      8px;
            --radius-xs:      6px;
            --shadow-card:    0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.05);
            --shadow-btn:     0 2px 8px rgba(26,122,74,.35);
            --transition:     .18s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-primary);
        }

        .container {
            max-width: 1100px;
        }

        /* ── Breadcrumb ── */
        .breadcrumb {
            margin-bottom: 0.5rem;
            font-size: 0.78rem;
            color: var(--text-secondary);
        }
        .breadcrumb a { color: var(--text-secondary); text-decoration: none; }
        .breadcrumb a:hover { color: var(--brand); }
        .breadcrumb span { margin: 0 0.3rem; }

        /* ── Header ── */
        .header-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .page-title {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        /* ── Button ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 1.25rem;
            border-radius: var(--radius-sm);
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            cursor: pointer;
            border: none;
        }
        .btn-brand {
            background: var(--brand);
            color: #ffffff;
            box-shadow: var(--shadow-btn);
        }
        .btn-brand:hover {
            background: var(--brand-dark);
            transform: translateY(-1px);
        }
        .btn-outline {
            background: #ffffff;
            color: var(--text-primary);
            border: 1px solid var(--border);
        }
        .btn-outline:hover {
            border-color: #9ca3af;
            background: #f9fafb;
        }

        /* ── Alert ── */
        .alert {
            border-radius: var(--radius-sm);
            padding: 0.85rem 1.1rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            border: 1px solid;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: var(--success-bg);
            border-color: var(--success-border);
            color: var(--success-text);
        }
        .alert-icon { font-weight: 700; }

        /* ── Card ── */
        .card {
            background: var(--bg-card);
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        /* ── Table ── */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
            text-align: left;
        }
        thead {
            background: #f9fafb;
            border-bottom: 1px solid var(--border);
        }
        th {
            padding: 0.85rem 1.15rem;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        tbody tr {
            border-bottom: 1px solid #f3f4f6;
            transition: background var(--transition);
        }
        tbody tr:last-child {
            border-bottom: none;
        }
        tbody tr:hover {
            background: #fafbfb;
        }
        td {
            padding: 0.95rem 1.15rem;
            vertical-align: middle;
            color: var(--text-primary);
        }

        /* ── Poster image ── */
        .poster-thumb {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-xs);
            object-fit: cover;
            border: 1px solid var(--border);
            background: #f3f4f6;
        }
        .no-poster {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-xs);
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.68rem;
            color: var(--text-muted);
            text-align: center;
            border: 1px dashed var(--border-hover);
        }

        /* ── Badges ── */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 600;
        }
        .badge-brand {
            background: var(--brand-light);
            color: var(--brand-dark);
        }
        .badge-status-aktif {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .badge-status-tutup {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .badge-status-draft {
            background: #f3f4f6;
            color: #4b5563;
            border: 1px solid #e5e7eb;
        }

        /* ── Detail Button ── */
        .btn-detail {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 0.35rem 0.75rem;
            border-radius: var(--radius-xs);
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--brand);
            background: var(--brand-light);
            text-decoration: none;
            transition: all var(--transition);
        }
        .btn-detail:hover {
            background: var(--brand);
            color: #fff;
        }
        .btn-requirements {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 0.35rem 0.75rem;
            border-radius: var(--radius-xs);
            font-size: 0.8rem;
            font-weight: 600;
            color: #047857;
            background: #d1fae5;
            border: 1px solid #a7f3d0;
            text-decoration: none;
            transition: all var(--transition);
            margin-right: 4px;
        }
        .btn-requirements:hover {
            background: #059669;
            color: #fff;
            border-color: #059669;
        }
        .btn-delete-sm {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 0.35rem 0.65rem;
            border-radius: var(--radius-xs);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            color: #b91c1c;
            background: #fee2e2;
            border: 1px solid #fecaca;
            transition: all var(--transition);
            font-family: inherit;
            margin-left: 4px;
        }
        .btn-delete-sm:hover { background: #ef4444; color: #fff; border-color: #ef4444; }
        .hover-title:hover {
            color: var(--brand);
            text-decoration: underline;
        }

        /* ── Empty State ── */
        .empty-state {
            text-align: center;
            padding: 3.5rem 1.5rem;
            color: var(--text-secondary);
        }
        .empty-state p {
            margin-bottom: 1.25rem;
            font-size: 0.92rem;
        }

        /* ── Pagination ── */
        .pagination-container {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border);
            background: #fafbfb;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <div class="container" style="max-width: 100%;">
        
        <div class="header-section">
            <div>
                <h1 class="page-title">Daftar Beasiswa</h1>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.25rem;">Katalog program beasiswa yang dikelola oleh mitra / admin</p>
            </div>
            <div style="display: flex; gap: 0.65rem; align-items: center; flex-wrap: wrap;">
                <a href="<?php echo e(route('requirements.index')); ?>" class="btn btn-outline" style="border-color: #10b981; color: #047857; background: #ecfdf5; font-weight: 600;" title="Kelola Persyaratan & Kuota Beasiswa">
                    ⚙️ Persyaratan & Kuota
                </a>
                <a href="<?php echo e(route('admin.scholarships.trashed')); ?>" class="btn btn-outline" title="Lihat beasiswa yang diarsipkan">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="21 8 21 21 3 21 3 8"></polyline>
                        <rect x="1" y="3" width="22" height="5"></rect>
                        <line x1="10" y1="12" x2="14" y2="12"></line>
                    </svg>
                    <span>Arsip Beasiswa</span>
                    <?php if(isset($trashedCount) && $trashedCount > 0): ?>
                        <span style="background: #fee2e2; color: #b91c1c; padding: 2px 7px; border-radius: 9999px; font-size: 0.74rem; font-weight: 700; border: 1px solid #fecaca;">
                            <?php echo e($trashedCount); ?>

                        </span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo e(route('admin.scholarships.create')); ?>" class="btn btn-brand">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Beasiswa
                </a>
            </div>
        </div>

        
        <?php if(session('success')): ?>
            <div class="alert alert-success" role="alert">
                <span class="alert-icon">✓</span>
                <span><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>

        
        <form method="GET" action="<?php echo e(route('admin.scholarships.index')); ?>"
              style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap; margin-bottom: 1rem;">
            <label for="filter-kedaluwarsa" style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary);">
                Status Batas Waktu:
            </label>
            <select id="filter-kedaluwarsa" name="kedaluwarsa" onchange="this.form.submit()"
                    style="padding: 0.42rem 0.75rem; border-radius: var(--radius-xs); border: 1px solid var(--border); background: #fff; font-size: 0.85rem; color: var(--text-primary);">
                <option value="" <?php if(($kedaluwarsa ?? '') === ''): echo 'selected'; endif; ?>>Semua Beasiswa</option>
                <option value="sembunyikan" <?php if(($kedaluwarsa ?? '') === 'sembunyikan'): echo 'selected'; endif; ?>>Sembunyikan Kedaluwarsa</option>
                <option value="hanya" <?php if(($kedaluwarsa ?? '') === 'hanya'): echo 'selected'; endif; ?>>Hanya Kedaluwarsa</option>
            </select>
            <?php if(!empty($kedaluwarsa)): ?>
                <a href="<?php echo e(route('admin.scholarships.index')); ?>" class="btn btn-outline" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;">
                    Reset
                </a>
            <?php endif; ?>
        </form>

        
        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 70px;">Poster</th>
                            <th>Nama Beasiswa</th>
                            <th>Penyelenggara</th>
                            <th>Kategori / Jenjang</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th style="width: 90px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $scholarships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $scholarship): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <?php echo e(method_exists($scholarships, 'firstItem') ? $scholarships->firstItem() + $index : $index + 1); ?>

                                </td>
                                <td>
                                    <?php if($scholarship->poster): ?>
                                        <img src="<?php echo e(asset('storage/' . $scholarship->poster)); ?>" alt="Poster" class="poster-thumb">
                                    <?php else: ?>
                                        <div class="no-poster">No Pic</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('admin.scholarships.show', $scholarship)); ?>" style="text-decoration: none; color: inherit;" class="hover-title">
                                        <strong><?php echo e($scholarship->name); ?></strong>
                                    </a>
                                </td>
                                <td>
                                    <span style="color: var(--text-secondary);"><?php echo e($scholarship->organizer_name ?? '-'); ?></span>
                                </td>
                                <td>
                                    <span class="badge badge-brand"><?php echo e($scholarship->category ?? 'Umum'); ?></span>
                                    <?php if($scholarship->level): ?>
                                        <span class="badge" style="background:#eef2ff; color:#4338ca;"><?php echo e($scholarship->level); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size: 0.8rem; color: var(--text-secondary);">
                                    <?php if($scholarship->start_date && $scholarship->end_date): ?>
                                        <?php echo e(\Carbon\Carbon::parse($scholarship->start_date)->format('d M Y')); ?> - <?php echo e(\Carbon\Carbon::parse($scholarship->end_date)->format('d M Y')); ?>

                                    <?php elseif($scholarship->end_date): ?>
                                        s/d <?php echo e(\Carbon\Carbon::parse($scholarship->end_date)->format('d M Y')); ?>

                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        $statusClass = match(strtolower($scholarship->status ?? '')) {
                                            'aktif', 'active', 'published' => 'badge-status-aktif',
                                            'tutup', 'closed', 'berakhir' => 'badge-status-tutup',
                                            default => 'badge-status-draft',
                                        };
                                    ?>
                                    <span class="badge <?php echo e($statusClass); ?>">
                                        <?php echo e(ucfirst($scholarship->status ?? 'Draft')); ?>

                                    </span>
                                    <?php if($scholarship->isKedaluwarsa()): ?>
                                        <span class="badge badge-status-tutup" style="margin-left: 4px;">Kedaluwarsa</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <a href="<?php echo e(route('requirements.edit', $scholarship->id)); ?>" class="btn-requirements" title="Kelola Persyaratan Beasiswa">
                                        ⚙️ Persyaratan
                                    </a>
                                    <a href="<?php echo e(route('admin.scholarships.show', $scholarship)); ?>" class="btn-detail">
                                        Detail
                                    </a>
                                    <form method="POST"
                                          action="<?php echo e(route('admin.scholarships.destroy', $scholarship)); ?>"
                                          style="display:inline;"
                                          onsubmit="return confirm('Hapus beasiswa ini?\nData akan diarsipkan dan bisa dipulihkan.')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn-delete-sm">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <p>Belum ada data beasiswa yang ditambahkan.</p>
                                        <a href="<?php echo e(route('admin.scholarships.create')); ?>" class="btn btn-brand">
                                            + Tambah Beasiswa Sekarang
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if(method_exists($scholarships, 'hasPages') && $scholarships->hasPages()): ?>
                <div class="pagination-container">
                    <?php echo e($scholarships->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO\resources\views/admin/scholarships/index.blade.php ENDPATH**/ ?>