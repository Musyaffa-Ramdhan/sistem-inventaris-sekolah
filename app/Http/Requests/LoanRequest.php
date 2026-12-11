<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class LoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'item_id' => [
                'required',
                'integer',
                Rule::exists('items', 'id')->whereNull('deleted_at'),
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'loan_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:loan_date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $item = Item::find($this->integer('item_id'));

            if ($item && $this->integer('quantity') > $item->stock) {
                $validator->errors()->add(
                    'quantity',
                    'Jumlah pinjam melebihi stok tersedia ('.$item->stock.').'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Peminjam wajib dipilih.',
            'user_id.exists' => 'Peminjam yang dipilih tidak tersedia.',
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang yang dipilih tidak tersedia.',
            'quantity.required' => 'Jumlah pinjam wajib diisi.',
            'quantity.integer' => 'Jumlah pinjam harus berupa angka bulat.',
            'quantity.min' => 'Jumlah pinjam minimal 1.',
            'quantity.max' => 'Jumlah pinjam terlalu besar.',
            'loan_date.required' => 'Tanggal pinjam wajib diisi.',
            'loan_date.date' => 'Tanggal pinjam tidak valid.',
            'due_date.required' => 'Jatuh tempo wajib diisi.',
            'due_date.date' => 'Jatuh tempo tidak valid.',
            'due_date.after_or_equal' => 'Jatuh tempo tidak boleh lebih awal dari tanggal pinjam.',
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'peminjam',
            'item_id' => 'barang',
            'quantity' => 'jumlah pinjam',
            'loan_date' => 'tanggal pinjam',
            'due_date' => 'jatuh tempo',
        ];
    }
}
