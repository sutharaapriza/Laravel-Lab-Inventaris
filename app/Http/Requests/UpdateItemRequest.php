<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('item_code')) {
            $this->merge([
                'item_code' => strtoupper(trim((string) $this->input('item_code'))),
            ]);
        }

        if ($this->has('serial_number') && trim((string) $this->input('serial_number')) === '') {
            $this->merge(['serial_number' => null]);
        }
    }

    public function rules(): array
    {
        /** @var Item|null $item */
        $item = $this->route('item');
        $itemId = $item?->id;

        return [
            'item_code' => ['required', 'string', 'max:40', Rule::unique('items', 'item_code')->ignore($itemId)],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) use ($item) {
                    $query->where('is_active', true);
                    if ($item) {
                        $query->orWhere('id', $item->category_id);
                    }
                }),
            ],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100', Rule::unique('items', 'serial_number')->ignore($itemId)],
            'acquisition_date' => ['nullable', 'date'],
            'acquisition_source' => ['nullable', 'string', 'max:150'],
            'acquisition_cost' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['required', Rule::in(array_keys(Item::conditionOptions()))],
            'operational_status' => ['required', Rule::in(array_keys(Item::operationalStatusOptions()))],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'item_code.required' => 'Kode inventaris wajib diisi.',
            'item_code.unique' => 'Kode inventaris sudah digunakan oleh barang lain.',
            'name.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid atau nonaktif.',
            'serial_number.unique' => 'Nomor seri sudah terdaftar pada barang lain.',
            'condition.required' => 'Kondisi barang wajib dipilih.',
            'operational_status.required' => 'Status operasional wajib dipilih.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG atau PNG.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'acquisition_cost.numeric' => 'Nilai perolehan harus berupa angka.',
            'acquisition_cost.min' => 'Nilai perolehan tidak boleh negatif.',
        ];
    }
}
