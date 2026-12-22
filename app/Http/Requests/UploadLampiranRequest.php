<?php

namespace App\Http\Requests;

use App\Models\Fr09Pendaftaran as Pendaftaran;
use Illuminate\Foundation\Http\FormRequest;

/**
 * FR-09 / PBI #26 - Validasi lampiran prestasi.
 * Aturan file sama dengan dokumen wajib: PDF/JPG, maksimal 2 MB.
 */
class UploadLampiranRequest extends FormRequest
{
    public function authorize(): bool
    {
        $pendaftaran = $this->route('pendaftaran');

        return $pendaftaran instanceof Pendaftaran
            && $this->user() !== null
            && $this->user()->can('kelolaDokumen', $pendaftaran);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $format = implode(',', UploadDokumenRequest::FORMAT_DIIZINKAN);

        return [
            'judul' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'lampiran' => [
                'bail',
                'required',
                'file',
                'mimes:'.$format,
                'extensions:'.$format,
                'max:'.UploadDokumenRequest::UKURAN_MAKS_KB,
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul lampiran wajib diisi, misalnya "Juara 1 Lomba Karya Tulis 2025".',
            'judul.max' => 'Judul lampiran maksimal 150 karakter.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
            'lampiran.required' => 'Silakan pilih file lampiran terlebih dahulu.',
            'lampiran.file' => 'File gagal diunggah. Ukuran file maksimal 2 MB, silakan coba lagi.',
            'lampiran.uploaded' => 'File gagal diunggah. Ukuran file maksimal 2 MB, silakan pilih file yang lebih kecil.',
            'lampiran.mimes' => 'Format file harus PDF atau JPG.',
            'lampiran.extensions' => 'Format file harus PDF atau JPG.',
            'lampiran.max' => 'Ukuran file maksimal 2 MB. File yang kamu pilih terlalu besar.',
        ];
    }
}
