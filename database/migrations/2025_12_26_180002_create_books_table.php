<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            // Metadata
            $table->string('isbn')->nullable();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('author');
            $table->string('publisher')->nullable();
            $table->year('publish_year')->nullable();
            $table->string('language')->default('ar');
            $table->foreignId('category_id')->constrained('categories');
            $table->text('description')->nullable();
            $table->text('keywords')->nullable();

            // Rights & License
            $table->string('rights_owner')->nullable();
            $table->string('license_type')->nullable(); // owned, licensed, public-domain, etc.
            $table->text('license_notes')->nullable();

            // Files
            $table->string('pdf_storage_path'); // Private path
            $table->string('cover_storage_path')->nullable(); // Public path
            $table->string('file_hash_sha256')->nullable();

            // Stats
            $table->integer('total_pages')->default(0);
            $table->bigInteger('file_size_bytes')->default(0);
            $table->boolean('is_active')->default(true);

            // Workflow Status
            $table->enum('publish_status', ['DRAFT', 'IN_REVIEW', 'PUBLISHED', 'REJECTED', 'ARCHIVED'])->default('DRAFT');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamp('published_at')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
