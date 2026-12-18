<?php
    use App\Enums\ApplicationStatus;

    $currentStatus = $application->resolveApplicationStatus();
    $allowedTransitions = $application->allowedNextStatuses();
    $allDocsValid = $application->allDocumentsValid();
    $totalDocsCount = $application->documents->count();
    $validDocsCount = $application->documents->filter(fn ($doc): bool => $doc->is_valid === true)->count();

    $isFinal = $currentStatus->isFinal();
    $isDraft = $currentStatus === ApplicationStatus::Draft;
    $oldStatus = old('status', '');
    $oldStatusNote = old('status_note', '');
    $passedValue = ApplicationStatus::Passed->value;
    $failedValue = ApplicationStatus::Failed->value;
    $applicantName = $application->user?->name ?? 'Pendaftar';
?>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden"
     x-data="{
         selectedStatus: <?php echo \Illuminate\Support\Js::from($oldStatus)->toHtml() ?>,
         statusNote: <?php echo \Illuminate\Support\Js::from($oldStatusNote)->toHtml() ?>,
         passedValue: <?php echo \Illuminate\Support\Js::from($passedValue)->toHtml() ?>,
         failedValue: <?php echo \Illuminate\Support\Js::from($failedValue)->toHtml() ?>,
         confirmOpen: false,
         clientError: '',
         get isFailedSelected() {
             return this.selectedStatus === this.failedValue;
         },
         get isFinalTarget() {
             return this.selectedStatus === this.passedValue || this.selectedStatus === this.failedValue;
         },
         get selectedStatusLabel() {
             if (this.selectedStatus === this.passedValue) return 'Lolos';
             if (this.selectedStatus === this.failedValue) return 'Tidak Lolos';
             return 'Diverifikasi';
         },
         handleSubmit() {
             this.clientError = '';
             if (!this.selectedStatus) {
                 this.clientError = 'Status tujuan seleksi wajib dipilih.';
                 return;
             }
             if (this.isFailedSelected && !this.statusNote.trim()) {
                 this.clientError = 'Catatan alasan wajib diisi jika status diubah menjadi Tidak Lolos.';
                 return;
             }
             if (this.isFinalTarget) {
                 this.confirmOpen = true;
                 return;
             }
             this.$refs.statusForm.submit();
         },
         confirmSubmit() {
             this.confirmOpen = false;
             this.$refs.statusForm.submit();
         }
     }">

    <!-- Card Header -->
    <div class="px-6 py-5 border-b border-gray-100 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-brand-50 border border-brand-200 text-brand-700 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-brand-700">Langkah 2</p>
            <h2 class="text-lg font-bold text-gray-900">Status Seleksi</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Tetapkan status pendaftaran, bukan status tiap dokumen. Hasilnya tampil di Pendaftaranku.
            </p>
        </div>
    </div>

    <!-- Flash Success & Validation Errors -->
    <?php if(session('status_success')): ?>
        <div class="mx-6 mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center gap-2.5">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span><?php echo e(session('status_success')); ?></span>
        </div>
    <?php endif; ?>

    <?php if($errors->has('status') || $errors->has('status_note')): ?>
        <div class="mx-6 mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                <?php $__currentLoopData = $errors->get('status'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $errors->get('status_note'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Body Split Pane -->
    <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-gray-100">
        <!-- Left Column: Status Saat Ini & Riwayat Terakhir -->
        <div class="lg:col-span-5 p-6 space-y-5">
            <div>
                <p class="text-xs font-semibold text-gray-500">Status saat ini</p>
                <div class="mt-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($application->statusBadgeClass()); ?>">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        <span><?php echo e($application->statusLabel()); ?></span>
                    </span>
                </div>
            </div>

            <div class="text-sm text-gray-600">
                <span class="font-bold text-gray-900"><?php echo e($validDocsCount); ?> dari <?php echo e($totalDocsCount); ?></span>
                dokumen valid
            </div>

            <?php if($application->status_changed_at || $application->status_note): ?>
                <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 space-y-2">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        Keputusan Seleksi Terakhir
                    </p>
                    <?php if($application->status_changed_at): ?>
                        <p class="text-xs text-gray-500">
                            Diperbarui:
                            <span class="font-medium text-gray-700">
                                <?php echo e($application->status_changed_at->copy()->locale('id')->translatedFormat('d M Y, H:i')); ?>

                            </span>
                        </p>
                    <?php endif; ?>
                    <?php if($application->status_note): ?>
                        <div class="text-xs text-gray-700 leading-relaxed">
                            <span class="font-semibold text-gray-800">Catatan:</span>
                            <?php echo e($application->status_note); ?>

                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Form Ubah Status -->
        <div class="lg:col-span-7 p-6">
            <?php if($isFinal): ?>
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 space-y-2">
                    <div class="flex items-center gap-2 text-sm font-bold text-gray-900">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Status Seleksi Terkunci (Final)</span>
                    </div>
                    <p class="text-sm text-gray-600">
                        Pendaftaran ini sudah berstatus <strong class="text-gray-900"><?php echo e($currentStatus->label()); ?></strong> dan bersifat final sehingga tidak dapat diubah lagi.
                    </p>
                </div>
            <?php elseif($isDraft): ?>
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 space-y-1.5">
                    <p class="text-sm font-bold text-amber-900">Pendaftaran Masih Draft</p>
                    <p class="text-sm text-amber-800">
                        Pendaftaran berstatus Draft belum dikirim oleh mahasiswa dan tidak dapat diubah oleh penyelenggara.
                    </p>
                </div>
            <?php else: ?>
                <form method="POST"
                      action="<?php echo e(route('admin.applications.status', $application)); ?>"
                      x-ref="statusForm"
                      @submit.prevent="handleSubmit()"
                      class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>

                    <div>
                        <label for="status_target" class="block text-sm font-semibold text-gray-800 mb-2">
                            Status tujuan
                        </label>
                        <select id="status_target"
                                name="status"
                                x-model="selectedStatus"
                                @change="clientError = ''"
                                required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 focus:outline-none transition">
                            <option value="">Pilih status</option>
                            <?php $__currentLoopData = $allowedTransitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($option->value); ?>" <?php if($oldStatus === $option->value): echo 'selected'; endif; ?>>
                                    <?php echo e($option->label()); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>

                        <?php if($currentStatus === ApplicationStatus::Submitted && ! $allDocsValid): ?>
                            <p class="mt-2 text-xs text-gray-500">
                                Tandai semua berkas <span class="font-semibold text-gray-700">Valid</span> untuk membuka opsi
                                <span class="font-semibold text-gray-700">Diverifikasi</span>. Anda tetap dapat memilih
                                <span class="font-semibold text-rose-600">Tidak Lolos</span> dengan mengisi catatan alasan.
                            </p>
                        <?php elseif($currentStatus === ApplicationStatus::Verified): ?>
                            <p class="mt-2 text-xs text-gray-500">
                                Seluruh dokumen sudah valid. Pilih <span class="font-semibold text-emerald-700">Lolos</span> atau
                                <span class="font-semibold text-rose-600">Tidak Lolos</span> sebagai hasil akhir seleksi.
                            </p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="status_note" class="block text-sm font-semibold text-gray-800 mb-2">
                            Catatan seleksi
                            <span x-show="isFailedSelected" class="font-semibold text-rose-600">(wajib diisi)</span>
                            <span x-show="!isFailedSelected" class="font-normal text-gray-400">(opsional, wajib jika Tidak Lolos)</span>
                        </label>
                        <textarea id="status_note"
                                  name="status_note"
                                  rows="4"
                                  maxlength="500"
                                  x-model="statusNote"
                                  @input="clientError = ''"
                                  :required="isFailedSelected"
                                  placeholder="Tambahkan catatan seleksi..."
                                  class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 focus:outline-none transition"></textarea>
                        <div class="mt-1.5 flex items-center justify-between text-xs text-gray-400">
                            <span x-show="isFailedSelected" class="text-rose-600 font-medium">
                                Alasan wajib diisi saat memilih Tidak Lolos.
                            </span>
                            <span x-show="!isFailedSelected"></span>
                            <span><span x-text="statusNote.length"></span>/500 karakter</span>
                        </div>
                        <p x-show="clientError"
                           x-text="clientError"
                           class="mt-1.5 text-xs font-medium text-rose-600"></p>
                    </div>

                    <div class="pt-1 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700 transition shadow-sm shadow-brand-600/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Status</span>
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Konfirmasi Status Final (Lolos / Tidak Lolos) -->
    <div x-show="confirmOpen"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4"
         @keydown.escape.window="confirmOpen = false">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 w-full max-w-md overflow-hidden"
             @click.away="confirmOpen = false">
            <div class="px-6 py-5 border-b border-gray-100 flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border"
                     :class="isFailedSelected
                         ? 'bg-rose-50 text-rose-600 border-rose-200'
                         : 'bg-emerald-50 text-emerald-600 border-emerald-200'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Konfirmasi Status Final</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Pastikan keputusan seleksi untuk <?php echo e($applicantName); ?> sudah benar.</p>
                </div>
            </div>

            <div class="px-6 py-5 space-y-4 text-sm text-gray-600">
                <div class="flex items-center justify-between rounded-xl border border-gray-200 bg-gray-50/70 px-4 py-3">
                    <span class="text-xs font-medium text-gray-500">Status yang akan disimpan</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border"
                          :class="isFailedSelected
                              ? 'bg-rose-50 text-rose-700 border-rose-200'
                              : 'bg-emerald-50 text-emerald-700 border-emerald-200'">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        <span x-text="selectedStatusLabel"></span>
                    </span>
                </div>

                <template x-if="statusNote.trim().length > 0">
                    <div class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-xs text-gray-700 space-y-1">
                        <p class="font-semibold text-gray-800">Catatan seleksi:</p>
                        <p class="leading-relaxed break-words" x-text="statusNote"></p>
                    </div>
                </template>

                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900 leading-relaxed">
                    <strong>Perhatian:</strong> Status <span class="font-semibold" x-text="selectedStatusLabel"></span> bersifat
                    <strong>final</strong> dan tidak dapat diubah lagi oleh penyelenggara setelah disimpan.
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button"
                        @click="confirmOpen = false"
                        class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="button"
                        @click="confirmSubmit()"
                        class="px-4 py-2 rounded-xl text-xs font-semibold text-white transition shadow-sm"
                        :class="isFailedSelected
                            ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/20'
                            : 'bg-brand-600 hover:bg-brand-700 shadow-brand-600/20'">
                    Ya, Simpan Status
                </button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\DANN\Downloads\EDUGO_SCHOLARGO_final\resources\views/admin/applications/_status.blade.php ENDPATH**/ ?>