<?php

namespace App\Jobs;

use App\Models\Waitlist;
use App\Models\Enrollment;
use App\Notifications\WaitlistEnrollmentAvailable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class ProcessWaitlist implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $courseSectionId
    ) {}

    public function handle(): void
    {
        // Get the next person on waitlist
        $waitlistEntry = Waitlist::where('course_section_id', $this->courseSectionId)
            ->where('status', 'waiting')
            ->orderBy('position')
            ->first();

        if (!$waitlistEntry) {
            return;
        }

        $courseSection = $waitlistEntry->courseSection;

        // Check if there's capacity
        if (!$courseSection->hasCapacity()) {
            return;
        }

        DB::transaction(function () use ($waitlistEntry, $courseSection) {
            // Create enrollment
            $enrollment = Enrollment::create([
                'student_id' => $waitlistEntry->student_id,
                'course_section_id' => $waitlistEntry->course_section_id,
                'term_id' => $waitlistEntry->term_id,
                'status' => 'enrolled',
                'enrollment_date' => now(),
            ]);

            // Update waitlist status
            $waitlistEntry->update([
                'status' => 'enrolled',
                'enrolled_at' => now(),
            ]);

            // Increment enrollment count
            $courseSection->incrementEnrollment();

            // Notify student
            $waitlistEntry->student->user->notify(
                new WaitlistEnrollmentAvailable($enrollment)
            );
        });
    }
}

