<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password'    => ['nullable', 'string', 'min:6'],
            'avatar_url'  => ['nullable', 'string', 'max:255'],
            'theme'       => ['nullable', 'string', 'max:255'],
            'theme_color' => ['nullable', 'string', 'max:255'],

            'roles'       => ['nullable', 'array'],
            'roles.*'     => ['string', 'exists:roles,name'],
        ];
    }
}
