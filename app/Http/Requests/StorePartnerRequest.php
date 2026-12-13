<?php

namespace App\Http\Requests;

use App\Enums\PartnerType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Tipe mitra (supplier / anggota) ditentukan oleh route, bukan oleh input user.
     */
    public function partnerType(): PartnerType
    {
        $type = PartnerType::tryFrom((string) $this->route('type'));

        abort_if($type === null, 404);

        return $type;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('partners', 'name')->where('type', $this->partnerType()->value),
            ],
            'phone'   => ['nullable', 'string', 'max:32', 'regex:/^[0-9+\-\s()]+$/'],
            'address' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'    => 'nama',
            'phone'   => 'nomor telepon',
            'address' => 'alamat',
        ];
    }

    public function messages(): array
    {
        $label = $this->partnerType() === PartnerType::Supplier ? 'Supplier' : 'Anggota';

        return [
            'required'     => ':Attribute wajib diisi.',
            'max'          => ':Attribute maksimal :max karakter.',
            'name.unique'  => "{$label} dengan nama ini sudah terdaftar.",
            'phone.regex'  => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + - ( ).',
        ];
    }
}
