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
        Schema::table('books', function (Blueprint $table) {
            // 1. Drop existing FK
            $table->dropForeign('books_created_by_foreign');

            // 2. Make column nullable
            $table->unsignedBigInteger('created_by')->nullable()->change();

            // 3. Add new FK with SET NULL
            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // 1. Drop the new FK
            $table->dropForeign(['created_by']);

            // 2. Revert column to not null (CAUTION: Only if no nulls exist)
            // Ideally we'd clean up data first, but for rollback:
            $table->unsignedBigInteger('created_by')->nullable(false)->change();

            // 3. Add back original FK
            $table->foreign('created_by')
                  ->references('id')
                  ->on('users'); 
        });
    }
};
