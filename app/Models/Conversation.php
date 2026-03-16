<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    public function messages(): HasMany {
        return $this->hasMany(Message::class);
    }

    public function chatbot(): BelongsTo {
        return $this->belongsTo(Chatbot::class);
    }
}
