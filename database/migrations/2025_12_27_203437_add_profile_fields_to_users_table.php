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
        Schema::table('users', function (Blueprint $table) {
            $table->string('education_level')->nullable()->after('password'); // Diploma, Bachelor, Higher Diploma, Master, PhD
            $table->string('phone_number')->nullable()->after('education_level');
            $table->string('age_group')->nullable()->after('phone_number'); // 20-29, 30-39, 40-49, 50-59
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['education_level', 'phone_number', 'age_group']);
        });
    }
};
