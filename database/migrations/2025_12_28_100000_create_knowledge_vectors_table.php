<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create Gemini Table (768 dimensions)
        Schema::connection('supabase')->create('knowledge_vectors_gemini', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('knowledge_id')->unique();
            $table->string('title');
            $table->string('type', 50);
            $table->text('content')->nullable();
            $table->string('file_url')->nullable();
            $table->string('file_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('knowledge_id');
            $table->index('is_active');
        });

        // Add vector column for Gemini
        DB::connection('supabase')->statement('ALTER TABLE knowledge_vectors_gemini ADD COLUMN embedding vector(768)');
        DB::connection('supabase')->statement('CREATE INDEX knowledge_vectors_gemini_embedding_idx ON knowledge_vectors_gemini USING hnsw (embedding vector_cosine_ops)');

        // 2. Create OpenAI Table (1536 dimensions)
        Schema::connection('supabase')->create('knowledge_vectors_openai', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('knowledge_id')->unique();
            $table->string('title');
            $table->string('type', 50);
            $table->text('content')->nullable();
            $table->string('file_url')->nullable();
            $table->string('file_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('knowledge_id');
            $table->index('is_active');
        });

        // Add vector column for OpenAI
        DB::connection('supabase')->statement('ALTER TABLE knowledge_vectors_openai ADD COLUMN embedding vector(1536)');
        DB::connection('supabase')->statement('CREATE INDEX knowledge_vectors_openai_embedding_idx ON knowledge_vectors_openai USING hnsw (embedding vector_cosine_ops)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('supabase')->dropIfExists('knowledge_vectors_gemini');
        Schema::connection('supabase')->dropIfExists('knowledge_vectors_openai');
    }
};
