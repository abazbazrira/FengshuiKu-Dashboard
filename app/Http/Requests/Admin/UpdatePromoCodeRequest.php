<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePromoCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'discount_type' => ['required', 'string', 'max:255'],
            'discount_value' => ['required', 'numeric'],
            'max_discount' => ['nullable', 'numeric'],
            'min_subtotal' => ['nullable', 'numeric'],
            'is_active' => ['required', 'boolean'],
            'start_at' => ['nullable', 'string', 'max:255'],
            'end_at' => ['nullable', 'string', 'max:255'],
            'usage_limit_total' => ['nullable', 'numeric'],
            'usage_limit_per_user' => ['nullable', 'numeric'],
            'applicable_plan_ids' => ['nullable', 'string', 'max:255'],
        ];
    }
}
