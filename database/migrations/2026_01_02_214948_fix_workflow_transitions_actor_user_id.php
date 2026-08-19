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
        Schema::table('workflow_transitions', function (Blueprint $table) {
            $table->dropForeign(['actor_user_id']);
            $table->unsignedBigInteger('actor_user_id')->nullable()->change();
            $table->foreign('actor_user_id')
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
        Schema::table('workflow_transitions', function (Blueprint $table) {
            $table->dropForeign(['actor_user_id']);
            // Assumption: data is clean or we accept potential failure on rollback if nulls exist
            $table->unsignedBigInteger('actor_user_id')->nullable(false)->change();
            $table->foreign('actor_user_id')
                  ->references('id')
                  ->on('users');
        });
    }
};
