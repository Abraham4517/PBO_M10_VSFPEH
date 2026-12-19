<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipmentRequest extends FormRequest {
    public function authorize(): bool {
        return true;
    }

    protected function prepareForValidation(): void {
        if ($this->has('code')) {
            $this->merge([
                'code' => strtoupper(trim((string) $this->input('code'))),
            ]);
        }
    }

    public function rules(): array {
        $equipment = $this->route('equipment');
        $equipmentId = is_object($equipment) ? $equipment->id : $equipment;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipments', 'code')->ignore($equipmentId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', 'in:baik,perlu servis,rusak'],
        ];
    }

    public function messages(): array {
        return [
            'category_id.required' => 'Kategori peralatan wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan di database.',
            'code.required' => 'Kode alat wajib diisi.',
            'code.unique' => 'Kode alat sudah digunakan peralatan lain.',
            'name.required' => 'Nama peralatan wajib diisi.',
            'condition.in' => 'Kondisi harus bernilai baik, perlu servis, atau rusak.',
        ];
    }
}

?>