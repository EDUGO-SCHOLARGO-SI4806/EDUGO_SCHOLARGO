<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_valid'        => ['required', 'boolean'],
            'validation_note' => ['required_if:is_valid,0', 'nullable', 'string', 'max:500'],
            'document_id'     => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'is_valid.required'           => 'Status keabsahan dokumen wajib dipilih.',
            'is_valid.boolean'            => 'Status keabsahan dokumen harus bernilai valid atau tidak valid.',
            'validation_note.required_if' => 'Catatan penolakan wajib diisi jika dokumen ditandai tidak valid.',
            'validation_note.string'      => 'Catatan verifikasi harus berupa teks.',
            'validation_note.max'         => 'Catatan verifikasi maksimal 500 karakter.',
        ];
    }
}
