<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * Seed admin and registrar users for development and testing
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure admin and registrar roles exist
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'web']
        );

        $registrarRole = Role::firstOrCreate(
            ['name' => 'registrar', 'guard_name' => 'web']
        );

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@university.edu'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'phone' => '0501234567',
                'gender' => 'male',
            ]
        );
        $admin->assignRole($adminRole);

        // Create additional admin user
        $admin2 = User::firstOrCreate(
            ['email' => 'admin2@university.edu'],
            [
                'name' => 'Sarah Admin',
                'password' => Hash::make('password'),
                'phone' => '0509876543',
                'gender' => 'female',
            ]
        );
        $admin2->assignRole($adminRole);

        // Create registrar user
        $registrar = User::firstOrCreate(
            ['email' => 'registrar@university.edu'],
            [
                'name' => 'Mohammed Registrar',
                'password' => Hash::make('password'),
                'phone' => '0551234567',
                'gender' => 'male',
            ]
        );
        $registrar->assignRole($registrarRole);

        // Create additional registrar user
        $registrar2 = User::firstOrCreate(
            ['email' => 'registrar2@university.edu'],
            [
                'name' => 'Aisha Registrar',
                'password' => Hash::make('password'),
                'phone' => '0559876543',
                'gender' => 'female',
            ]
        );
        $registrar2->assignRole($registrarRole);

        $this->command->info('✓ Created staff users');
        $this->command->info('  Email: admin@university.edu | Password: password | Role: Admin');
        $this->command->info('  Email: admin2@university.edu | Password: password | Role: Admin');
        $this->command->info('  Email: registrar@university.edu | Password: password | Role: Registrar');
        $this->command->info('  Email: registrar2@university.edu | Password: password | Role: Registrar');
    }
}

