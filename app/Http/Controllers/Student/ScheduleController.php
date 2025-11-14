<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Term;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Phase 7: Student Schedule Controller
 * Handles viewing and exporting student schedules
 */
class ScheduleController extends Controller
{
    /**
     * Display student schedule (list view)
     */
    public function index()
    {
        $student = auth()->user()->student;
        $currentTerm = Term::where('is_active', true)->first();

        if (!$currentTerm) {
            return view('student.schedule.no-term');
        }

        // Get current enrollments with schedules
        $enrollments = $student->currentEnrollments()
            ->with([
                'courseSection.course',
                'courseSection.instructor.user',
                'courseSection.schedules',
                'courseSection.term'
            ])
            ->get();

        // Group by day of week
        $scheduleByDay = $this->groupByDay($enrollments);

        // Calculate total credits
        $totalCredits = $enrollments->sum(function ($enrollment) {
            return $enrollment->courseSection->course->credits;
        });

        // Check for conflicts
        $conflicts = $this->detectConflicts($enrollments);

        // Get study hours breakdown
        $breakdown = $this->getHoursBreakdown($enrollments);

        return view('student.schedule.index', compact(
            'student',
            'currentTerm',
            'enrollments',
            'scheduleByDay',
            'totalCredits',
            'conflicts',
            'breakdown'
        ));
    }

    /**
     * Display calendar view
     */
    public function calendar(Request $request)
    {
        $student = auth()->user()->student;
        $currentTerm = Term::where('is_active', true)->first();

        if (!$currentTerm) {
            return response()->json(['error' => 'No active term'], 404);
        }

        $enrollments = $student->currentEnrollments()
            ->with(['courseSection.course', 'courseSection.schedules'])
            ->get();

        // Transform to FullCalendar format
        $events = [];

        foreach ($enrollments as $enrollment) {
            $section = $enrollment->courseSection;
            $course = $section->course;

            foreach ($section->schedules as $schedule) {
                $events[] = [
                    'id' => $enrollment->id . '-' . $schedule->id,
                    'title' => $course->code . ' - ' . ($course->name_ar ?? $course->name_en),
                    'daysOfWeek' => [$this->dayToNumber($schedule->day_of_week)],
                    'startTime' => $schedule->start_time,
                    'endTime' => $schedule->end_time,
                    'backgroundColor' => $this->getCourseColor($course->type),
                    'borderColor' => $this->getCourseColor($course->type),
                    'extendedProps' => [
                        'courseCode' => $course->code,
                        'courseName' => $course->name_ar ?? $course->name_en,
                        'instructor' => $section->instructor->user->name ?? '',
                        'room' => $schedule->room,
                        'credits' => $course->credits,
                        'section' => $section->section_number,
                    ],
                ];
            }
        }

        if ($request->ajax()) {
            return response()->json($events);
        }

        return view('student.schedule.calendar', compact('student', 'currentTerm'));
    }

    /**
     * Export schedule as PDF
     */
    public function exportPdf()
    {
        $student = auth()->user()->student;
        $currentTerm = Term::where('is_active', true)->first();

        if (!$currentTerm) {
            return back()->with('error', __('ui.no_active_term'));
        }

        $enrollments = $student->currentEnrollments()
            ->with([
                'courseSection.course',
                'courseSection.instructor.user',
                'courseSection.schedules',
            ])
            ->get();

        $scheduleByDay = $this->groupByDay($enrollments);

        $totalCredits = $enrollments->sum(function ($enrollment) {
            return $enrollment->courseSection->course->credits;
        });

        $pdf = Pdf::loadView('student.schedule.pdf', compact(
            'student',
            'currentTerm',
            'enrollments',
            'scheduleByDay',
            'totalCredits'
        ));

        $filename = sprintf(
            'schedule_%s_%s.pdf',
            $student->student_id,
            $currentTerm->name_en
        );

        return $pdf->download($filename);
    }

