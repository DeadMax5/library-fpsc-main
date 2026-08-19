<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_preview_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('session_token')->unique();
            $table->decimal('preview_percent', 5, 2)->default(5.00);
            $table->integer('preview_pages_count');
            $table->json('preview_pages_json')->nullable(); // Stores [1, 5, 10]
            $table->dateTime('generated_at');
            $table->dateTime('expires_at');
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
        });

        Schema::create('book_preview_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('preview_session_id')->constrained('book_preview_sessions')->onDelete('cascade');
            $table->integer('page_number');
            $table->unique(['preview_session_id', 'page_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_preview_pages');
        Schema::dropIfExists('book_preview_sessions');
    }
};
