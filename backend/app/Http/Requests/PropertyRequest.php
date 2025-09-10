<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PropertyRequest extends FormRequest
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
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'description' => 'required|string',
            'city' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // For update requests, make unique_number not required as it's auto-generated
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            // For updates, we might want to make some fields optional
        }

        return $rules;
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'name.required' => 'İlan adı zorunludur.',
            'category_id.required' => 'Kategori seçimi zorunludur.',
            'category_id.exists' => 'Seçilen kategori geçerli değil.',
            'subcategory_id.exists' => 'Seçilen alt kategori geçerli değil.',
            'description.required' => 'İlan açıklaması zorunludur.',
            'city.required' => 'İl bilgisi zorunludur.',
            'district.required' => 'İlçe bilgisi zorunludur.',
            'image.image' => 'Yüklenen dosya bir resim olmalıdır.',
            'image.mimes' => 'Resim jpeg, png, jpg veya gif formatında olmalıdır.',
            'image.max' => 'Resim boyutu maksimum 2MB olmalıdır.',
        ];
    }
}
