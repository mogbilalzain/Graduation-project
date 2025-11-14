<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    /**
     * Display student dashboard
     */
    public function index()
    {
        $student = auth()->user()->student;
        $currentTerm = Term::where('is_active', true)->first();

        // Quick Stats
        $stats = $this->getQuickStats($student);

        // Current Enrollments
        $currentEnrollments = $student->currentEnrollments()
            ->with(['courseSection.course', 'courseSection.term', 'courseSection.instructor.user'])
            ->get();

        // Upcoming Deadlines
        $deadlines = $this->getUpcomingDeadlines($student);

        // Latest Announcements
        $announcements = $this->getAnnouncements();

        // Next Class
        $nextClass = $this->getNextClass($student);

        // GPA Trend
        $gpaTrend = $this->getGPATrend($student);

        // Degree Progress
        $degreeProgress = round($student->getDegreeProgress(), 1);
        $requiredCredits = $student->program->total_credits ?? 120;

        return view('student.dashboard', compact(
            'student',
            'currentTerm',
            'stats',
            'currentEnrollments',
            'deadlines',
            'announcements',
            'nextClass',
            'gpaTrend',
            'degreeProgress',
            'requiredCredits'
        ));
    }

    /**
     * Get quick stats for dashboard cards
     */
    public function quickStats()
    {
        $student = auth()->user()->student;
        $stats = $this->getQuickStats($student);

        return response()->json($stats);
    }

    /**
     * Get upcoming deadlines
     */
    public function upcomingDeadlines()
    {
        $student = auth()->user()->student;
        $deadlines = $this->getUpcomingDeadlines($student);

        return response()->json($deadlines);
    }

    /**
     * Get announcements
     */
    public function announcements()
    {
        $announcements = $this->getAnnouncements();
        return response()->json($announcements);
    }

    /**
     * Calculate quick stats
     */
    protected function getQuickStats(Student $student): array
    {
        $currentTerm = Term::where('is_active', true)->first();

        // Get current term enrollments
        $currentEnrollments = $student->currentEnrollments()->count();

        // Calculate GPA trend
        $previousTermRecord = $student->termRecords()
            ->where('term_id', '<', $currentTerm?->id ?? 0)
            ->orderBy('term_id', 'desc')
            ->first();

        $gpaTrend = 0;
        if ($previousTermRecord) {
            $gpaTrend = round($student->cumulative_gpa - $previousTermRecord->cumulative_gpa, 2);
        }

        return [
            'gpa' => [
                'value' => number_format($student->cumulative_gpa, 2),
                'trend' => $gpaTrend,
                'trend_direction' => $gpaTrend > 0 ? 'up' : ($gpaTrend < 0 ? 'down' : 'same'),
            ],
            'credits' => [
                'earned' => $student->total_credits_earned,
                'required' => $student->program->total_credits ?? 120,
                'percentage' => round($student->getDegreeProgress(), 1),
            ],
            'current_courses' => [
                'count' => $currentEnrollments,
                'link' => route('student.schedule.index'),
            ],
            'next_class' => $this->getNextClass($student),
        ];
    }

    /**
     * Get next class information
     */
    protected function getNextClass(Student $student): ?array
    {
        $now = now();
        $currentDay = strtolower($now->englishDayOfWeek);

        // Get today's schedule
        $todayEnrollments = $student->currentEnrollments()
            ->with(['courseSection.course', 'courseSection.schedules'])
            ->get();

        $upcomingClasses = [];

        foreach ($todayEnrollments as $enrollment) {
            $schedules = $enrollment->courseSection->schedules()
                ->where('day_of_week', $currentDay)
                ->get();

            foreach ($schedules as $schedule) {
                $classTime = $now->copy()->setTimeFromTimeString($schedule->start_time);
                
                // Only include classes that haven't started yet
                if ($classTime->isFuture()) {
                    $upcomingClasses[] = [
                        'time' => $classTime->format('g:i A'),
                        'time_until' => $classTime->diffForHumans(),
                        'course_code' => $enrollment->courseSection->course->code,
                        'course_name' => $enrollment->courseSection->course->name_ar ?? $enrollment->courseSection->course->name_en,
                        'location' => $schedule->room,
                        'instructor' => $enrollment->courseSection->instructor->user->name ?? '',
                    ];
                }
            }
        }

        // Sort by time and return the next one
        usort($upcomingClasses, function ($a, $b) {
            return strcmp($a['time'], $b['time']);
        });

        return $upcomingClasses[0] ?? null;
    }

    /**
     * Get upcoming deadlines
     */
    protected function getUpcomingDeadlines(Student $student): array
    {
        $deadlines = [];

        $currentTerm = Term::where('is_active', true)->first();
        
        if ($currentTerm) {
            // Registration deadline
            if ($currentTerm->registration_end && $currentTerm->registration_end->isFuture()) {
                $deadlines[] = [
                    'title' => __('ui.registration_deadline'),
                    'description' => __('ui.last_day_to_register'),
                    'date' => $currentTerm->registration_end,
                    'urgent' => $currentTerm->registration_end->diffInDays() <= 3,
                    'type' => 'registration',
                ];
            }

            // Add/Drop deadline
            if ($currentTerm->add_drop_deadline && $currentTerm->add_drop_deadline->isFuture()) {
                $deadlines[] = [
                    'title' => __('ui.add_drop_deadline'),
                    'description' => __('ui.last_day_to_add_drop'),
                    'date' => $currentTerm->add_drop_deadline,
                    'urgent' => $currentTerm->add_drop_deadline->diffInDays() <= 3,
                    'type' => 'add_drop',
                ];
            }

            // Term end
            if ($currentTerm->end_date && $currentTerm->end_date->isFuture()) {
                $deadlines[] = [
                    'title' => __('ui.term_end'),
                    'description' => __('ui.last_day_of_classes'),
                    'date' => $currentTerm->end_date,
                    'urgent' => false,
                    'type' => 'term_end',
                ];
            }
        }

        // Sort by date
        usort($deadlines, function ($a, $b) {
            return $a['date']->timestamp - $b['date']->timestamp;
        });

        return array_slice($deadlines, 0, 5); // Return only next 5
    }

    /**
     * Get latest announcements
     */
    protected function getAnnouncements(): array
    {
        // In a real implementation, fetch from announcements table
        // For now, return sample data
        return Cache::remember('student_announcements', 3600, function () {
            return [
                [
                    'title' => 'بداية التسجيل للفصل الدراسي القادم',
                    'excerpt' => 'يبدأ التسجيل يوم الأحد القادم في تمام الساعة 8 صباحاً',
                    'created_at' => now()->subDays(2),
                    'type' => 'registration',
                ],
                [
                    'title' => 'تحديث: مواعيد الاختبارات النهائية',
                    'excerpt' => 'تم نشر جدول الاختبارات النهائية للفصل الحالي',
                    'created_at' => now()->subDays(5),
                    'type' => 'exams',
                ],
                [
                    'title' => 'ورشة عمل: المهارات الأكاديمية',
                    'excerpt' => 'ندعوكم لحضور ورشة العمل يوم الأربعاء القادم',
                    'created_at' => now()->subWeek(),
                    'type' => 'event',
                ],
            ];
        });
    }

    /**
     * Get GPA trend for chart
     */
    protected function getGPATrend(Student $student): array
    {
        $termRecords = $student->termRecords()
            ->with('term')
            ->orderBy('term_id')
            ->take(6) // Last 6 terms
            ->get();

        $trend = [];
        foreach ($termRecords as $record) {
            $trend[] = [
                'term' => $record->term->name_ar ?? $record->term->name_en ?? 'Term ' . $record->term_id,
                'gpa' => (float) $record->term_gpa,
                'cumulative_gpa' => (float) $record->cumulative_gpa,
            ];
        }

        return $trend;
    }
}
