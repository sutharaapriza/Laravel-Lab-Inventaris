<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProcessReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'return_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.selected' => ['nullable', 'boolean'],
            'items.*.return_condition' => [
                'nullable',
                'required_if:items.*.selected,1',
                Rule::in(array_keys(Item::conditionOptions())),
            ],
            'items.*.return_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'return_date.required' => 'Tanggal pengembalian wajib diisi.',
            'return_date.date' => 'Format tanggal pengembalian tidak valid.',
            'items.required' => 'Pilih minimal satu barang untuk dikembalikan.',
            'items.*.return_condition.required_if' => 'Kondisi saat dikembalikan wajib dipilih untuk setiap barang yang dicentang.',
            'items.*.return_condition.in' => 'Kondisi pengembalian tidak valid.',
        ];
    }
}
