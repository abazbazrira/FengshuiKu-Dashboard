<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'    => ['nullable', 'string', 'min:6'],
            'avatar_url'  => ['nullable', 'string', 'max:255'],
            'theme'       => ['nullable', 'string', 'max:255'],
            'theme_color' => ['nullable', 'string', 'max:255'],

            'roles'       => ['nullable', 'array'],
            'roles.*'     => ['string', 'exists:roles,name'],
        ];
    }
}
