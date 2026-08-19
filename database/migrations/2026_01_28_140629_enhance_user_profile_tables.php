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
        // 1. Update Users Table
        $userColumns = [
            'identity_type' => fn (Blueprint $table) => $table->enum('identity_type', ['student', 'researcher', 'employee'])->nullable()->after('email'),
            'profile_photo_path' => fn (Blueprint $table) => $table->string('profile_photo_path', 2048)->nullable()->after('identity_type'),
            'bio' => fn (Blueprint $table) => $table->text('bio')->nullable()->after('profile_photo_path'),
            'institution_name' => fn (Blueprint $table) => $table->string('institution_name')->nullable()->after('bio'),
            'position' => fn (Blueprint $table) => $table->string('position')->nullable()->after('institution_name'),
            'college' => fn (Blueprint $table) => $table->string('college')->nullable()->after('position'),
            'department' => fn (Blueprint $table) => $table->string('department')->nullable()->after('college'),
            'study_major' => fn (Blueprint $table) => $table->string('study_major')->nullable()->after('department'),
            'study_stage' => fn (Blueprint $table) => $table->string('study_stage')->nullable()->after('study_major'),
        ];
        foreach ($userColumns as $column => $definition) {
            if (!Schema::hasColumn('users', $column)) {
                Schema::table('users', $definition);
            }
        }

        // 2. User Experiences (Work History)
        if (!Schema::hasTable('user_experiences')) {
            Schema::create('user_experiences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('institution');
                $table->string('position')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->text('description')->nullable();
                $table->string('attachment_path')->nullable();
                $table->timestamps();
            });
        }

        // 3. User Educations (Degrees)
        if (!Schema::hasTable('user_educations')) {
            Schema::create('user_educations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('degree_level');
                $table->string('university');
                $table->string('college')->nullable();
                $table->string('department')->nullable();
                $table->string('country')->nullable();
                $table->string('attachment_path')->nullable();
                $table->timestamps();
            });
        }

        // 4. User Certificates (Courses)
        if (!Schema::hasTable('user_certificates')) {
            Schema::create('user_certificates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->string('center_name')->nullable();
                $table->string('country')->nullable();
                $table->string('attachment_path')->nullable();
                $table->timestamps();
            });
        }

        // 5. User Skills
        if (!Schema::hasTable('user_skills')) {
            Schema::create('user_skills', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->string('attachment_path')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_skills');
        Schema::dropIfExists('user_certificates');
        Schema::dropIfExists('user_educations');
        Schema::dropIfExists('user_experiences');

        $columns = array_filter([
            'identity_type', 'profile_photo_path', 'bio', 'institution_name',
            'position', 'college', 'department', 'study_major', 'study_stage',
        ], fn ($column) => Schema::hasColumn('users', $column));
        if ($columns) {
            Schema::table('users', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
