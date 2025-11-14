<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Term;
use App\Models\Waitlist;
use Illuminate\Support\Facades\DB;

/**
 * TASK-015: Course Registration Service
 * Handles all business logic for student course registration
 */
class CourseRegistrationService
{
    /**
     * Check if registration window is currently open
     */
    public function isRegistrationOpen(?Term $term = null): bool
    {
        $term = $term ?? Term::where('is_active', true)->first();
        
        if (!$term) {
            return false;
        }

        $now = now();
        return $now->between($term->registration_start_date, $term->registration_end_date);
    }

    /**
     * Check if student meets prerequisites for a course
     */
    public function meetsPrerequisites(Student $student, Course $course): array
    {
        $prerequisites = $course->prerequisites;
        
        if ($prerequisites->isEmpty()) {
            return ['meets' => true, 'missing' => []];
        }

        $missing = [];
        
        foreach ($prerequisites as $prerequisite) {
            $minGrade = $prerequisite->pivot->min_grade;
            
            // Check if student has completed this course with minimum grade
            $enrollment = Enrollment::where('student_id', $student->id)
                ->whereHas('courseSection', function($q) use ($prerequisite) {
                    $q->where('course_id', $prerequisite->id);
                })
                ->whereIn('status', ['completed', 'passed'])
                ->where('final_grade', '>=', $minGrade)
                ->first();

            if (!$enrollment) {
                $missing[] = [
                    'course' => $prerequisite,
                    'min_grade' => $minGrade
                ];
            }
        }

        return [
            'meets' => empty($missing),
            'missing' => $missing
        ];
    }

    /**
     * Check if course section has available capacity
     */
    public function hasAvailableSeats(CourseSection $section): bool
    {
        return $section->enrolled_count < $section->capacity;
    }

