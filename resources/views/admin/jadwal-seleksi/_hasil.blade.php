{{-- PBI 35 (penyelenggara): hasil tiap tahapan seleksi untuk satu pendaftar.
     Dipasang di halaman Detail Pendaftar: @include('admin.jadwal-seleksi._hasil') --}}
@php
    $tahapanSeleksi = \App\Models\TahapanSeleksi::where('beasiswa_id', $application->scholarship_id)->orderBy('urutan')->get();
    $pendaftaranJadwal = \App\Http\Controllers\Admin\JadwalSeleksiController::pendaftaranDari($application);
    $hasil = $pendaftaranJadwal?->hasilTahapan->keyBy('tahapan_seleksi_id') ?? collect();
    // Hasil tahapan diisi setelah berkas diverifikasi; setelah Lolos/Tidak Lolos hanya bisa dilihat
    $bisaDiisi = $application->status === \App\Models\ScholarshipApplication::STATUS_VERIFIED;
@endphp

<div id="hasil-tahapan" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100 flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold text-brand-700">Langkah 2</p>
            <h2 class="text-lg font-bold text-gray-900">Tahapan Seleksi</h2>
            <p class="text-sm text-gray-500 mt-0.5">Hasil tiap tahapan tampil di tab "Jadwal &amp; Progres Seleksi" milik pendaftar.</p>
        </div>
        <a href="{{ route('admin.jadwal-seleksi.index', $application->scholarship_id) }}"
           class="text-xs font-semibold text-brand-700 hover:underline">Atur Jadwal Seleksi &rarr;</a>
    </div>

    <div class="px-6 py-5">

    @if ($tahapanSeleksi->isEmpty())
        <p class="text-sm text-gray-500">Beasiswa ini belum punya tahapan seleksi. Tambahkan dulu lewat "Atur Jadwal Seleksi".</p>
    @elseif ($application->status === \App\Models\ScholarshipApplication::STATUS_SUBMITTED)
        <p class="text-sm text-gray-500">Hasil tahapan bisa diisi setelah semua berkas valid dan status pendaftaran diubah menjadi Diverifikasi di Langkah 3.</p>
    @else
        @unless ($bisaDiisi)
            <p class="text-sm text-gray-500 mb-3">Status seleksi akhir sudah ditetapkan, jadi hasil tahapan tidak bisa diubah lagi.</p>
        @endunless
        <form method="POST" action="{{ route('admin.hasil-tahapan.simpan', $application) }}" class="space-y-3"
              onsubmit="return ! [...this.querySelectorAll('select')].some(s => s.value === 'tidak_lolos') || confirm('Ada tahapan Tidak Lolos. Status pendaftaran akan langsung menjadi Tidak Lolos dan tidak bisa diubah lagi. Lanjutkan?')">
            @csrf
            @method('PUT')
            @foreach ($tahapanSeleksi as $t)
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start border-b border-gray-100 pb-3">
                    <div class="sm:col-span-4">
                        <p class="text-sm font-semibold text-gray-900">{{ $t->nomor }}. {{ $t->nama }}</p>
                        <p class="text-xs text-gray-500">{{ $t->jadwal_label }}</p>
                    </div>
                    <select name="hasil[{{ $t->id }}][status]" aria-label="Status {{ $t->nama }}" @disabled(! $bisaDiisi)
                            class="sm:col-span-3 rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        @foreach (\App\Models\HasilTahapan::STATUS as $nilai => [$label])
                            <option value="{{ $nilai }}" @selected(\App\Models\HasilTahapan::tampilan($hasil->get($t->id)?->status) === \App\Models\HasilTahapan::STATUS[$nilai])>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="hasil[{{ $t->id }}][catatan]" maxlength="500" @disabled(! $bisaDiisi)
                           value="{{ $hasil->get($t->id)?->catatan }}" placeholder="Catatan untuk pendaftar (opsional)"
                           class="sm:col-span-5 rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
            @endforeach
            @if ($bisaDiisi)
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs text-gray-500">Memilih Tidak Lolos di salah satu tahapan langsung membuat pendaftaran Tidak Lolos.</p>
                <button type="submit" id="btn-simpan-hasil" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Simpan Hasil Tahapan</button>
            </div>
            @endif
        </form>
    @endif
    </div>
</div>
