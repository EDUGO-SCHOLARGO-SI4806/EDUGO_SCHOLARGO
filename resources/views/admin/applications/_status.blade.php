@php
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
    $failedValue = ApplicationStatus::Failed->value;
@endphp

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden"
     x-data="{
         selectedStatus: @js($oldStatus),
         statusNote: @js($oldStatusNote),
         failedValue: @js($failedValue),
         get isFailedSelected() {
             return this.selectedStatus === this.failedValue;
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
    @if (session('status_success'))
        <div class="mx-6 mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center gap-2.5">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('status_success') }}</span>
        </div>
    @endif

    @if ($errors->has('status') || $errors->has('status_note'))
        <div class="mx-6 mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->get('status') as $error)
                    <li>{{ $error }}</li>
                @endforeach
                @foreach ($errors->get('status_note') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Body Split Pane -->
    <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-gray-100">
        <!-- Left Column: Status Saat Ini & Riwayat Terakhir -->
        <div class="lg:col-span-5 p-6 space-y-5">
            <div>
                <p class="text-xs font-semibold text-gray-500">Status saat ini</p>
                <div class="mt-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $application->statusBadgeClass() }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        <span>{{ $application->statusLabel() }}</span>
                    </span>
                </div>
            </div>

            <div class="text-sm text-gray-600">
                <span class="font-bold text-gray-900">{{ $validDocsCount }} dari {{ $totalDocsCount }}</span>
                dokumen valid
            </div>

            @if ($application->status_changed_at || $application->status_note)
                <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 space-y-2">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        Keputusan Seleksi Terakhir
                    </p>
                    @if ($application->status_changed_at)
                        <p class="text-xs text-gray-500">
                            Diperbarui:
                            <span class="font-medium text-gray-700">
                                {{ $application->status_changed_at->copy()->locale('id')->translatedFormat('d M Y, H:i') }}
                            </span>
                        </p>
                    @endif
                    @if ($application->status_note)
                        <div class="text-xs text-gray-700 leading-relaxed">
                            <span class="font-semibold text-gray-800">Catatan:</span>
                            {{ $application->status_note }}
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Right Column: Form Ubah Status -->
        <div class="lg:col-span-7 p-6">
            @if ($isFinal)
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 space-y-2">
                    <div class="flex items-center gap-2 text-sm font-bold text-gray-900">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Status Seleksi Terkunci (Final)</span>
                    </div>
                    <p class="text-sm text-gray-600">
                        Pendaftaran ini sudah berstatus <strong class="text-gray-900">{{ $currentStatus->label() }}</strong> dan bersifat final sehingga tidak dapat diubah lagi.
                    </p>
                </div>
            @elseif ($isDraft)
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 space-y-1.5">
                    <p class="text-sm font-bold text-amber-900">Pendaftaran Masih Draft</p>
                    <p class="text-sm text-amber-800">
                        Pendaftaran berstatus Draft belum dikirim oleh mahasiswa dan tidak dapat diubah oleh penyelenggara.
                    </p>
                </div>
            @else
                <form method="POST" action="{{ route('admin.applications.status', $application) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status_target" class="block text-sm font-semibold text-gray-800 mb-2">
                            Status tujuan
                        </label>
                        <select id="status_target"
                                name="status"
                                x-model="selectedStatus"
                                required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 focus:outline-none transition">
                            <option value="">Pilih status</option>
                            @foreach ($allowedTransitions as $option)
                                <option value="{{ $option->value }}" @selected($oldStatus === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>

                        @if ($currentStatus === ApplicationStatus::Submitted && ! $allDocsValid)
                            <p class="mt-2 text-xs text-gray-500">
                                Tandai semua berkas <span class="font-semibold text-gray-700">Valid</span> untuk membuka opsi
                                <span class="font-semibold text-gray-700">Diverifikasi</span>. Anda tetap dapat memilih
                                <span class="font-semibold text-rose-600">Tidak Lolos</span> dengan mengisi catatan alasan.
                            </p>
                        @elseif ($currentStatus === ApplicationStatus::Verified)
                            <p class="mt-2 text-xs text-gray-500">
                                Seluruh dokumen sudah valid. Pilih <span class="font-semibold text-emerald-700">Lolos</span> atau
                                <span class="font-semibold text-rose-600">Tidak Lolos</span> sebagai hasil akhir seleksi.
                            </p>
                        @endif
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
            @endif
        </div>
    </div>
</div>
