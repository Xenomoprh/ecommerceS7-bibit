<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Helpers\SecurityHelper;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:1000|max:999999999',
            'stock' => 'required|integer|min:0|max:999999',
            'category_id' => 'required|exists:categories,id',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,webp|max:5120',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk harus diisi',
            'name.unique' => 'Nama produk sudah terdaftar',
            'name.max' => 'Nama produk maksimal 255 karakter',
            'description.required' => 'Deskripsi produk harus diisi',
            'description.max' => 'Deskripsi maksimal 2000 karakter',
            'price.required' => 'Harga produk harus diisi',
            'price.numeric' => 'Harga harus berupa angka',
            'price.min' => 'Harga minimum Rp 1.000',
            'price.max' => 'Harga maksimal Rp 999.999.999',
            'stock.required' => 'Stok produk harus diisi',
            'stock.integer' => 'Stok harus berupa angka bulat',
            'stock.min' => 'Stok minimal 0',
            'category_id.required' => 'Kategori harus dipilih',
            'category_id.exists' => 'Kategori tidak ditemukan',
            'images.array' => 'Gambar harus berupa array',
            'images.max' => 'Maksimal 5 gambar per produk',
            'images.*.image' => 'Setiap file harus berupa gambar',
            'images.*.mimes' => 'Format gambar harus: jpeg, png, atau webp',
            'images.*.max' => 'Ukuran gambar maksimal 5MB',
        ];
    }

    /**
     * Sanitize input sebelum validation
     */
    public function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->name ? SecurityHelper::sanitizeText($this->name) : $this->name,
            'description' => $this->description ? SecurityHelper::sanitizeHtml($this->description) : $this->description,
        ]);
    }

    /**
     * Configure validator - fix the unique rule with current product ID
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $productId = $this->route('id') ?? 0;
            
            // Check if name is unique excluding current product
            if ($this->name && $productId) {
                $exists = \DB::table('products')
                    ->where('name', $this->name)
                    ->where('id', '!=', $productId)
                    ->exists();
                
                if ($exists) {
                    $validator->errors()->add('name', 'Nama produk sudah terdaftar');
                }
            }
        });
    }

    /**
     * Sanitize input setelah validation
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        if (is_array($validated)) {
            return $this->sanitizeArray($validated);
        }

        return $validated;
    }

    /**
     * Sanitize array values
     */
    private function sanitizeArray($array): array
    {
        return collect($array)->map(function ($value) {
            if (is_string($value)) {
                return SecurityHelper::sanitizeText($value);
            }
            return $value;
        })->all();
    }
}
