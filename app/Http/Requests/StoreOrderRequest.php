<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Helpers\SecurityHelper;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'address.required' => 'Alamat pengiriman harus diisi',
            'address.max' => 'Alamat maksimal 500 karakter',
            'phone.required' => 'Nomor telepon harus diisi',
            'phone.max' => 'Nomor telepon maksimal 20 karakter',
        ];
    }

    /**
     * Sanitize input sebelum validation
     */
    public function prepareForValidation(): void
    {
        // Validate phone format
        $phone = $this->phone ?? '';

        if ($phone && !SecurityHelper::validatePhone($phone)) {
            $this->validator->errors()->add('phone', 'Format nomor telepon tidak valid');
        }

        $this->merge([
            'address' => SecurityHelper::sanitizeText($this->address),
            'phone' => SecurityHelper::sanitizeText($phone),
        ]);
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
