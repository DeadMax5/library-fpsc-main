<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Rename name to full_name if possible, or just add full_name
            // We'll keep name as full_name for simplicity in Laravel auth, but user asked for full_name
            if (Schema::hasColumn('users', 'name')) {
                $table->renameColumn('name', 'full_name');
            } else {
                $table->string('full_name')->after('id');
            }

            $table->string('username')->unique()->after('full_name');
            $table->string('status')->default('active')->after('password'); // active, blocked
            $table->boolean('is_admin')->default(false)->after('status'); // Quick flag
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('full_name', 'name');
            $table->dropColumn(['username', 'status', 'is_admin']);
        });
    }
};
