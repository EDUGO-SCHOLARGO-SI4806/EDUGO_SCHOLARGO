<?php $__env->startSection('title', 'Kelola Persyaratan Terpadu - ' . $scholarship->name); ?>
<?php $__env->startSection('breadcrumb', 'Persyaratan & Kuota / ' . $scholarship->name); ?>

<?php $__env->startSection('content'); ?>
<?php
    $activeTab = old('redirect_tab') ?? request('tab', 'kriteria');
    if (!in_array($activeTab, ['kriteria', 'dokumen', 'periode'], true)) {
        $activeTab = 'kriteria';
    }
?>

<div class="max-w-6xl mx-auto space-y-6">

    <!-- Flash Message Success -->
    <?php if(session('success')): ?>
        <div class="bg-brand-50 border border-brand-200 text-brand-800 rounded-2xl p-4 flex items-start gap-3 shadow-sm animate-fade-in">
            <div class="p-1 bg-brand-100 rounded-full text-brand-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </div>
            <div>
                <p class="font-semibold text-sm">Berhasil</p>
                <p class="text-xs text-brand-700 mt-0.5"><?php echo e(session('success')); ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Error Alert -->
    <?php if($errors->any()): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 shadow-sm">
            <p class="font-semibold text-sm">Terdapat kesalahan isian:</p>
            <ul class="list-disc list-inside text-xs mt-1 space-y-0.5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Header Section -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 bg-brand-50 text-brand-700 text-xs font-semibold rounded-full mb-2 border border-brand-200">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-600"></span>
                PBI-13 • Kelola Persyaratan Terpadu
            </div>
            <h1 class="text-2xl font-bold text-gray-900"><?php echo e($scholarship->name); ?></h1>
            <p class="text-xs text-gray-500 mt-1">
                Penyelenggara: <strong class="text-gray-700"><?php echo e($scholarship->organizer); ?></strong> • Jenjang: <span class="uppercase font-semibold text-brand-600"><?php echo e($scholarship->level); ?></span>
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('requirements.index')); ?>"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 bg-white hover:bg-gray-50 transition">
                &larr; Kembali ke Daftar
            </a>
            <a href="<?php echo e(route('scholarships.requirements', $scholarship->id)); ?>" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                Preview Mahasiswa
            </a>
        </div>
    </div>

    <!-- Unified Tab Component (PBI-13) -->
    <div id="unified-tabs" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden" x-data="{ activeTab: '<?php echo e($activeTab); ?>' }">

        <!-- Tab Navigation Bar -->
        <div class="border-b border-gray-200 bg-gray-50/75 px-6 pt-3 flex flex-wrap gap-2 text-sm font-semibold">
            <button type="button"
                    data-tab-btn="kriteria"
                    @click="activeTab = 'kriteria'"
                    :class="activeTab === 'kriteria' ? 'border-brand-600 text-brand-700 bg-white shadow-sm -mb-px' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="tab-btn py-3 px-5 border-b-2 rounded-t-xl transition inline-flex items-center gap-2 <?php echo e($activeTab === 'kriteria' ? 'border-brand-600 text-brand-700 bg-white shadow-sm -mb-px' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>1. Kriteria Akademik (IPK & Sem)</span>
            </button>

            <button type="button"
                    data-tab-btn="dokumen"
                    @click="activeTab = 'dokumen'"
                    :class="activeTab === 'dokumen' ? 'border-brand-600 text-brand-700 bg-white shadow-sm -mb-px' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="tab-btn py-3 px-5 border-b-2 rounded-t-xl transition inline-flex items-center gap-2 <?php echo e($activeTab === 'dokumen' ? 'border-brand-600 text-brand-700 bg-white shadow-sm -mb-px' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <span>2. Dokumen Persyaratan (<?php echo e($scholarship->requiredDocuments ? $scholarship->requiredDocuments->count() : 0); ?>)</span>
            </button>

            <button type="button"
                    data-tab-btn="periode"
                    @click="activeTab = 'periode'"
                    :class="activeTab === 'periode' ? 'border-brand-600 text-brand-700 bg-white shadow-sm -mb-px' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="tab-btn py-3 px-5 border-b-2 rounded-t-xl transition inline-flex items-center gap-2 <?php echo e($activeTab === 'periode' ? 'border-brand-600 text-brand-700 bg-white shadow-sm -mb-px' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                <span>3. Periode & Batas Waktu</span>
            </button>
        </div>

        <!-- Tab 1: Kriteria Akademik (IPK & Semester) -->
        <div id="tab-panel-kriteria" x-show="activeTab === 'kriteria'" class="tab-panel p-6 sm:p-8 space-y-6" style="<?php echo e($activeTab !== 'kriteria' ? 'display: none;' : ''); ?>">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Konfigurasi Batas Nilai & Jenjang Semester</h3>
                <p class="text-xs text-gray-500 mt-0.5">Kriteria ini akan menjadi dasar penyaringan otomatis (auto-screening) bagi calon pendaftar.</p>
            </div>

            <form action="<?php echo e(route('requirements.update', $scholarship->id)); ?>" method="POST" class="space-y-6 max-w-3xl">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="redirect_tab" value="kriteria">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Input Minimal IPK -->
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                        <label for="min_gpa" class="block text-xs font-bold text-gray-800 uppercase tracking-wider">
                            Minimal Indeks Prestasi Kumulatif (IPK) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.01" min="0.00" max="4.00" id="min_gpa" name="min_gpa"
                                   value="<?php echo e(old('min_gpa', $requirement->min_gpa ?? '3.00')); ?>"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border <?php echo e($errors->has('min_gpa') ? 'border-red-400 ring-1 ring-red-400' : 'border-gray-300 focus:border-brand-500 focus:ring-1 focus:ring-brand-500'); ?> text-sm font-semibold text-gray-800 bg-white">
                        </div>
                        <p class="text-[11px] text-gray-500">Rentang nilai: <strong>0.00</strong> hingga <strong>4.00</strong>.</p>
                    </div>

                    <!-- Input Minimal Semester -->
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                        <label for="min_semester" class="block text-xs font-bold text-gray-800 uppercase tracking-wider">
                            Minimal Semester Aktif <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" min="1" max="14" id="min_semester" name="min_semester"
                                   value="<?php echo e(old('min_semester', $requirement->min_semester ?? '1')); ?>"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border <?php echo e($errors->has('min_semester') ? 'border-red-400 ring-1 ring-red-400' : 'border-gray-300 focus:border-brand-500 focus:ring-1 focus:ring-brand-500'); ?> text-sm font-semibold text-gray-800 bg-white">
                        </div>
                        <p class="text-[11px] text-gray-500">Rentang semester: semester <strong>1</strong> sampai <strong>14</strong>.</p>
                    </div>
                </div>

                <!-- Business Rule Box -->
                <div class="bg-blue-50/70 border border-blue-200 rounded-xl p-4 text-xs text-blue-800 flex items-start gap-3">
                    <div class="p-1 bg-blue-100 rounded-lg text-blue-700 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <strong class="font-semibold">Logika Seleksi Otomatis (Auto-Screening):</strong>
                        <p class="mt-0.5 text-blue-700 leading-relaxed">
                            Mahasiswa yang memiliki IPK di bawah nilai minimal atau belum mencapai semester minimal tidak akan dapat melanjutkan ke tahap unggah dokumen berkas (FR-05).
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-sm transition inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        <span>Simpan Kriteria Akademik</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tab 2: Dokumen Persyaratan -->
        <div id="tab-panel-dokumen" x-show="activeTab === 'dokumen'" class="tab-panel p-6 sm:p-8 space-y-6" style="<?php echo e($activeTab !== 'dokumen' ? 'display: none;' : ''); ?>">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Daftar Dokumen yang Harus Diunggah Mahasiswa</h3>
                <p class="text-xs text-gray-500 mt-0.5">Tentukan berkas wajib atau opsional serta instruksi unggah bagi pendaftar beasiswa ini.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri (1 Col): Form Tambah Dokumen -->
                <div class="bg-gray-50 rounded-2xl border border-gray-200 p-5 h-fit space-y-4">
                    <div>
                        <h4 class="text-sm font-bold text-gray-900">+ Tambah Dokumen Baru</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Pilih dari template cepat atau ketik nama berkas baru.</p>
                    </div>

                    <form action="<?php echo e(route('requirements.documents.store', $scholarship->id)); ?>" method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="redirect_tab" value="dokumen">

                        <!-- Template Cepat -->
                        <div>
                            <label for="preset_selector" class="block text-xs font-semibold text-gray-700 mb-1">
                                Pilih Cepat Jenis Dokumen <span class="text-gray-400 font-normal">(Opsional)</span>
                            </label>
                            <select id="preset_selector" onchange="applyPreset(this)" class="w-full px-3 py-2 rounded-xl border border-gray-300 bg-white text-xs text-gray-700 focus:border-brand-500 focus:outline-none">
                                <option value="">-- Ketik Manual atau Pilih Template --</option>
                                <?php $__currentLoopData = $presetDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $presetName => $presetDesc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($presetName); ?>" data-desc="<?php echo e($presetDesc); ?>"><?php echo e($presetName); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Nama Dokumen -->
                        <div>
                            <label for="document_name" class="block text-xs font-semibold text-gray-800 mb-1">
                                Nama Dokumen <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="document_name" name="document_name" value="<?php echo e(old('document_name')); ?>"
                                   placeholder="Misal: Transkrip Nilai Akademik" required
                                   class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs bg-white focus:outline-none focus:border-brand-500">
                        </div>

                        <!-- Instruksi / Keterangan Berkas -->
                        <div>
                            <label for="doc_description" class="block text-xs font-semibold text-gray-800 mb-1">
                                Instruksi / Keterangan Berkas
                            </label>
                            <textarea id="doc_description" name="description" rows="3"
                                      placeholder="Misal: Disahkan oleh pihak kampus dan terbaca jelas."
                                      class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs bg-white focus:outline-none focus:border-brand-500 resize-none"><?php echo e(old('description')); ?></textarea>
                        </div>

                        <!-- Format & Sifat -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="file_format" class="block text-xs font-semibold text-gray-800 mb-1">Format Berkas *</label>
                                <select id="file_format" name="file_format" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs bg-white focus:outline-none focus:border-brand-500">
                                    <option value="PDF, JPG" <?php if(old('file_format', 'PDF, JPG') === 'PDF, JPG'): echo 'selected'; endif; ?>>PDF atau JPG</option>
                                    <option value="PDF" <?php if(old('file_format') === 'PDF'): echo 'selected'; endif; ?>>PDF Saja</option>
                                    <option value="JPG" <?php if(old('file_format') === 'JPG'): echo 'selected'; endif; ?>>JPG / PNG</option>
                                </select>
                            </div>

                            <div>
                                <label for="is_mandatory" class="block text-xs font-semibold text-gray-800 mb-1">Sifat Dokumen *</label>
                                <select id="is_mandatory" name="is_mandatory" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs bg-white focus:outline-none focus:border-brand-500">
                                    <option value="1" <?php if(old('is_mandatory', '1') == '1'): echo 'selected'; endif; ?>>Wajib</option>
                                    <option value="0" <?php if(old('is_mandatory') == '0'): echo 'selected'; endif; ?>>Opsional</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            <span>Tambahkan Dokumen</span>
                        </button>
                    </form>
                </div>

                <!-- Kolom Kanan (2 Cols): Daftar Dokumen Terdaftar -->
                <div class="lg:col-span-2 border border-gray-200 rounded-2xl overflow-hidden flex flex-col justify-between bg-white">
                    <div>
                        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">Daftar Dokumen Terdaftar</h4>
                                <p class="text-xs text-gray-400 mt-0.5">Tampil otomatis pada halaman detail & pendaftaran mahasiswa.</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-200">
                                <?php echo e($scholarship->requiredDocuments->count()); ?> Berkas
                            </span>
                        </div>

                        <div class="divide-y divide-gray-100">
                            <?php $__empty_1 = true; $__currentLoopData = $scholarship->requiredDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="p-4 sm:p-5 hover:bg-gray-50/80 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-xl <?php echo e($doc->is_mandatory ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-blue-50 text-blue-700 border-blue-200'); ?> border flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                                            <?php echo e($index + 1); ?>

                                        </div>
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h5 class="font-bold text-gray-900 text-sm"><?php echo e($doc->document_name); ?></h5>
                                                <?php if($doc->is_mandatory): ?>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">WAJIB</span>
                                                <?php else: ?>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">OPSIONAL</span>
                                                <?php endif; ?>
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-gray-100 text-gray-600 font-mono">
                                                    <?php echo e($doc->file_format); ?> • Maks. 2 MB
                                                </span>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                                <?php echo e($doc->description ?? 'Pastikan dokumen terlihat jelas dan sesuai dengan ketentuan beasiswa.'); ?>

                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                                        <form action="<?php echo e(route('requirements.documents.toggle', [$scholarship->id, $doc->id])); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="px-2.5 py-1.5 text-[11px] font-medium rounded-lg border border-gray-200 hover:bg-gray-100 text-gray-600 transition">
                                                Set <?php echo e($doc->is_mandatory ? 'Opsional' : 'Wajib'); ?>

                                            </button>
                                        </form>

                                        <form action="<?php echo e(route('requirements.documents.destroy', [$scholarship->id, $doc->id])); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus dokumen <?php echo e($doc->document_name); ?> dari persyaratan beasiswa ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="px-2.5 py-1.5 text-[11px] font-medium rounded-lg text-rose-600 hover:bg-rose-50 border border-rose-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="p-10 text-center space-y-2">
                                    <p class="text-sm font-semibold text-gray-600">Belum ada dokumen yang ditambahkan.</p>
                                    <p class="text-xs text-gray-400">Gunakan formulir di samping untuk menambahkan dokumen persyaratan.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50 border-t border-gray-100 text-xs text-gray-500">
                        Ketentuan Sistem (NFR-05): Setiap berkas dibatasi maksimal <strong>2 MB</strong> (PDF/JPG).
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 3: Periode & Batas Waktu -->
        <div id="tab-panel-periode" x-show="activeTab === 'periode'" class="tab-panel p-6 sm:p-8 space-y-6" style="<?php echo e($activeTab !== 'periode' ? 'display: none;' : ''); ?>">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Jadwal & Status Aktif Pendaftaran</h3>
                <p class="text-xs text-gray-500 mt-0.5">Tentukan batas tanggal buka dan tutup pendaftaran serta status aktivasi secara akurat.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri (1 Col): Status Realtime & Quick Toggle -->
                <div class="space-y-4">
                    <div class="bg-gray-50 rounded-2xl border border-gray-200 p-5 space-y-4">
                        <h4 class="font-bold text-gray-900 text-sm">Status Periode Saat Ini</h4>

                        <?php if($period->isOpen()): ?>
                            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Sedang Dibuka</span>
                                </div>
                                <p class="text-xl font-extrabold text-emerald-700"><?php echo e($period->daysRemaining()); ?> Hari Tersisa</p>
                                <p class="text-[11px] text-emerald-700">
                                    Aktif hingga <strong><?php echo e(\Carbon\Carbon::parse($period->close_date)->translatedFormat('d F Y')); ?></strong>.
                                </p>
                            </div>
                        <?php elseif($period->isUpcoming()): ?>
                            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Pendaftaran Mendatang</span>
                                </div>
                                <p class="text-base font-bold text-amber-800">Dibuka: <?php echo e(\Carbon\Carbon::parse($period->open_date)->translatedFormat('d F Y')); ?></p>
                                <p class="text-[11px] text-amber-700">Mahasiswa belum dapat mengakses pendaftaran sebelum tanggal buka.</p>
                            </div>
                        <?php else: ?>
                            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-rose-800">Pendaftaran Ditutup</span>
                                </div>
                                <p class="text-xs font-semibold text-rose-800">
                                    <?php if(!$period->is_active): ?>
                                        Ditutup manual oleh penyelenggara
                                    <?php else: ?>
                                        Berakhir pada <?php echo e(\Carbon\Carbon::parse($period->close_date)->translatedFormat('d F Y')); ?>

                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <div class="space-y-2 pt-2 text-xs text-gray-600 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400">Tanggal Buka:</span>
                                <strong class="text-gray-800"><?php echo e(\Carbon\Carbon::parse($period->open_date)->translatedFormat('d M Y')); ?></strong>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400">Batas Tutup:</span>
                                <strong class="text-gray-800"><?php echo e(\Carbon\Carbon::parse($period->close_date)->translatedFormat('d M Y')); ?></strong>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400">Saklar Akses:</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?php echo e($period->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-600'); ?>">
                                    <?php echo e($period->is_active ? 'AKTIF (ON)' : 'NONAKTIF (OFF)'); ?>

                                </span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-gray-200">
                            <form action="<?php echo e(route('requirements.period.toggle', $scholarship->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="w-full py-2 px-3 rounded-xl border bg-white <?php echo e($period->is_active ? 'border-rose-200 text-rose-700 hover:bg-rose-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50'); ?> text-xs font-semibold transition flex items-center justify-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                                    <span><?php echo e($period->is_active ? 'Tutup Pendaftaran Sekarang' : 'Buka Kembali Pendaftaran'); ?></span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="bg-blue-50/70 border border-blue-200 rounded-2xl p-4 text-xs text-blue-800 space-y-1.5">
                        <div class="font-bold text-blue-900">Ketentuan Sistem (FR-05)</div>
                        <p class="text-blue-700 leading-relaxed">
                            Formulir pendaftaran dikunci otomatis saat tanggal penutupan terlewati atau saat saklar akses dimatikan.
                        </p>
                    </div>
                </div>

                <!-- Kolom Kanan (2 Cols): Form Atur Tanggal & Gelombang -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
                    <form action="<?php echo e(route('requirements.period.update', $scholarship->id)); ?>" method="POST" class="space-y-5">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="hidden" name="redirect_tab" value="periode">

                        <!-- Quick Preset Durasi -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                Pintasan Cepat Durasi Penutupan <span class="text-gray-400 font-normal">(Dari tanggal buka)</span>
                            </label>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="setDurationPreset(14)" class="px-3 py-1.5 rounded-xl border border-gray-200 hover:border-brand-500 hover:bg-brand-50 hover:text-brand-700 text-xs text-gray-600 font-medium transition">+14 Hari</button>
                                <button type="button" onclick="setDurationPreset(30)" class="px-3 py-1.5 rounded-xl border border-gray-200 hover:border-brand-500 hover:bg-brand-50 hover:text-brand-700 text-xs text-gray-600 font-medium transition">+30 Hari</button>
                                <button type="button" onclick="setDurationPreset(60)" class="px-3 py-1.5 rounded-xl border border-gray-200 hover:border-brand-500 hover:bg-brand-50 hover:text-brand-700 text-xs text-gray-600 font-medium transition">+60 Hari</button>
                                <button type="button" onclick="setDurationPreset(90)" class="px-3 py-1.5 rounded-xl border border-gray-200 hover:border-brand-500 hover:bg-brand-50 hover:text-brand-700 text-xs text-gray-600 font-medium transition">+90 Hari</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Tanggal Pembukaan -->
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                                <label for="open_date" class="block text-xs font-bold text-gray-800 uppercase tracking-wider">
                                    Tanggal Pembukaan <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="open_date" name="open_date"
                                       value="<?php echo e(old('open_date', $period->open_date ? \Carbon\Carbon::parse($period->open_date)->toDateString() : now()->toDateString())); ?>"
                                       required
                                       class="w-full px-3.5 py-2.5 rounded-xl border <?php echo e($errors->has('open_date') ? 'border-red-400 ring-1 ring-red-400' : 'border-gray-300 focus:border-brand-500 focus:ring-1 focus:ring-brand-500'); ?> text-sm font-semibold text-gray-800 bg-white">
                                <p class="text-[11px] text-gray-500">Mulai mahasiswa diizinkan mendaftar.</p>
                            </div>

                            <!-- Batas Waktu Penutupan -->
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                                <label for="close_date" class="block text-xs font-bold text-gray-800 uppercase tracking-wider">
                                    Batas Waktu Penutupan <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="close_date" name="close_date"
                                       value="<?php echo e(old('close_date', $period->close_date ? \Carbon\Carbon::parse($period->close_date)->toDateString() : now()->addDays(30)->toDateString())); ?>"
                                       required
                                       class="w-full px-3.5 py-2.5 rounded-xl border <?php echo e($errors->has('close_date') ? 'border-red-400 ring-1 ring-red-400' : 'border-gray-300 focus:border-brand-500 focus:ring-1 focus:ring-brand-500'); ?> text-sm font-semibold text-gray-800 bg-white">
                                <p class="text-[11px] text-gray-500">Pendaftaran ditutup otomatis pada tanggal ini.</p>
                            </div>
                        </div>

                        <!-- Status Aktif / Toggle -->
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-gray-800 uppercase tracking-wider">Status Masa Aktif Pendaftaran</p>
                                <p class="text-xs text-gray-500 mt-0.5">Jika nonaktif, mahasiswa tidak dapat mengirim pendaftaran meski masih dalam rentang tanggal.</p>
                            </div>
                            <select name="is_active" class="px-3 py-2 rounded-xl border border-gray-300 text-xs font-semibold bg-white text-gray-800 focus:border-brand-500 shrink-0">
                                <option value="1" <?php if(old('is_active', $period->is_active ?? true) == true): echo 'selected'; endif; ?>>Buka (Aktif)</option>
                                <option value="0" <?php if(old('is_active', $period->is_active ?? true) == false): echo 'selected'; endif; ?>>Tutup (Nonaktif)</option>
                            </select>
                        </div>

                        <!-- Deskripsi / Gelombang -->
                        <div>
                            <label for="period_description" class="block text-xs font-semibold text-gray-800 mb-1">
                                Nama Gelombang / Keterangan Periode <span class="text-gray-400 font-normal">(Opsional)</span>
                            </label>
                            <input type="text" id="period_description" name="description"
                                   value="<?php echo e(old('description', $period->description)); ?>"
                                   placeholder="Contoh: Gelombang 1 Tahun Akademik 2026/2027"
                                   maxlength="255"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-800 focus:border-brand-500 focus:outline-none">
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-sm transition inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                <span>Simpan Jadwal Periode</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('[data-tab-btn]');
        const panels = document.querySelectorAll('.tab-panel');

        function switchTab(targetTab) {
            panels.forEach(p => {
                p.style.display = p.id === 'tab-panel-' + targetTab ? 'block' : 'none';
            });
            buttons.forEach(b => {
                const isCurrent = b.getAttribute('data-tab-btn') === targetTab;
                if (isCurrent) {
                    b.classList.remove('border-transparent', 'text-gray-500');
                    b.classList.add('border-brand-600', 'text-brand-700', 'bg-white', 'shadow-sm', '-mb-px');
                } else {
                    b.classList.remove('border-brand-600', 'text-brand-700', 'bg-white', 'shadow-sm', '-mb-px');
                    b.classList.add('border-transparent', 'text-gray-500');
                }
            });
        }

        buttons.forEach(btn => {
            btn.addEventListener('click', function() {
                const target = this.getAttribute('data-tab-btn');
                switchTab(target);
                if (window.history && window.history.replaceState) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', target);
                    window.history.replaceState({}, '', url.toString());
                }
            });
        });
    });

    function applyPreset(selectEl) {
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        const docNameInput = document.getElementById('document_name');
        const descInput = document.getElementById('doc_description');

        if (selectEl.value) {
            docNameInput.value = selectEl.value;
            descInput.value = selectedOption.getAttribute('data-desc') || '';
        }
    }

    function setDurationPreset(days) {
        const openInput = document.getElementById('open_date');
        const closeInput = document.getElementById('close_date');

        const startDate = openInput.value ? new Date(openInput.value) : new Date();
        const endDate = new Date(startDate.getTime());
        endDate.setDate(endDate.getDate() + days);

        const yyyy = endDate.getFullYear();
        const mm = String(endDate.getMonth() + 1).padStart(2, '0');
        const dd = String(endDate.getDate()).padStart(2, '0');

        closeInput.value = `${yyyy}-${mm}-${dd}`;
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views/requirements/manage.blade.php ENDPATH**/ ?>