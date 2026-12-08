{{-- REVISI-7: ganti jika nama sebenarnya berbeda --}}
{{-- Partial untuk di-include di halaman detail pendaftar (tebakan: admin.applications.show) --}}
{{-- REVISI-4: ganti jika nama sebenarnya berbeda --}}
{{-- Contoh pemakaian di App\Models\Application detail: @include('admin.applications._document_verification', ['documents' => $application->documents]) --}}

@php
    $dummyDocuments = [
        (object) [
            'id' => 1,
            // REVISI-3: ganti jika nama sebenarnya berbeda
            'application_id' => 101,
            // REVISI-5: ganti jika nama sebenarnya berbeda
            'name' => 'Transkrip Nilai Akademik',
            // REVISI-6: ganti jika nama sebenarnya berbeda
            'file_path' => 'documents/dummy_transkrip.pdf',
            'is_valid' => null,
            'validation_note' => null,
        ],
        (object) [
            'id' => 2,
            // REVISI-3: ganti jika nama sebenarnya berbeda
            'application_id' => 101,
            // REVISI-5: ganti jika nama sebenarnya berbeda
            'name' => 'Kartu Tanda Mahasiswa (KTM)',
            // REVISI-6: ganti jika nama sebenarnya berbeda
            'file_path' => 'documents/dummy_ktm.jpg',
            'is_valid' => true,
            'validation_note' => null,
        ],
        (object) [
            'id' => 3,
            // REVISI-3: ganti jika nama sebenarnya berbeda
            'application_id' => 101,
            // REVISI-5: ganti jika nama sebenarnya berbeda
            'name' => 'Surat Keterangan Tidak Mampu (SKTM)',
            // REVISI-6: ganti jika nama sebenarnya berbeda
            'file_path' => 'documents/dummy_sktm.pdf',
            'is_valid' => false,
            'validation_note' => 'Dokumen buram dan stempel kelurahan tidak terlihat.',
        ],
    ];

    $documentList = isset($documents) && count($documents) > 0 ? $documents : $dummyDocuments;
@endphp

<div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-gray-900">Verifikasi Dokumen Pendaftar</h2>
            <p class="text-xs text-gray-500 mt-0.5">Periksa kelengkapan dan keabsahan setiap berkas yang diunggah pendaftar.</p>
        </div>
        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-200">
            Total: {{ count($documentList) }} Dokumen
        </span>
    </div>

    @if (session('success'))
        <div class="mx-6 mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mx-6 mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-6 py-3.5">Nama Dokumen</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Catatan</th>
                    <th class="px-6 py-3.5 text-right">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse ($documentList as $doc)
                    @php
                        $docId = data_get($doc, 'id');
                        // REVISI-5: ganti jika nama sebenarnya berbeda
                        $docName = data_get($doc, 'name', 'Dokumen Tanpa Nama');
                        // REVISI-6: ganti jika nama sebenarnya berbeda
                        $docFilePath = data_get($doc, 'file_path');
                        $isValid = data_get($doc, 'is_valid');
                        $note = data_get($doc, 'validation_note');
                    @endphp
                    <tr class="hover:bg-gray-50/70 transition">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-900">{{ $docName }}</p>
                            @if ($docFilePath)
                                <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ $docFilePath }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($isValid === true || $isValid === 1)
                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                    Valid
                                </span>
                            @elseif ($isValid === false || $isValid === 0)
                                <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">
                                    Tidak valid
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                    Belum diperiksa
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600 max-w-xs">
                            {{ $note ?: '-' }}
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
                                <form method="POST" action="{{ route('admin.documents.verify', $docId) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_valid" value="1">
                                    <button type="submit"
                                            class="rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                                        Valid
                                    </button>
                                </form>

                                <button type="button"
                                        onclick="toggleRejectNote({{ $docId }})"
                                        class="rounded-xl bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 border border-red-200 hover:bg-red-600 hover:text-white transition">
                                    Tidak Valid
                                </button>
                            </div>

                            <div id="reject-form-{{ $docId }}" class="hidden mt-3 text-left">
                                <form method="POST" action="{{ route('admin.documents.verify', $docId) }}"
                                      class="rounded-xl border border-red-200 bg-red-50/60 p-3 space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_valid" value="0">
                                    <label for="note-{{ $docId }}" class="block text-xs font-semibold text-red-800">
                                        Catatan Alasan Tidak Valid <span class="text-red-600">*</span>
                                    </label>
                                    <textarea id="note-{{ $docId }}" name="validation_note" rows="2" required maxlength="500"
                                              placeholder="Tuliskan alasan dokumen tidak valid..."
                                              class="w-full rounded-lg border border-red-200 bg-white px-3 py-2 text-xs text-gray-800 focus:border-red-500 focus:outline-none">{{ old('validation_note', $note) }}</textarea>
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" onclick="toggleRejectNote({{ $docId }})"
                                                class="rounded-lg border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-600 hover:bg-gray-100">
                                            Batal
                                        </button>
                                        <button type="submit"
                                                class="rounded-lg bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700">
                                            Simpan Penolakan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                            Belum ada dokumen yang diunggah pendaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function toggleRejectNote(docId) {
        const box = document.getElementById('reject-form-' + docId);
        if (!box) return;
        box.classList.toggle('hidden');
        if (!box.classList.contains('hidden')) {
            const textarea = document.getElementById('note-' + docId);
            if (textarea) textarea.focus();
        }
    }
</script>
