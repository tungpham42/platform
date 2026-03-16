<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Chatbot extends Model
{
    protected $fillable = [
        'name', 'user_id', 'api_key', 'provider', 'model_name', 'temperature', 'max_tokens',
        'persona', 'task', 'context', 'format',
        'title', 'placeholder_text', 'button_text', 'primary_color', 'background_color',
        'allowed_domains'
    ];

    protected $casts = [
        'allowed_domains' => 'array',
        'temperature' => 'float',
        // This automatically handles Encryption/Decryption
        'provider_api_key' => 'encrypted',
    ];

    // Auto-generate API Key on creation
    protected static function booted()
    {
        static::creating(function ($chatbot) {
            $chatbot->api_key = 'bot_' . Str::random(40);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function knowledgeBases(): HasMany
    {
        return $this->hasMany(KnowledgeBase::class);
    }
}
