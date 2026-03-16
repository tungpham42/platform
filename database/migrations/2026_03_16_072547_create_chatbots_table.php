<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Core Identity
            $table->string('name');
            $table->string('api_key')->unique(); // Platform/Widget key

            // LLM Configuration
            $table->string('provider')->default('groq');
            $table->string('model_name')->default('openai/gpt-oss-120b');

            // NEW: The customer's provider-specific key (e.g., their Groq API Key)
            $table->text('provider_api_key')->nullable();

            $table->decimal('temperature', 3, 2)->default(0.70);
            $table->integer('max_tokens')->default(4096);

            // Prompt Engineering (Agent Setup)
            $table->text('persona')->nullable();
            $table->text('task')->nullable();
            $table->text('context')->nullable();
            $table->text('format')->nullable();

            // Widget Appearance
            $table->string('title')->default('Chat Support');
            $table->string('placeholder_text')->default('Type your message here...');
            $table->string('button_text')->default('Send');
            $table->string('primary_color')->default('#3b82f6');
            $table->string('background_color')->default('#ffffff');

            // Security
            $table->json('allowed_domains')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbots');
    }
};
