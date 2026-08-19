<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Using raw SQL because modifying ENUMs in Laravel/Doctrine can be problematic
        DB::statement("ALTER TABLE book_requests MODIFY COLUMN status ENUM('PENDING', 'APPROVED', 'REJECTED', 'DONE') NOT NULL DEFAULT 'PENDING'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('book_requests', function (Blueprint $table) {
            //
        });
    }
};
