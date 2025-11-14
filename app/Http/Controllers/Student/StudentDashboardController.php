<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Handle student dashboard functionality
 * Displays student summary, announcements, and quick actions
 */
class StudentDashboardController extends Controller
{
    /**
     * Display the student dashboard
     */
    public function index(): View
    {
        $user = Auth::user();
        $student = $user->student;

        // Get enrollment data
        $currentEnrollments = $student->enrollments()
            ->where('status', 'enrolled')
            ->with(['courseSection.course', 'courseSection.term'])
            ->get();

        // Calculate statistics
        $stats = [
            'total_credits' => $student->total_credits_earned ?? 0,
            'gpa' => $student->cumulative_gpa ?? 0.00,
            'current_courses' => $currentEnrollments->count(),
            'status' => $student->status,
        ];

        // Get recent activity/announcements (placeholder for now)
        $announcements = $this->getRecentAnnouncements();

        return view('student.dashboard', compact('student', 'stats', 'currentEnrollments', 'announcements'));
    }

    /**
     * Get student summary data (API endpoint)
     */
    public function summary(): JsonResponse
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student record not found'
            ], 404);
        }

        $data = [
            'success' => true,
            'data' => [
                'student_id' => $student->student_id,
                'full_name' => $student->full_name,
                'email' => $user->email,
                'program' => $student->program->name ?? 'N/A',
                'admission_year' => $student->admission_year,
                'status' => $student->status,
                'gpa' => number_format($student->cumulative_gpa, 2),
                'total_credits_earned' => $student->total_credits_earned,
                'total_credits_attempted' => $student->total_credits_attempted,
                'current_enrollments_count' => $student->enrollments()
                    ->where('status', 'enrolled')
                    ->count(),
            ]
        ];

        return response()->json($data);
    }

    /**
     * Get recent announcements (placeholder)
     * TODO: Implement proper announcements system
     */
    private function getRecentAnnouncements(): array
    {
        return [
            [
                'title' => __('Welcome to the new semester!'),
                'message' => __('Registration for the new semester is now open. Please register before the deadline.'),
                'date' => now()->subDays(2)->format('Y-m-d'),
                'type' => 'info'
            ],
            [
                'title' => __('Important: Exam Schedule Released'),
                'message' => __('The final exam schedule has been published. Check your courses for details.'),
                'date' => now()->subDays(5)->format('Y-m-d'),
                'type' => 'warning'
            ],
        ];
    }
}

