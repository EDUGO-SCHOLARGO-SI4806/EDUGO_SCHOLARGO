<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScholarshipRequest extends FormRequest
{
    private const LEGACY_FIELD_ALIASES = [
        'name' => 'nama',
        'organizer_name' => 'penyelenggara',
        'description' => 'deskripsi',
        'level' => 'jenjang',
        'end_date' => 'tanggal_tutup',
        'start_date' => 'tanggal_buka',
        'amount' => 'nominal',
        'quota' => 'kuota',
        'category' => 'kategori',
        'source_url' => 'link_sumber',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = $this->legacyFieldValues();
        $category = $merge['kategori'] ?? $this->input('kategori');
        $fundingType = $this->fundingTypeForCategory($category);

        if ($fundingType !== null) {
            $merge['jenis_pendanaan'] = $fundingType;
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    private function legacyFieldValues(): array
    {
        $values = [];

        foreach (self::LEGACY_FIELD_ALIASES as $legacyField => $currentField) {
            if ($this->filled($legacyField) && ! $this->filled($currentField)) {
                $values[$currentField] = $this->input($legacyField);
            }
        }

        return $values;
    }

    private function fundingTypeForCategory(mixed $category): ?string
    {
        if (! is_string($category)) {
            return null;
        }

        return match (strtolower(trim($category))) {
            'full scholarship' => 'Pendanaan Penuh',
            'partial scholarship' => 'Pendanaan Parsial',
            default => null,
        };
    }

    public function rules(): array
    {
        return [
            'nama'            => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:255',
            'deskripsi'       => 'required|string',
            'jenjang'         => 'required|in:D3,D4,S1,S2,S3',
            'kategori'        => 'nullable|string|max:100',
            'lokasi'          => 'nullable|string|max:255',
            'jenis_pendanaan' => 'nullable|string|max:100',
            'nominal'         => 'nullable|integer|min:0',
            'kuota'           => 'nullable|integer|min:1',
            'tanggal_buka'    => 'nullable|date',
            'tanggal_tutup'   => 'nullable|date|after_or_equal:tanggal_buka',
            'link_sumber'     => 'nullable|url',
            'poster'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'hapus_poster'    => 'nullable|boolean',
            'status'          => 'required|in:draft,published',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'                 => 'Nama beasiswa wajib diisi.',
            'penyelenggara.required'        => 'Penyelenggara wajib diisi.',
            'deskripsi.required'            => 'Deskripsi wajib diisi.',
            'jenjang.required'              => 'Jenjang wajib dipilih.',
            'jenjang.in'                    => 'Jenjang harus D3, D4, S1, S2, atau S3.',
            'kategori.max'                  => 'Kategori maksimal 100 karakter.',
            'nominal.integer'               => 'Nominal harus berupa angka.',
            'nominal.min'                   => 'Nominal tidak boleh negatif.',
            'kuota.integer'                 => 'Kuota harus berupa angka.',
            'kuota.min'                     => 'Kuota minimal 1.',
            'tanggal_buka.date'             => 'Tanggal mulai harus berupa tanggal yang valid.',
            'tanggal_tutup.date'            => 'Deadline harus berupa tanggal yang valid.',
            'tanggal_tutup.after_or_equal'  => 'Deadline tidak boleh lebih awal dari tanggal mulai.',
            'link_sumber.url'               => 'Link sumber harus berupa URL yang valid.',
            'poster.image'                  => 'Poster harus berupa gambar.',
            'poster.mimes'                  => 'Format poster harus JPEG, PNG, JPG, atau WEBP.',
            'poster.max'                    => 'Ukuran poster maksimal 2 MB.',
            'status.required'               => 'Status wajib dipilih.',
            'status.in'                     => 'Status harus draft atau published.',
        ];
    }
}
