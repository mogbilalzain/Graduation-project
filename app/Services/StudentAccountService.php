<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class StudentAccountService
{
    /**
     * Create student account from accepted application
     */
    public function createFromApplication(Applicant $applicant): Student
    {
        return DB::transaction(function () use ($applicant) {
            // Step 1: Create User Account
            // Note: Don't use Hash::make() - User model has 'password' => 'hashed' cast
            $user = User::create([
                'name' => $applicant->full_name,
                'email' => $applicant->email,
                'password' => $this->generateTemporaryPassword(), // Will be auto-hashed by model cast
                'email_verified_at' => null, // Will be verified on first login
            ]);

            // Step 2: Assign Student Role
            $studentRole = Role::firstOrCreate(['name' => 'student']);
            $user->assignRole($studentRole);

            // Step 3: Generate Student ID
            $studentId = $this->generateStudentId($applicant->program_id);

            // Step 4: Create Student Record
            $student = Student::create([
                'user_id' => $user->id,
                'program_id' => $applicant->program_id,
                'student_id' => $studentId,
                'national_id' => $applicant->national_id,
                'full_name' => $applicant->full_name,
                'enrollment_date' => now(),
                'admission_year' => now()->year,
                'admission_term_id' => $applicant->term_id,
                'current_semester' => 1,
                'status' => 'active',
                'academic_standing' => 'good_standing',
                'cumulative_gpa' => 0.00,
                'total_credits_earned' => 0,
                'total_credits_attempted' => 0,
                'photo_path' => $applicant->personal_photo,
                'id_document_path' => $applicant->national_id_copy,
                'emergency_contact_name' => $applicant->emergency_contact_name ?? null,
                'emergency_contact_phone' => $applicant->emergency_contact_phone ?? null,
                'preferred_language' => 'ar',
                'profile_completed' => false,
            ]);

            // Step 5: Link Application to Student
            $applicant->update([
                'student_id' => $student->id,
            ]);

            // Step 6: Calculate expected graduation date
            $program = $applicant->program;
            $durationYears = $program->duration_years ?? 4;
            $student->expected_graduation_date = now()->addYears($durationYears);
            $student->save();

            return $student;
        });
    }

    /**
     * Generate unique student ID
     * Format: YYYYPPSSSS (Year + Program Code + Sequence)
     */
    protected function generateStudentId(int $programId): string
    {
        $year = now()->year;
        $program = \App\Models\Program::find($programId);
        $programCode = str_pad(substr($program->code ?? 'GEN', 0, 2), 2, '0');

        // Get last student ID for this year and program
        $lastStudent = Student::where('student_id', 'like', $year . $programCode . '%')
            ->orderBy('student_id', 'desc')
            ->first();

        if ($lastStudent) {
            $lastSequence = (int) substr($lastStudent->student_id, -4);
            $newSequence = str_pad($lastSequence + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newSequence = '0001';
        }

        return $year . $programCode . $newSequence;
    }

    /**
     * Generate temporary password
     */
    protected function generateTemporaryPassword(): string
    {
        return Str::random(8);
    }

    /**
     * Setup default preferences for new student
     */
    public function setupDefaultPreferences(Student $student): void
    {
        $defaultPreferences = [
            'email_notifications' => true,
            'sms_notifications' => false,
            'registration_reminders' => true,
            'grade_alerts' => true,
            'announcements' => true,
            'deadline_reminders' => true,
        ];

        $student->notification_preferences = $defaultPreferences;
        $student->save();
    }

    /**
     * Generate welcome email data
     */
    public function prepareWelcomeEmailData(Student $student, string $temporaryPassword): array
    {
        return [
            'student_name' => $student->full_name,
            'student_id' => $student->student_id,
            'email' => $student->user->email,
            'temporary_password' => $temporaryPassword,
            'activation_link' => route('student.activate', ['token' => $this->generateActivationToken($student)]),
            'program_name' => $student->program->name_ar ?? $student->program->name_en,
            'enrollment_date' => $student->enrollment_date->format('Y-m-d'),
        ];
    }

    /**
     * Generate activation token
     */
    protected function generateActivationToken(Student $student): string
    {
        // In production, store this in a tokens table with expiration
        return base64_encode($student->user->email . '|' . now()->timestamp);
    }
}
