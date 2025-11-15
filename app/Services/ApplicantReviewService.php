<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\User;
use App\Mail\ApplicationApprovedMail;
use App\Mail\ApplicationRejectedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApplicantReviewService
{
    protected TemporaryPasswordService $passwordService;

    public function __construct(TemporaryPasswordService $passwordService)
    {
        $this->passwordService = $passwordService;
    }

    /**
     * Approve an applicant and create their account
     *
     * @param Applicant $applicant
     * @param User $reviewer
     * @param string|null $notes
     * @return array ['user' => User|null, 'password' => string|null, 'message' => string]
     */
    public function approve(Applicant $applicant, User $reviewer, ?string $notes = null): array
    {
        try {
            DB::beginTransaction();

            // Update applicant status
            $applicant->update([
                'status' => 'accepted',
                'reviewed_by' => $reviewer->id,
                'reviewer_notes' => $notes,
                'reviewed_at' => now(),
            ]);

            // Check if user already exists
            $existingUser = User::where('email', $applicant->email)->first();

            $userData = null;
            $plainPassword = null;

            if ($existingUser) {
                // User exists - update with temporary password
                $plainPassword = $this->passwordService->updateUserWithTempPassword($existingUser);
                
                $userData = [
                    'user' => $existingUser,
                    'plain_password' => $plainPassword,
                ];

                $message = 'Applicant approved and existing user account updated';
            } else {
                // Create new user
                $userData = $this->passwordService->createUserWithTempPassword([
                    'name' => $applicant->full_name,
                    'email' => $applicant->email,
                    'phone' => $applicant->phone,
                    'address' => $applicant->address,
                    'date_of_birth' => $applicant->date_of_birth,
                    'gender' => $applicant->gender,
                ], 'student');

                $plainPassword = $userData['plain_password'];
                $message = 'Applicant approved and new user account created';
            }

            // Send approval email with credentials
            Mail::to($applicant->email)->send(
                new ApplicationApprovedMail(
                    $applicant,
                    $plainPassword,
                    $userData['user']
                )
            );

            DB::commit();

            return [
                'user' => $userData['user'],
                'password' => $plainPassword,
                'message' => $message,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error approving applicant: ' . $e->getMessage());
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
        try {
            DB::beginTransaction();

            // Update applicant status
            $applicant->update([
                'status' => 'rejected',
                'reviewed_by' => $reviewer->id,
                'reviewer_notes' => $notes,
                'reviewed_at' => now(),
            ]);

            // Send rejection email
            Mail::to($applicant->email)->send(
                new ApplicationRejectedMail($applicant, $notes)
            );

            DB::commit();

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
}

