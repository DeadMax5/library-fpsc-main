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
        if (!Schema::hasColumn('users', 'institution_orientation')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('institution_orientation')->nullable()->after('institution_name');
            });
        }
        if (!Schema::hasColumn('users', 'specialization')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('specialization')->nullable()->after('bio');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = array_filter([
            Schema::hasColumn('users', 'institution_orientation') ? 'institution_orientation' : null,
            Schema::hasColumn('users', 'specialization') ? 'specialization' : null,
        ]);
        if ($columns) {
            Schema::table('users', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
