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
        if (!Schema::hasColumn('workflow_transitions', 'actor_name')) {
            Schema::table('workflow_transitions', function (Blueprint $table) {
                $table->string('actor_name')->nullable()->after('actor_user_id');
            });
        }

        // Backfill existing data
        DB::table('workflow_transitions')
            ->join('users', 'workflow_transitions.actor_user_id', '=', 'users.id')
            ->update(['workflow_transitions.actor_name' => DB::raw('users.full_name')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('workflow_transitions', 'actor_name')) {
            Schema::table('workflow_transitions', function (Blueprint $table) {
                $table->dropColumn('actor_name');
            });
        }
    }
};
