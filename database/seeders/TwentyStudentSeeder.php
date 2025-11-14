<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\Student;
use App\Models\Term;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class TwentyStudentSeeder extends Seeder
{
    /**
     * Seed the database with 20 sample students (users + student profiles).
     */
    public function run(): void
    {
        $studentRole = Role::firstOrCreate([
            'name' => 'student',
            'guard_name' => 'web',
        ]);

        if (Program::count() < 3) {
            Program::factory()->count(3 - Program::count())->create();
        }

        if (Term::count() === 0) {
            Term::factory()->count(3)->create();
        }

        $programs = Program::all();
        $terms = Term::all();
        $faker = fake();

        $students = [
            ['name' => 'Ahmed Osman', 'gender' => 'male'],
            ['name' => 'Fatima Khalid', 'gender' => 'female'],
            ['name' => 'Hassan Abdalla', 'gender' => 'male'],
            ['name' => 'Mona Ibrahim', 'gender' => 'female'],
            ['name' => 'Osman Elhadi', 'gender' => 'male'],
            ['name' => 'Sara Mohamed', 'gender' => 'female'],
            ['name' => 'Yasir Ali', 'gender' => 'male'],
            ['name' => 'Rania Hussein', 'gender' => 'female'],
            ['name' => 'Mohamed Taha', 'gender' => 'male'],
            ['name' => 'Alaa Elzubair', 'gender' => 'female'],
            ['name' => 'Khalid Ahmed', 'gender' => 'male'],
            ['name' => 'Laila Hassan', 'gender' => 'female'],
            ['name' => 'Tariq Mahmoud', 'gender' => 'male'],
            ['name' => 'Samah Youssef', 'gender' => 'female'],
            ['name' => 'Nadir Idris', 'gender' => 'male'],
            ['name' => 'Dina Elamin', 'gender' => 'female'],
            ['name' => 'Yassin Abdelrahman', 'gender' => 'male'],
            ['name' => 'Nada Abdelrahim', 'gender' => 'female'],
            ['name' => 'Ismail Abdelsalam', 'gender' => 'male'],
            ['name' => 'Hiba Adam', 'gender' => 'female'],
        ];

        foreach ($students as $index => $studentInfo) {
            $admissionTerm = $terms->random();
            $enrollmentDate = Carbon::parse($admissionTerm->start_date)
                ->addDays($faker->numberBetween(0, 10));
            $expectedGraduation = (clone $enrollmentDate)->addYears(4)->endOfMonth();

            $totalCreditsEarned = $faker->numberBetween(0, 132);
            $totalCreditsAttempted = $totalCreditsEarned + $faker->numberBetween(0, 18);
            $cumulativeGpa = $faker->randomFloat(2, 1.5, 4.0);
            $profileCompleted = $faker->boolean(70);

            $user = User::create([
                'name' => $studentInfo['name'],
                'email' => $this->generateEmail($studentInfo['name'], $index),
                'password' => Hash::make('Student@123'),
                'phone' => '+249' . $faker->numerify('9########'),
                'address' => $faker->address(),
                'date_of_birth' => $faker->dateTimeBetween('1998-01-01', '2005-12-31'),
                'gender' => $studentInfo['gender'],
            ]);

            $user->assignRole($studentRole);

            Student::create([
                'user_id' => $user->id,
                'program_id' => $programs->random()->id,
                'student_id' => '2025' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'national_id' => $faker->unique()->numerify('###########'),
                'full_name' => $studentInfo['name'],
                'enrollment_date' => $enrollmentDate,
                'graduation_date' => $totalCreditsEarned >= 120 ? $expectedGraduation : null,
                'admission_year' => $admissionTerm->year,
                'admission_term_id' => $admissionTerm->id,
                'expected_graduation_date' => $expectedGraduation,
                'current_semester' => $faker->numberBetween(1, 8),
                'status' => $this->determineStatus($totalCreditsEarned, $cumulativeGpa),
                'academic_standing' => $this->resolveAcademicStanding($cumulativeGpa),
                'cumulative_gpa' => $cumulativeGpa,
                'total_credits_earned' => $totalCreditsEarned,
                'total_credits_attempted' => $totalCreditsAttempted,
                'photo_path' => null,
                'id_document_path' => null,
                'emergency_contact_name' => $faker->name(),
                'emergency_contact_relationship' => $faker->randomElement(['father', 'mother', 'brother', 'sister', 'friend']),
                'emergency_contact_phone' => '+249' . $faker->numerify('9########'),
                'emergency_contact_email' => $this->generateEmail($faker->name(), $index),
                'notification_preferences' => [
                    'email' => true,
                    'sms' => $faker->boolean(),
                    'push' => $faker->boolean(40),
                ],
                'preferred_language' => $faker->randomElement(['ar', 'en']),
                'profile_completed' => $profileCompleted,
                'profile_completed_at' => $profileCompleted
                    ? now()->subDays($faker->numberBetween(1, 120))
                    : null,
            ]);
        }

        $this->command?->info('✓ Seeded 20 student accounts (default password: Student@123)');
    }

    private function generateEmail(string $name, int $index): string
    {
        return Str::slug($name, '.') . sprintf('%02d', $index + 1) . '@students.test';
    }

    private function determineStatus(int $creditsEarned, float $gpa): string
    {
        if ($creditsEarned >= 120) {
            return 'graduated';
        }

        if ($gpa < 2.0 && $creditsEarned >= 30) {
            return 'suspended';
        }

        return 'active';
    }

    private function resolveAcademicStanding(float $gpa): string
    {
        return match (true) {
            $gpa >= 3.7 => 'deans_list',
            $gpa >= 3.0 => 'good_standing',
            $gpa >= 2.5 => 'acceptable',
            $gpa >= 2.0 => 'probation',
            default => 'suspension',
        };
    }
}


