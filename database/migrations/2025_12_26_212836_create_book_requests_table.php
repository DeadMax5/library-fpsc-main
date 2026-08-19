<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('book_requests')) {
            Schema::table('book_requests', function (Blueprint $table) {
                // Add columns if they don't exist
                if (!Schema::hasColumn('book_requests', 'user_id')) {
                    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                    $table->foreignId('book_id')->constrained()->cascadeOnDelete();
                    $table->enum('type', ['DOWNLOAD', 'PRINT']);
                    $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
                    $table->text('admin_note')->nullable();
                    $table->text('user_note')->nullable();
                }
            });
        } else {
            // Fallback if table doesn't exist for some reason
            Schema::create('book_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('book_id')->constrained()->cascadeOnDelete();
                $table->enum('type', ['DOWNLOAD', 'PRINT']);
                $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
                $table->text('admin_note')->nullable();
                $table->text('user_note')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We can just drop the table on rollback or drop columns
        Schema::dropIfExists('book_requests');
    }
};
