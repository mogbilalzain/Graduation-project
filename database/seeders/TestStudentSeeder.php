<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * Seed test student users for development and testing
 */
class TestStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure student role exists
        $studentRole = Role::firstOrCreate(
            ['name' => 'student', 'guard_name' => 'web']
        );

        // Create a test program if none exists
        $program = Program::first();
        if (!$program) {
            $program = Program::factory()->create([
                'name' => 'Computer Science',
                'code' => 'CS',
            ]);
        }

        // Create test student 1
        $student1 = User::firstOrCreate(
            ['email' => 'student1@university.edu'],
            [
                'name' => 'Ahmed Mohammed',
                'password' => Hash::make('password'),
                'phone' => '0501234567',
                'gender' => 'male',
            ]
        );
        $student1->assignRole($studentRole);
        
        Student::firstOrCreate(
            ['user_id' => $student1->id],
            [
                'program_id' => $program->id,
                'student_id' => '2024001',
                'national_id' => '1234567890',
                'full_name' => 'Ahmed Mohammed',
                'enrollment_date' => '2024-09-01',
                'admission_year' => 2024,
                'status' => 'active',
                'cumulative_gpa' => 3.45,
                'total_credits_earned' => 45,
                'total_credits_attempted' => 48,
            ]
        );

        // Create test student 2
        $student2 = User::firstOrCreate(
            ['email' => 'student2@university.edu'],
            [
                'name' => 'Fatima Ali',
                'password' => Hash::make('password'),
                'phone' => '0509876543',
                'gender' => 'female',
            ]
        );
        $student2->assignRole($studentRole);
        
        Student::firstOrCreate(
            ['user_id' => $student2->id],
            [
                'program_id' => $program->id,
                'student_id' => '2024002',
                'national_id' => '0987654321',
                'full_name' => 'Fatima Ali',
                'enrollment_date' => '2024-09-01',
                'admission_year' => 2024,
                'status' => 'active',
                'cumulative_gpa' => 3.78,
                'total_credits_earned' => 52,
                'total_credits_attempted' => 54,
            ]
        );

        // Create test student 3
        $student3 = User::firstOrCreate(
            ['email' => 'student3@university.edu'],
            [
                'name' => 'Omar Hassan',
                'password' => Hash::make('password'),
                'phone' => '0551234567',
                'gender' => 'male',
            ]
        );
        $student3->assignRole($studentRole);
        
        Student::firstOrCreate(
            ['user_id' => $student3->id],
            [
                'program_id' => $program->id,
                'student_id' => '2023050',
                'national_id' => '1122334455',
                'full_name' => 'Omar Hassan',
                'enrollment_date' => '2023-09-01',
                'admission_year' => 2023,
                'status' => 'active',
                'cumulative_gpa' => 2.95,
                'total_credits_earned' => 98,
                'total_credits_attempted' => 102,
            ]
        );

        $this->command->info('✓ Created 3 test student users');
        $this->command->info('  Email: student1@university.edu | Password: password | ID: 2024001');
        $this->command->info('  Email: student2@university.edu | Password: password | ID: 2024002');
        $this->command->info('  Email: student3@university.edu | Password: password | ID: 2023050');
    }
}

