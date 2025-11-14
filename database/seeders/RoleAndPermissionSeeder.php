<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User management
            'view users',
            'create users',
            'edit users',
            'delete users',
            
            // Student management
            'view students',
            'create students',
            'edit students',
            'delete students',
            
            // Faculty management
            'view faculty',
            'create faculty',
            'edit faculty',
            'delete faculty',
            
            // Department management
            'view departments',
            'create departments',
            'edit departments',
            'delete departments',
            
            // Program management
            'view programs',
            'create programs',
            'edit programs',
            'delete programs',
            
            // Course management
            'view courses',
            'create courses',
            'edit courses',
            'delete courses',
            
            // Term management
            'view terms',
            'create terms',
            'edit terms',
            'delete terms',
            
            // Enrollment management
            'view enrollments',
            'create enrollments',
            'edit enrollments',
            'delete enrollments',
            
            // Applicant management
            'view applicants',
            'review applicants',
            'accept applicants',
            'reject applicants',
            
            // Document management
            'view documents',
            'upload documents',
            'verify documents',
            'delete documents',
            
            // Grade management
            'view grades',
            'enter grades',
            'edit grades',
            
            // Report management
            'view reports',
            'export reports',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        
        // Super Admin - has all permissions
        $superAdmin = Role::create(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin (Registrar) - has most permissions except user management
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo([
            'view students', 'create students', 'edit students', 'delete students',
            'view faculty', 'create faculty', 'edit faculty', 'delete faculty',
            'view departments', 'edit departments',
            'view programs', 'edit programs',
            'view courses', 'edit courses',
            'view terms', 'create terms', 'edit terms',
            'view enrollments', 'create enrollments', 'edit enrollments', 'delete enrollments',
            'view applicants', 'review applicants', 'accept applicants', 'reject applicants',
            'view documents', 'verify documents',
            'view grades', 'view reports', 'export reports',
        ]);

        // Faculty - can view their courses and enter grades
        $faculty = Role::create(['name' => 'faculty']);
        $faculty->givePermissionTo([
            'view courses',
            'view enrollments',
            'view students',
            'view grades',
            'enter grades',
        ]);

        // Student - limited access
        $student = Role::create(['name' => 'student']);
        $student->givePermissionTo([
            'view courses',
            'create enrollments',
            'view enrollments',
            'view grades',
        ]);

        // Create a default super admin user
        $superAdminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@admission.edu',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $superAdminUser->assignRole('super_admin');

        $this->command->info('Roles and permissions created successfully!');
        $this->command->info('Super Admin Email: admin@admission.edu');
        $this->command->info('Super Admin Password: password');
    }
}

