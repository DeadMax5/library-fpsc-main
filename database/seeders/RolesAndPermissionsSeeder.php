<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $libraryAdminRole = Role::firstOrCreate(['name' => 'Library Admin']);
        $studentRole = Role::firstOrCreate(['name' => 'Student']);

        // 2. Create Default Super Admin User (if not exists)
        $admin = User::firstOrCreate(
            ['email' => 'admin@system.com'],
            [
                'full_name' => 'Super System Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'status' => 'active',
                'is_admin' => true, // Flag for failsafe
            ]
        );
        
        // Attach Role
        if (!$admin->roles()->where('name', 'Super Admin')->exists()) {
             $admin->roles()->attach($superAdminRole);
        }

        // 3. Create Default Library Admin User
        $libAdmin = User::firstOrCreate(
            ['email' => 'librarian@system.com'],
            [
                'full_name' => 'Head Librarian',
                'username' => 'librarian',
                'password' => Hash::make('password'),
                'status' => 'active',
                'is_admin' => false,
            ]
        );

        if (!$libAdmin->roles()->where('name', 'Library Admin')->exists()) {
             $libAdmin->roles()->attach($libraryAdminRole);
        }

        // 4. Create Default Student User
        $student = User::firstOrCreate(
            ['email' => 'student@system.com'],
            [
                'full_name' => 'Test Student',
                'username' => 'student',
                'password' => Hash::make('password'),
                'status' => 'active',
                'is_admin' => false,
            ]
        );

        if (!$student->roles()->where('name', 'Student')->exists()) {
             $student->roles()->attach($studentRole);
        }
    }
}
