<?php

namespace App\Http\Requests;

use App\Enums\ApplicationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->status_note)) {
            $trimmed = trim($this->status_note);
            $this->merge([
                'status_note' => $trimmed === '' ? null : $trimmed,
            ]);
        }
    }

    public function rules(): array
    {
        $allowedValues = array_map(
            fn (ApplicationStatus $status): string => $status->value,
            ApplicationStatus::selectableByOrganizer()
        );

        return [
            'status'      => ['required', Rule::in($allowedValues)],
            'status_note' => [
                'required_if:status,' . ApplicationStatus::Failed->value,
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required'         => 'Status tujuan seleksi wajib dipilih.',
            'status.in'               => 'Status tujuan seleksi yang dipilih tidak valid.',
            'status_note.required_if' => 'Catatan alasan wajib diisi jika status diubah menjadi Tidak Lolos.',
            'status_note.string'      => 'Catatan seleksi harus berupa teks.',
            'status_note.max'         => 'Catatan seleksi maksimal 500 karakter.',
        ];
    }
}
