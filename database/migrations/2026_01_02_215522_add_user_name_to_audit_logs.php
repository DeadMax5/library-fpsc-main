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
        if (!Schema::hasColumn('audit_logs', 'user_name')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->string('user_name')->nullable()->after('user_id');
            });
        }

        // Backfill existing data
        DB::table('audit_logs')
            ->join('users', 'audit_logs.user_id', '=', 'users.id')
            ->update(['audit_logs.user_name' => DB::raw('users.full_name')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('audit_logs', 'user_name')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->dropColumn('user_name');
            });
        }
    }
};
