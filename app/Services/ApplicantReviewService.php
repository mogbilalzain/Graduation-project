<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\User;
use App\Models\Student;
use App\Models\Program;
use App\Mail\ApplicationApprovedMail;
use App\Mail\ApplicationRejectedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ApplicantReviewService
{
    protected TemporaryPasswordService $passwordService;
    protected UniversityEmailService $emailService;

    public function __construct(
        TemporaryPasswordService $passwordService,
        UniversityEmailService $emailService
    ) {
        $this->passwordService = $passwordService;
        $this->emailService = $emailService;
    }

    /**
     * Approve an applicant and create their account
     *
     * @param Applicant $applicant
     * @param User $reviewer
     * @param string|null $notes
     * @return array ['user' => User, 'student' => Student, 'password' => string, 'university_email' => string]
     * @throws \Exception
     */
    public function approve(Applicant $applicant, User $reviewer, ?string $notes = null): array
    {
        // Check if already approved with account created
        if ($applicant->hasAccountCreated()) {
            throw new \Exception('هذا الطلب تمت الموافقة عليه مسبقاً وتم إنشاء حساب للمتقدم');
        }

        // Check if applicant is already approved
        if ($applicant->isApproved() && $applicant->user_id) {
            throw new \Exception('هذا الطلب تمت الموافقة عليه مسبقاً');
        }

        try {
            DB::beginTransaction();

            // Step 1: Generate unique university email
            $universityEmail = $this->emailService->generate(
                $applicant->first_name,
                $applicant->last_name,
                $applicant->id
            );

            // Step 2: Generate temporary password
            $plainPassword = $this->passwordService->generate();

            // Step 3: Create User account with university email
            // Note: Don't use Hash::make() here because User model has 'password' => 'hashed' cast
            // which automatically hashes the password
            $user = User::create([
                'name' => $applicant->full_name,
                'email' => $universityEmail, // Using university email as login
                'password' => $plainPassword, // Will be auto-hashed by model cast
                'must_change_password' => true,
                'phone' => $applicant->phone,
                'address' => $applicant->address,
                'date_of_birth' => $applicant->date_of_birth,
                'gender' => $applicant->gender,
            ]);

            // Step 4: Assign student role
            $studentRole = Role::firstOrCreate(['name' => 'student']);
            $user->assignRole($studentRole);

            // Step 5: Generate student ID
            $studentId = $this->generateStudentId($applicant->program_id);

            // Step 6: Create Student record
            $student = Student::create([
                'user_id' => $user->id,
                'program_id' => $applicant->program_id,
                'student_id' => $studentId,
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
                'photo_path' => $applicant->photo_path,
                'id_document_path' => $applicant->id_document_path,
                'preferred_language' => 'ar',
                'profile_completed' => false,
            ]);

            // Step 7: Calculate expected graduation date
            $program = Program::find($applicant->program_id);
            $durationYears = $program->duration_years ?? 4;
            $student->expected_graduation_date = now()->addYears($durationYears);
            $student->save();

            // Step 8: Update applicant with user and student IDs
            $applicant->update([
                'status' => 'accepted',
                'user_id' => $user->id,
                'student_id' => $student->id,
                'university_email' => $universityEmail,
                'reviewed_by' => $reviewer->id,
                'reviewer_notes' => $notes,
                'reviewed_at' => now(),
            ]);

            // Step 9: Send approval email with credentials to PERSONAL email
            Mail::to($applicant->email)->send(
                new ApplicationApprovedMail(
                    $applicant,
                    $plainPassword,
                    $user,
                    $universityEmail
                )
            );

            DB::commit();

            Log::info('Applicant approved successfully', [
                'applicant_id' => $applicant->id,
                'user_id' => $user->id,
                'student_id' => $student->id,
                'university_email' => $universityEmail,
                'reviewed_by' => $reviewer->id,
            ]);

            return [
                'user' => $user,
                'student' => $student,
                'password' => $plainPassword,
                'university_email' => $universityEmail,
                'message' => 'تمت الموافقة على الطلب بنجاح وتم إنشاء حساب الطالب',
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error approving applicant', [
                'applicant_id' => $applicant->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Reject an applicant
     *
     * @param Applicant $applicant
     * @param User $reviewer
     * @param string|null $notes
     * @return void
     */
    public function reject(Applicant $applicant, User $reviewer, ?string $notes = null): void
    {
        // Check if already has an account
        if ($applicant->hasAccountCreated()) {
            throw new \Exception('لا يمكن رفض طلب تم إنشاء حساب له مسبقاً');
        }

        try {
            DB::beginTransaction();

            // Update applicant status
            $applicant->update([
                'status' => 'rejected',
                'reviewed_by' => $reviewer->id,
                'reviewer_notes' => $notes,
                'reviewed_at' => now(),
            ]);

            // Send rejection email to personal email
            Mail::to($applicant->email)->send(
                new ApplicationRejectedMail($applicant, $notes)
            );

            DB::commit();

            Log::info('Applicant rejected', [
                'applicant_id' => $applicant->id,
                'reviewed_by' => $reviewer->id,
                'reason' => $notes,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error rejecting applicant: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Set applicant status to under review
     *
     * @param Applicant $applicant
     * @param User $reviewer
     * @return void
     */
    public function setUnderReview(Applicant $applicant, User $reviewer): void
    {
        $applicant->update([
            'status' => 'under_review',
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Waitlist an applicant
     *
     * @param Applicant $applicant
     * @param User $reviewer
     * @param string|null $notes
     * @return void
     */
    public function waitlist(Applicant $applicant, User $reviewer, ?string $notes = null): void
    {
        $applicant->update([
            'status' => 'waitlisted',
            'reviewed_by' => $reviewer->id,
            'reviewer_notes' => $notes,
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Get statistics for applicant review dashboard
     *
     * @return array
     */
    public function getReviewStatistics(): array
    {
        return [
            'pending' => Applicant::where('status', 'pending')->count(),
            'under_review' => Applicant::where('status', 'under_review')->count(),
            'accepted' => Applicant::where('status', 'accepted')->count(),
            'rejected' => Applicant::where('status', 'rejected')->count(),
            'waitlisted' => Applicant::where('status', 'waitlisted')->count(),
            'total' => Applicant::count(),
        ];
    }

    /**
     * Generate unique student ID
     * Format: YYYYPPSSSS (Year + Program Code + Sequence)
     *
     * @param int $programId
     * @return string
     */
    protected function generateStudentId(int $programId): string
    {
        $year = now()->year;
        $program = Program::find($programId);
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
}
