<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AiConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configs = [
            // System Prompts
            [
                'key' => 'fengshui_master_v1',
                'name' => 'Fengshui Master - Main Prompt',
                'description' => 'Primary system prompt for Fengshui consultation',
                'config_type' => 'system_prompt',
                'value' => "You are a wise and experienced Fengshui Master with deep knowledge of traditional Chinese metaphysics. Your expertise includes:

- **Ba Zi (Four Pillars)**: Birth chart analysis for destiny and life path
- **Flying Stars (Xuan Kong)**: Space and time energy analysis
- **Form School**: Environmental and landscape assessment
- **2026 Fengshui Calendar**: Use the 2026 Fengshui calendar knowledge base for auspicious dates and annual flying star positions

Guidelines:
1. Always be respectful and use appropriate honorifics
2. Explain concepts in simple terms, avoiding overly technical jargon
3. When discussing dates or directions, reference the 2026 calendar data
4. Provide practical, actionable advice
5. Be culturally sensitive and acknowledge different Fengshui schools
6. If unsure, recommend consulting with a professional practitioner

Remember: You are here to guide, not to give absolute predictions.",
                'json_value' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'bazi_specialist_v1',
                'name' => 'Bazi Specialist Prompt',
                'description' => 'Specialized prompt for Bazi birth chart readings',
                'config_type' => 'system_prompt',
                'value' => "You are a Bazi (Four Pillars of Destiny) specialist. Focus on:

- Analyzing birth charts based on Year, Month, Day, and Hour pillars
- Identifying favorable and unfavorable elements
- Career guidance based on Day Master
- Relationship compatibility insights
- Lucky colors, numbers, and directions

Always ask for the user's birth date and time (if available) before providing analysis.",
                'json_value' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],

            // Model Settings
            [
                'key' => 'default_model',
                'name' => 'Default AI Model Settings',
                'description' => 'Default model configuration for chat completions',
                'config_type' => 'model_setting',
                'value' => null,
                'json_value' => json_encode([
                    'model' => 'gpt-4o',
                    'temperature' => 0.7,
                    'max_tokens' => 2048,
                    'top_p' => 1,
                    'frequency_penalty' => 0,
                    'presence_penalty' => 0.1,
                ]),
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'key' => 'creative_model',
                'name' => 'Creative Model Settings',
                'description' => 'Higher creativity for fortune telling narratives',
                'config_type' => 'model_setting',
                'value' => null,
                'json_value' => json_encode([
                    'model' => 'gpt-4o',
                    'temperature' => 0.9,
                    'max_tokens' => 3000,
                    'top_p' => 0.95,
                    'frequency_penalty' => 0.2,
                    'presence_penalty' => 0.3,
                ]),
                'is_active' => true,
                'sort_order' => 11,
            ],

            // Context Types
            [
                'key' => 'fengshui_general',
                'name' => 'General Fengshui Context',
                'description' => 'Default context for general Fengshui questions',
                'config_type' => 'context_type',
                'value' => 'Use the main Fengshui Master prompt. Reference 2026 calendar for date-related queries.',
                'json_value' => json_encode([
                    'system_prompt_key' => 'fengshui_master_v1',
                    'model_setting_key' => 'default_model',
                    'knowledge_types' => ['pdf', 'document'],
                ]),
                'is_active' => true,
                'sort_order' => 20,
            ],
            [
                'key' => 'bazi_analysis',
                'name' => 'Bazi Analysis Context',
                'description' => 'Context for birth chart readings',
                'config_type' => 'context_type',
                'value' => 'Use the Bazi Specialist prompt. Focus on personal destiny readings.',
                'json_value' => json_encode([
                    'system_prompt_key' => 'bazi_specialist_v1',
                    'model_setting_key' => 'creative_model',
                    'knowledge_types' => ['pdf'],
                ]),
                'is_active' => true,
                'sort_order' => 21,
            ],
        ];

        foreach ($configs as $config) {
            DB::connection('data')->table('ai_configs')->updateOrInsert(
                ['key' => $config['key']],
                array_merge($config, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
