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
            $table->dropForeign(['created_by']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Re-add FK (Assuming users still exist for compliance, otherwise this might fail)
            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null'); // Match previous state
        });
    }
};
