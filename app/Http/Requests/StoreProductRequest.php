<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'product_name'    => ['required', 'string', 'max:150'],
            'category_id'     => ['required', 'exists:categories,category_id'],
            'location_id'     => ['required', 'exists:merchant_locations,location_id'],
            'description'     => ['nullable', 'string', 'max:1000'],
            'photo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
            'normal_price'    => ['required', 'numeric', 'gt:0'],
            'discount_price'  => ['required', 'numeric', 'min:0', 'lte:normal_price'],
            'stock'           => ['required', 'integer', 'min:0'],
            'pickup_deadline' => ['required', 'date', 'after:now'],
            'status'          => ['required', 'in:aktif,nonaktif'],
        ];
    }
}
