@extends('layouts.admin')

@section('title', 'Jadwal Seleksi - ' . $beasiswa->nama)
@section('breadcrumb', 'Beasiswa Saya / Jadwal Seleksi')

@section('content')
@php
    // Form dipakai untuk tambah dan ubah tahapan
    $isi = fn ($kolom, $bawaan = '') => old($kolom, $edit?->$kolom ?? $bawaan);
    $jam = fn ($kolom) => old($kolom, $edit?->$kolom ? substr($edit->$kolom, 0, 5) : '');
    $tanggal = fn ($kolom) => old($kolom, $edit?->$kolom?->format('Y-m-d') ?? '');
    $input = 'w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring-brand-500';
@endphp

<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.scholarships.show', $beasiswa) }}" class="text-xs font-semibold text-gray-500 hover:text-brand-600">&larr; Kembali ke Detail Beasiswa</a>
        <h2 class="text-2xl font-bold text-gray-900 mt-2">Jadwal &amp; Tahapan Seleksi</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $beasiswa->nama }}. Tahapan di sini tampil di tab "Jadwal &amp; Progres Seleksi" milik pendaftar.</p>
    </div>

    @if (session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    {{-- Daftar tahapan --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Daftar Tahapan</h3>

        @if ($tahapan->isEmpty())
            <p class="text-sm text-gray-500">Belum ada tahapan seleksi. Tambahkan tahapan pertama lewat form di bawah.</p>
        @else
            <ol class="divide-y divide-gray-100">
                @foreach ($tahapan as $t)
                    <li class="py-4 flex flex-wrap items-start justify-between gap-3">
                        <div class="flex gap-3">
                            <span class="w-9 h-9 rounded-lg bg-gray-100 text-gray-600 text-xs font-bold flex items-center justify-center shrink-0">{{ $t->nomor }}</span>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $t->nama }}</p>
                                <p class="text-sm text-gray-700">{{ $t->jadwal_label }}</p>
                                @if ($t->deskripsi)
                                    <p class="text-sm text-gray-500">{{ $t->deskripsi }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.jadwal-seleksi.index', [$beasiswa, 'edit' => $t->id]) }}"
                               class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50">Ubah</a>
                            <form method="POST" action="{{ route('admin.jadwal-seleksi.destroy', [$beasiswa, $t]) }}"
                                  onsubmit="return confirm('Hapus tahapan {{ $t->nama }}? Hasil tahapan pendaftar ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

    {{-- Form tambah / ubah tahapan --}}
    <form method="POST" id="form-tahapan"
          action="{{ $edit ? route('admin.jadwal-seleksi.update', [$beasiswa, $edit]) : route('admin.jadwal-seleksi.store', $beasiswa) }}"
          class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
        @csrf
        @if ($edit)
            @method('PUT')
        @endif

        <h3 class="text-lg font-bold text-gray-900">{{ $edit ? 'Ubah Tahapan: ' . $edit->nama : 'Tambah Tahapan' }}</h3>

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                @foreach ($errors->all() as $pesan)
                    <p>{{ $pesan }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <label class="text-sm font-medium text-gray-700">Urutan
                <input type="number" name="urutan" min="1" value="{{ $isi('urutan', $tahapan->max('urutan') + 1) }}" class="{{ $input }} mt-1" required>
            </label>
            <label class="text-sm font-medium text-gray-700 sm:col-span-3">Nama Tahapan
                <input type="text" name="nama" value="{{ $isi('nama') }}" placeholder="Contoh: Wawancara" class="{{ $input }} mt-1" required>
            </label>
            <label class="text-sm font-medium text-gray-700">Tanggal Mulai
                <input type="date" name="tanggal_mulai" value="{{ $tanggal('tanggal_mulai') }}" class="{{ $input }} mt-1" required>
            </label>
            <label class="text-sm font-medium text-gray-700">Tanggal Selesai <span class="text-gray-400">(opsional)</span>
                <input type="date" name="tanggal_selesai" value="{{ $tanggal('tanggal_selesai') }}" class="{{ $input }} mt-1">
            </label>
            <label class="text-sm font-medium text-gray-700">Jam Mulai <span class="text-gray-400">(WIB)</span>
                <input type="time" name="waktu_mulai" value="{{ $jam('waktu_mulai') }}" class="{{ $input }} mt-1">
            </label>
            <label class="text-sm font-medium text-gray-700">Jam Selesai <span class="text-gray-400">(WIB)</span>
                <input type="time" name="waktu_selesai" value="{{ $jam('waktu_selesai') }}" class="{{ $input }} mt-1">
            </label>
            <label class="text-sm font-medium text-gray-700 sm:col-span-4">Keterangan Singkat <span class="text-gray-400">(opsional)</span>
                <input type="text" name="keterangan" value="{{ $isi('keterangan') }}" placeholder="Contoh: Verifikasi daring, Sesuai undangan" class="{{ $input }} mt-1">
            </label>
            <label class="text-sm font-medium text-gray-700 sm:col-span-4">Deskripsi <span class="text-gray-400">(opsional)</span>
                <textarea name="deskripsi" rows="2" class="{{ $input }} mt-1">{{ $isi('deskripsi') }}</textarea>
            </label>
        </div>

        <div class="flex justify-end gap-2">
            @if ($edit)
                <a href="{{ route('admin.jadwal-seleksi.index', $beasiswa) }}" class="px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600 hover:bg-gray-50">Batal Ubah</a>
            @endif
            <button type="submit" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">
                {{ $edit ? 'Simpan Perubahan' : 'Tambah Tahapan' }}
            </button>
        </div>
    </form>
</div>
@endsection