    /**
     * Check if student has schedule conflict with this section
     */
    public function hasTimeConflict(Student $student, CourseSection $newSection): bool
    {
        // Get student's current enrollments for the same term
        $currentEnrollments = Enrollment::where('student_id', $student->id)
            ->where('status', 'enrolled')
            ->whereHas('courseSection', function($q) use ($newSection) {
                $q->where('term_id', $newSection->term_id);
            })
            ->with('courseSection')
            ->get();

        // Parse schedule for new section
        $newSchedule = $this->parseSchedule($newSection->schedule);
        
        foreach ($currentEnrollments as $enrollment) {
            $existingSchedule = $this->parseSchedule($enrollment->courseSection->schedule);
            
            if ($this->schedulesOverlap($newSchedule, $existingSchedule)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if student exceeds credit limit
     */
    public function exceedsCreditLimit(Student $student, CourseSection $section, int $maxCredits = 18): bool
    {
        $currentCredits = Enrollment::where('student_id', $student->id)
            ->where('status', 'enrolled')
            ->whereHas('courseSection', function($q) use ($section) {
                $q->where('term_id', $section->term_id);
            })
            ->join('course_sections', 'enrollments.course_section_id', '=', 'course_sections.id')
            ->join('courses', 'course_sections.course_id', '=', 'courses.id')
            ->sum('courses.credits');

        $newCredits = $section->course->credits;

        return ($currentCredits + $newCredits) > $maxCredits;
    }

    /**
     * Check if student already enrolled or completed this course
     */
    public function isAlreadyEnrolled(Student $student, Course $course): bool
    {
        return Enrollment::where('student_id', $student->id)
            ->whereHas('courseSection', function($q) use ($course) {
                $q->where('course_id', $course->id);
            })
            ->whereIn('status', ['enrolled', 'completed', 'passed'])
            ->exists();
    }

    /**
     * Enroll student in a course section
     */
    public function enroll(Student $student, CourseSection $section): array
    {
        // Run all validations
        if (!$this->isRegistrationOpen($section->term)) {
            return ['success' => false, 'message' => 'Registration window is closed.'];
        }

        if ($this->isAlreadyEnrolled($student, $section->course)) {
            return ['success' => false, 'message' => 'Already enrolled in this course.'];
        }

        $prerequisiteCheck = $this->meetsPrerequisites($student, $section->course);
        if (!$prerequisiteCheck['meets']) {
            return ['success' => false, 'message' => 'Prerequisites not met.', 'data' => $prerequisiteCheck];
        }

        if ($this->hasTimeConflict($student, $section)) {
            return ['success' => false, 'message' => 'Schedule conflict detected.'];
        }

        if ($this->exceedsCreditLimit($student, $section)) {
            return ['success' => false, 'message' => 'Credit limit exceeded.'];
        }

        // Check capacity and enroll or waitlist
        if (!$this->hasAvailableSeats($section)) {
            return $this->addToWaitlist($student, $section);
        }

        // Perform enrollment
        DB::transaction(function() use ($student, $section) {
            Enrollment::create([
                'student_id' => $student->id,
                'course_section_id' => $section->id,
                'enrollment_date' => now(),
                'status' => 'enrolled',
            ]);

            // Update enrolled count
            $section->increment('enrolled_count');
        });

        return ['success' => true, 'message' => 'Successfully enrolled in course.'];
    }

    /**
     * Drop a course
     */
    public function drop(Enrollment $enrollment): array
    {
        $section = $enrollment->courseSection;
        $term = $section->term;

        // Check if before add/drop deadline
        if (now()->greaterThan($term->add_drop_deadline)) {
            return ['success' => false, 'message' => 'Add/drop deadline has passed.'];
        }

        DB::transaction(function() use ($enrollment, $section) {
            $enrollment->update(['status' => 'dropped', 'dropped_at' => now()]);
            $section->decrement('enrolled_count');

            // Process waitlist
            $this->processWaitlist($section);
        });

        return ['success' => false, 'message' => 'Course dropped successfully.'];
    }

    /**
     * Add student to waitlist
     */
    private function addToWaitlist(Student $student, CourseSection $section): array
    {
        // Check if already on waitlist
        if (Waitlist::where('student_id', $student->id)
            ->where('course_section_id', $section->id)
            ->exists()) {
            return ['success' => false, 'message' => 'Already on waitlist for this course.'];
        }

        $position = Waitlist::where('course_section_id', $section->id)->count() + 1;

        Waitlist::create([
            'student_id' => $student->id,
            'course_section_id' => $section->id,
            'position' => $position,
            'status' => 'waiting',
        ]);

        return [
            'success' => true,
            'waitlisted' => true,
            'message' => 'Course is full. Added to waitlist at position ' . $position . '.'
        ];
    }

    /**
     * Process waitlist when spot opens
     */
    private function processWaitlist(CourseSection $section): void
    {
        if (!$this->hasAvailableSeats($section)) {
            return;
        }

        $nextInLine = Waitlist::where('course_section_id', $section->id)
            ->where('status', 'waiting')
            ->orderBy('position')
            ->first();

        if ($nextInLine) {
            // Try to enroll the next student
            $student = $nextInLine->student;
            $result = $this->enroll($student, $section);

            if ($result['success']) {
                $nextInLine->update(['status' => 'enrolled', 'enrolled_at' => now()]);
                // Notify student
                // TODO: Send notification
            }
        }
    }

    /**
     * Parse schedule string to array
     * Example format: "MW 10:00-11:30, TH 14:00-15:30"
     */
    private function parseSchedule(?string $schedule): array
    {
        if (empty($schedule)) {
            return [];
        }

        // Simple parsing - you can enhance this
        $sessions = explode(',', $schedule);
        $parsed = [];

        foreach ($sessions as $session) {
            $session = trim($session);
            // Example: "MW 10:00-11:30"
            if (preg_match('/([MTWRF]+)\s+(\d{2}:\d{2})-(\d{2}:\d{2})/', $session, $matches)) {
                $days = $matches[1];
                $startTime = $matches[2];
                $endTime = $matches[3];

                $parsed[] = [
                    'days' => $days,
                    'start' => $startTime,
                    'end' => $endTime,
                ];
            }
        }

        return $parsed;
    }

    /**
     * Check if two schedules overlap
     */
    private function schedulesOverlap(array $schedule1, array $schedule2): bool
    {
        foreach ($schedule1 as $session1) {
            foreach ($schedule2 as $session2) {
                // Check if they share any days
                $days1 = str_split($session1['days']);
                $days2 = str_split($session2['days']);
                
                $sharedDays = array_intersect($days1, $days2);
                
                if (!empty($sharedDays)) {
                    // Check time overlap
                    if ($this->timeRangesOverlap($session1['start'], $session1['end'], 
                                                  $session2['start'], $session2['end'])) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    /**
     * Check if two time ranges overlap
     */
    private function timeRangesOverlap(string $start1, string $end1, string $start2, string $end2): bool
    {
        return ($start1 < $end2) && ($start2 < $end1);
    }
}

