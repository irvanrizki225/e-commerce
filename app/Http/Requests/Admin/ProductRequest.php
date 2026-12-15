<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin ?? false;
    }

    protected function prepareForValidation(): void
    {
        // Harga boleh diketik dengan titik ribuan: 1.450.000 -> 1450000
        $this->merge([
            'price' => $this->digits('price'),
            'old_price' => $this->digits('old_price'),
        ]);
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('products', 'slug')->ignore($product)],
            'sku' => ['nullable', 'string', 'max:40', Rule::unique('products', 'sku')->ignore($product)],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0'],
            'old_price' => ['nullable', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'sold' => ['nullable', 'integer', 'min:0'],
            'specs_text' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $oldPrice = (int) $this->input('old_price', 0);
            if ($oldPrice > 0 && $oldPrice < (int) $this->input('price', 0)) {
                $validator->errors()->add('old_price', 'Harga coret harus lebih besar dari harga jual (atau kosongkan).');
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Pilih kategori produk.',
            'price.required' => 'Harga jual wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'image.image' => 'File gambar tidak valid.',
            'image.max' => 'Ukuran gambar maksimal 4 MB.',
        ];
    }

    private function digits(string $key): ?int
    {
        $value = preg_replace('/\D/', '', (string) $this->input($key, ''));

        return $value === '' ? null : (int) $value;
    }
}
