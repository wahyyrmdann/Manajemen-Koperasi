<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Kode barang selalu disimpan huruf besar agar konsisten (BRG-001).
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $this->merge(['code' => strtoupper(trim($this->input('code')))]);
        }
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:64', 'regex:/^[A-Z0-9][A-Z0-9._\-\/]*$/', 'unique:products,code'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:20'],
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'kode barang',
            'name' => 'nama barang',
            'unit' => 'satuan',
        ];
    }

    public function messages(): array
    {
        return [
            'required'   => ':Attribute wajib diisi.',
            'max'        => ':Attribute maksimal :max karakter.',
            'code.regex' => 'Kode barang hanya boleh berisi huruf, angka, titik, garis bawah, strip, atau garis miring.',
            'code.unique' => 'Kode barang ini sudah dipakai barang lain.',
        ];
    }
}
