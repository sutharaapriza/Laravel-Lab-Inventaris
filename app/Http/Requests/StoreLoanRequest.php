<?php

namespace App\Http\Requests;

use App\Models\Loan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'borrower_name' => ['required', 'string', 'max:150'],
            'borrower_type' => ['required', Rule::in(array_keys(Loan::borrowerTypeOptions()))],
            'borrower_identifier' => ['nullable', 'string', 'max:60'],
            'borrower_phone' => ['nullable', 'string', 'max:30'],
            'borrower_unit' => ['nullable', 'string', 'max:120'],
            'loan_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'item_ids' => ['required', 'array', 'min:1'],
            'item_ids.*' => ['required', 'integer', 'distinct', Rule::exists('items', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'borrower_name.required' => 'Nama peminjam wajib diisi.',
            'borrower_type.required' => 'Jenis peminjam wajib dipilih.',
            'loan_date.required' => 'Tanggal pinjam wajib diisi.',
            'due_date.required' => 'Tanggal jatuh tempo wajib diisi.',
            'due_date.after_or_equal' => 'Tanggal jatuh tempo tidak boleh lebih awal daripada tanggal pinjam.',
            'item_ids.required' => 'Pilih minimal satu barang yang akan dipinjam.',
            'item_ids.min' => 'Transaksi peminjaman harus memiliki minimal satu barang.',
            'item_ids.*.distinct' => 'Barang yang sama tidak boleh dipilih dua kali dalam satu transaksi.',
            'item_ids.*.exists' => 'Barang yang dipilih tidak ditemukan.',
        ];
    }
}
