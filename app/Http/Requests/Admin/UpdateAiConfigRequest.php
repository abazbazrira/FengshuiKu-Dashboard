<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAiConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $aiConfig = $this->route('ai_config');

        return [
            'key' => ['required', 'string', 'max:100', Rule::unique('data.ai_configs', 'key')->ignore($aiConfig->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'config_type' => ['required', 'string', Rule::in(array_keys(\App\Models\AiConfig::CONFIG_TYPES))],
            'value' => ['nullable', 'string'],
            'json_value' => ['nullable', 'json'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ];
    }
}
