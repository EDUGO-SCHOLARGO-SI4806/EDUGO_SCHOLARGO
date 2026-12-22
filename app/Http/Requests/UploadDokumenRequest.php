<?php

namespace App\Http\Requests;

use App\Models\Fr09Pendaftaran as Pendaftaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FR-09 / PBI #25 - Validasi file dokumen persyaratan.
 *
 * Aturan: wajib ada file, format PDF atau JPG, ukuran maksimal 2 MB,
 * dengan pesan error berbahasa Indonesia yang jelas.
 * Dipakai untuk unggah pertama (POST) dan ganti dokumen (PUT).
 */
class UploadDokumenRequest extends FormRequest
{
    /** Batas ukuran file dalam kilobyte (2048 KB = 2 MB). */
    public const UKURAN_MAKS_KB = 2048;

    public const FORMAT_DIIZINKAN = ['pdf', 'jpg', 'jpeg'];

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
        $format = implode(',', self::FORMAT_DIIZINKAN);

        $rules = [
            'dokumen' => [
                'bail',
                'required',
                'file',
                'mimes:'.$format,       // cek isi file sebenarnya
                'extensions:'.$format,  // cek ekstensi nama file
                'max:'.self::UKURAN_MAKS_KB,
            ],
        ];

        // Unggah pertama: jenis dokumen harus milik beasiswa yang didaftar.
        if ($this->isMethod('post')) {
            /** @var Pendaftaran $pendaftaran */
            $pendaftaran = $this->route('pendaftaran');

            $rules['dokumen_persyaratan_id'] = [
                'required',
                'integer',
                Rule::exists('dokumen_persyaratan', 'id')
                    ->where('beasiswa_id', $pendaftaran->beasiswa_id),
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'dokumen.required' => 'Silakan pilih file dokumen terlebih dahulu.',
            'dokumen.file' => 'File gagal diunggah. Ukuran file maksimal 2 MB, silakan coba lagi.',
            // "uploaded" muncul kalau PHP menolak file (biasanya karena terlalu besar).
            'dokumen.uploaded' => 'File gagal diunggah. Ukuran file maksimal 2 MB, silakan pilih file yang lebih kecil.',
            'dokumen.mimes' => 'Format file harus PDF atau JPG.',
            'dokumen.extensions' => 'Format file harus PDF atau JPG.',
            'dokumen.max' => 'Ukuran file maksimal 2 MB. File yang kamu pilih terlalu besar.',
            'dokumen_persyaratan_id.required' => 'Jenis dokumen tidak valid untuk beasiswa ini.',
            'dokumen_persyaratan_id.integer' => 'Jenis dokumen tidak valid untuk beasiswa ini.',
            'dokumen_persyaratan_id.exists' => 'Jenis dokumen tidak valid untuk beasiswa ini.',
        ];
    }
}
