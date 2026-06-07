<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    // Siapa yang boleh submit form ini?
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_admin;
    }

    // Aturan validasi untuk setiap field form
    public function rules(): array
    {
        return [
            'name'              => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',

            // lt:price = must be Less Than 'price'
            'discount_price'    => 'nullable|numeric|min:0|lt:price',

            'stock'             => 'required|integer|min:0',
            'weight'            => 'nullable|numeric|min:0',

            // 'sometimes' = hanya divalidasi kalau ada di request (checkbox)
            'is_active'         => 'sometimes|boolean',
            'is_featured'       => 'sometimes|boolean',

            // Gambar: opsional, harus file gambar, maks 2MB
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    // Pesan error dalam Bahasa Indonesia
    public function messages(): array
    {
        return [
            'name.required'        => 'Nama produk wajib diisi.',
            'name.max'             => 'Nama produk maksimal 255 karakter.',
            'category_id.required' => 'Silakan pilih kategori produk.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'price.required'       => 'Harga produk wajib diisi.',
            'price.numeric'        => 'Harga harus berupa angka.',
            'price.min'            => 'Harga tidak boleh negatif.',
            'discount_price.lt'    => 'Harga diskon harus lebih kecil dari harga normal.',
            'stock.required'       => 'Jumlah stok wajib diisi.',
            'stock.integer'        => 'Stok harus berupa angka bulat.',
            'stock.min'            => 'Stok tidak boleh negatif.',
            'image.image'          => 'File yang diupload harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max'            => 'Ukuran gambar maksimal 2MB (2048 KB).',
        ];
    }
}