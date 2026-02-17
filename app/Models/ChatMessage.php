<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    protected $connection = 'data';
    protected $table = 'chat_messages';

    public $timestamps = false;

    protected $casts = [
        'is_trial_message' => 'boolean',
        'is_billable' => 'boolean',
        'tokens_input' => 'integer',
        'tokens_output' => 'integer',
        'meta' => 'array',
        'created_at' => 'datetime',
    ];

    protected $guarded = ['id'];

    public function session(): BelongsTo
    {
        return $this->belongsTo(ChatSession::class, 'session_id', 'id');
    }

    public function getTotalTokensAttribute(): int
    {
        return ($this->tokens_input ?? 0) + ($this->tokens_output ?? 0);
    }
}
