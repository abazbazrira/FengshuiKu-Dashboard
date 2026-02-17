<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriptionPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price_amount' => ['required', 'numeric'],
            'billing_period' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'numeric'],
            'message_quota' => ['nullable', 'numeric'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'numeric'],
        ];
    }
}
