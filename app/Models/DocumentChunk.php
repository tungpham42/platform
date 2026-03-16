<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentChunk extends Model
{
    protected $fillable = ['knowledge_base_id', 'content', 'embedding'];

    // Note: If using PostgreSQL pgvector, you might use a specialized trait or cast
}