    /**
     * Export schedule as ICS (iCalendar format)
     */
    public function exportIcs()
    {
        $student = auth()->user()->student;
        $currentTerm = Term::where('is_active', true)->first();

        if (!$currentTerm) {
            return back()->with('error', __('ui.no_active_term'));
        }

        $enrollments = $student->currentEnrollments()
            ->with(['courseSection.course', 'courseSection.schedules'])
            ->get();

        $ics = $this->generateIcs($enrollments, $currentTerm);

        $filename = sprintf(
            'schedule_%s_%s.ics',
            $student->student_id,
            $currentTerm->name_en
        );

        return response($ics)
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get timeline view (chronological)
     */
    public function timeline()
    {
        $student = auth()->user()->student;
        $currentTerm = Term::where('is_active', true)->first();

        $enrollments = $student->currentEnrollments()
            ->with(['courseSection.course', 'courseSection.schedules', 'courseSection.instructor.user'])
            ->get();

        // Get all classes for current day
        $today = now()->format('l'); // e.g., "Monday"
        $todayLower = strtolower($today);

        $todayClasses = [];

        foreach ($enrollments as $enrollment) {
            foreach ($enrollment->courseSection->schedules as $schedule) {
                if ($schedule->day_of_week === $todayLower) {
                    $todayClasses[] = [
                        'course' => $enrollment->courseSection->course,
                        'section' => $enrollment->courseSection,
                        'schedule' => $schedule,
                        'time' => $schedule->start_time,
                    ];
                }
            }
        }

        // Sort by time
        usort($todayClasses, function ($a, $b) {
            return strcmp($a['time'], $b['time']);
        });

        return view('student.schedule.timeline', compact(
            'student',
            'currentTerm',
            'todayClasses',
            'enrollments'
        ));
    }

    /**
     * Group enrollments by day of week
     */
    protected function groupByDay($enrollments): array
    {
        $days = [
            'saturday' => [],
            'sunday' => [],
            'monday' => [],
            'tuesday' => [],
            'wednesday' => [],
            'thursday' => [],
            'friday' => [],
        ];

        foreach ($enrollments as $enrollment) {
            foreach ($enrollment->courseSection->schedules as $schedule) {
                $days[$schedule->day_of_week][] = [
                    'enrollment' => $enrollment,
                    'schedule' => $schedule,
                ];
            }
        }

        // Sort each day by time
        foreach ($days as $day => $classes) {
            usort($days[$day], function ($a, $b) {
                return strcmp($a['schedule']->start_time, $b['schedule']->start_time);
            });
        }

        return $days;
    }

    /**
     * Detect schedule conflicts
     */
    protected function detectConflicts($enrollments): array
    {
        $conflicts = [];
        $schedules = [];

        foreach ($enrollments as $enrollment) {
            foreach ($enrollment->courseSection->schedules as $schedule) {
                $schedules[] = [
                    'enrollment' => $enrollment,
                    'schedule' => $schedule,
                ];
            }
        }

        for ($i = 0; $i < count($schedules); $i++) {
            for ($j = $i + 1; $j < count($schedules); $j++) {
                $s1 = $schedules[$i]['schedule'];
                $s2 = $schedules[$j]['schedule'];

                if ($s1->day_of_week === $s2->day_of_week) {
                    if ($this->timeOverlaps($s1->start_time, $s1->end_time, $s2->start_time, $s2->end_time)) {
                        $conflicts[] = [
                            'course1' => $schedules[$i]['enrollment']->courseSection->course,
                            'course2' => $schedules[$j]['enrollment']->courseSection->course,
                            'day' => $s1->day_of_week,
                            'time1' => $s1->start_time . ' - ' . $s1->end_time,
                            'time2' => $s2->start_time . ' - ' . $s2->end_time,
                        ];
                    }
                }
            }
        }

        return $conflicts;
    }

    /**
     * Check if two time ranges overlap
     */
    protected function timeOverlaps($start1, $end1, $start2, $end2): bool
    {
        return ($start1 < $end2) && ($start2 < $end1);
    }

    /**
     * Get study hours breakdown
     */
    protected function getHoursBreakdown($enrollments): array
    {
        $theory = 0;
        $lab = 0;

        foreach ($enrollments as $enrollment) {
            $course = $enrollment->courseSection->course;
            $theory += $course->theory_hours ?? 0;
            $lab += $course->lab_hours ?? 0;
        }

        return [
            'theory' => $theory,
            'lab' => $lab,
            'total' => $theory + $lab,
        ];
    }

    /**
     * Convert day name to number (for FullCalendar)
     */
    protected function dayToNumber($day): int
    {
        $map = [
            'sunday' => 0,
            'monday' => 1,
            'tuesday' => 2,
            'wednesday' => 3,
            'thursday' => 4,
            'friday' => 5,
            'saturday' => 6,
        ];

        return $map[$day] ?? 0;
    }

    /**
     * Get course color by type
     */
    protected function getCourseColor($type): string
    {
        $colors = [
            'mandatory' => '#3b82f6', // blue
            'elective' => '#10b981', // green
            'general' => '#f59e0b', // amber
        ];

        return $colors[$type] ?? '#6b7280'; // gray
    }

    /**
     * Generate ICS file content
     */
    protected function generateIcs($enrollments, $term): string
    {
        $ics = "BEGIN:VCALENDAR\r\n";
        $ics .= "VERSION:2.0\r\n";
        $ics .= "PRODID:-//Al-Nasr University//Student Schedule//EN\r\n";
        $ics .= "CALSCALE:GREGORIAN\r\n";
        $ics .= "METHOD:PUBLISH\r\n";
        $ics .= "X-WR-CALNAME:Course Schedule - " . $term->name_en . "\r\n";
        $ics .= "X-WR-TIMEZONE:Asia/Riyadh\r\n";

        foreach ($enrollments as $enrollment) {
            $section = $enrollment->courseSection;
            $course = $section->course;

            foreach ($section->schedules as $schedule) {
                $ics .= "BEGIN:VEVENT\r\n";
                $ics .= "UID:" . uniqid() . "@alnasr.edu\r\n";
                $ics .= "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n";
                $ics .= "SUMMARY:" . $course->code . " - " . $course->name_en . "\r\n";
                $ics .= "LOCATION:" . ($schedule->room ?? 'TBA') . "\r\n";
                $ics .= "DESCRIPTION:Instructor: " . ($section->instructor->user->name ?? 'TBA') . "\r\n";
                // Add more RRULE for recurring events
                $ics .= "END:VEVENT\r\n";
            }
        }

        $ics .= "END:VCALENDAR\r\n";

        return $ics;
    }
}

