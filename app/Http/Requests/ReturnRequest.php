<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'notes' => trim((string) $this->input('notes')),
        ]);
    }

    public function rules(): array
    {
        return [
            'returned_at' => ['required', 'date', 'before_or_equal:today'],
            'condition_on_return' => ['required', Rule::in(['baik', 'rusak ringan', 'rusak berat'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'returned_at.required' => 'Tanggal kembali wajib diisi.',
            'returned_at.date' => 'Tanggal kembali tidak valid.',
            'returned_at.before_or_equal' => 'Tanggal kembali tidak boleh melebihi hari ini.',
            'condition_on_return.required' => 'Kondisi saat kembali wajib dipilih.',
            'condition_on_return.in' => 'Kondisi saat kembali tidak valid.',
            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal 1.000 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'returned_at' => 'tanggal kembali',
            'condition_on_return' => 'kondisi saat kembali',
            'notes' => 'catatan',
        ];
    }
}
