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
            $table->json('other_contributors')->nullable()->after('other_authors');
            $table->string('material_type')->nullable()->after('category_id');
            $table->string('deposit_number')->nullable()->after('isbn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('other_contributors');
            $table->dropColumn('material_type');
            $table->dropColumn('deposit_number');
        });
    }
};
