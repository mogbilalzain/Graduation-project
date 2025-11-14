<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class StudentSeeder extends Seeder
{
    /**
     * Run the student seeder.
     * Creates test student accounts with proper roles.
     */
    public function run(): void
    {
        // Ensure student role exists
        $studentRole = Role::firstOrCreate([
            'name' => 'student',
            'guard_name' => 'web'
        ]);

        // Create a test student with known credentials
        $testStudent = User::create([
            'name' => 'Ahmed Mohammed',
            'email' => 'student@test.com',
            'password' => Hash::make('password123'),
            'phone' => '+249123456789',
            'address' => 'Khartoum, Sudan',
            'date_of_birth' => '2000-01-15',
            'gender' => 'male',
        ]);
        $testStudent->assignRole('student');

        // Create student record with student_id
        Student::create([
            'user_id' => $testStudent->id,
            'program_id' => Program::first()?->id ?? Program::factory()->create()->id,
            'student_id' => '2024001',
            'admission_year' => 2024,
            'status' => 'active',
            'cumulative_gpa' => 3.50,
            'total_credits_earned' => 45,
            'total_credits_attempted' => 48,
        ]);

        // Create another test student with Arabic name
        $testStudent2 = User::create([
            'name' => 'فاطمة أحمد',
            'email' => 'fatima@test.com',
            'password' => Hash::make('password123'),
            'phone' => '+249987654321',
            'address' => 'الخرطوم، السودان',
            'date_of_birth' => '2001-06-20',
            'gender' => 'female',
        ]);
        $testStudent2->assignRole('student');

        Student::create([
            'user_id' => $testStudent2->id,
            'program_id' => Program::first()?->id ?? Program::factory()->create()->id,
            'student_id' => '2024002',
            'admission_year' => 2024,
            'status' => 'active',
            'cumulative_gpa' => 3.80,
            'total_credits_earned' => 60,
            'total_credits_attempted' => 60,
        ]);

        // Create 8 additional random students
        User::factory(8)->create()->each(function ($user) use ($studentRole) {
            $user->assignRole('student');
            
            Student::factory()->create([
                'user_id' => $user->id,
                'program_id' => Program::inRandomOrder()->first()?->id ?? Program::factory()->create()->id,
            ]);
        });

        $this->command->info('✓ Created 10 student users with student role');
        $this->command->info('Test Login Credentials:');
        $this->command->info('  Email: student@test.com / Student ID: 2024001');
        $this->command->info('  Email: fatima@test.com / Student ID: 2024002');
        $this->command->info('  Password: password123');
    }
}

