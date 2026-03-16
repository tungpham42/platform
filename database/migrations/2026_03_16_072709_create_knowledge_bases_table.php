<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_bases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chatbot_id')->constrained()->cascadeOnDelete();

            $table->string('title'); // e.g., "Company Handbook" or "Q1 Sales Data"
            $table->enum('source_type', ['docx', 'xlsx', 'pptx', 'txt', 'gdrive']);

            // Only one of these will be populated depending on the source_type
            $table->string('file_path')->nullable(); // Path in local storage/S3
            $table->string('gdrive_url')->nullable();

            // Processing state for the background queue
            $table->enum('status', ['pending', 'processing', 'active', 'failed'])->default('pending');
            $table->text('error_message')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_bases');
    }
};
