<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_available' => $this->boolean('is_available'),
        ]);
    }

    public function rules(): array
    {
        $menu = $this->route('menu');

        return [
            'category_id' => [
                'required',
                'integer',
                'exists:menu_categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('menus', 'name')
                    ->where(fn ($query) => $query->where(
                        'category_id',
                        $this->input('category_id')
                    ))
                    ->ignore($menu),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'category_id.exists' => 'Kategori menu tidak ditemukan.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.unique' => 'Nama menu sudah digunakan dalam kategori ini.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}