<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'firebase_uid' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'max:255'],
            'full_name' => ['nullable', 'string', 'max:255'],
            'avatar_url' => ['nullable', 'string'],
            'auth_provider' => ['required', 'string', 'max:255'],
            'trial_message_limit' => ['required', 'numeric'],
            'trial_message_used' => ['required', 'numeric'],
            'trial_ended_at' => ['nullable', 'string', 'max:255'],
            'is_premium' => ['required', 'boolean'],
            'last_login_at' => ['nullable', 'string', 'max:255'],
        ];
    }
}
