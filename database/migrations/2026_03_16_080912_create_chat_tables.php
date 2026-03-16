<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Groups messages between a unique guest and a chatbot
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chatbot_id')->constrained()->cascadeOnDelete();

            // Unique ID for the guest (stored in their browser cookie)
            $table->string('guest_id')->index();

            // active, ai_only, human_takeover, closed
            $table->string('status')->default('ai_only');

            $table->timestamp('last_message_at')->useCurrent();
            $table->timestamps();
        });

        // Individual chat bubbles
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();

            // guest, bot, or human
            $table->string('sender_type');

            // If sender_type is 'human', this links to the staff member
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
