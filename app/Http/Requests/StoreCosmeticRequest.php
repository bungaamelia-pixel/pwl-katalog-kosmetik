<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCosmeticRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Dipakai untuk POST dan PUT (semua field wajib)
    public function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:100'],
            'brand' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'image' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Nama kosmetik wajib diisi.',
            'brand.required' => 'Brand wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric'  => 'Harga harus berupa angka.',
            'price.min'      => 'Harga tidak boleh negatif.',
        ];
    }
}
