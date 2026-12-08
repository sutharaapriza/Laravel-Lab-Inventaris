<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMutationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', Rule::exists('items', 'id')],
            'to_location_id' => [
                'required',
                'integer',
                Rule::exists('locations', 'id')->where('is_active', true),
            ],
            'mutation_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang yang dipilih tidak ditemukan.',
            'to_location_id.required' => 'Lokasi tujuan wajib dipilih.',
            'to_location_id.exists' => 'Lokasi tujuan tidak valid atau berstatus nonaktif.',
            'mutation_date.required' => 'Tanggal mutasi wajib diisi.',
            'mutation_date.date' => 'Format tanggal mutasi tidak valid.',
            'reason.required' => 'Alasan mutasi wajib diisi.',
            'reason.max' => 'Alasan mutasi maksimal 255 karakter.',
        ];
    }
}
