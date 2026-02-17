<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiConfig extends Model
{
    protected $connection = 'data';
    protected $table = 'ai_configs';

    protected $fillable = [
        'key',
        'name',
        'description',
        'config_type',
        'value',
        'json_value',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'json_value' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $guarded = ['id'];

    const CONFIG_TYPES = [
        'system_prompt' => 'System Prompt',
        'model_setting' => 'Model Setting',
        'context_type' => 'Context Type',
    ];
}
