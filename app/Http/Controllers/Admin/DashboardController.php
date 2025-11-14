<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Program;
use App\Models\Student;
use App\Models\Term;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard with statistics
     */
    public function index()
    {
        // Today's Sales Summary (adapted for academic context)
        $todayStats = [
            'total_sales' => Student::whereDate('created_at', today())->count(),
            'total_orders' => Enrollment::whereDate('created_at', today())->count(),
            'products_sold' => Course::where('is_active', true)->count(),
            'new_customers' => User::whereDate('created_at', today())->count(),
        ];

        // Calculate trends
        $yesterdayStudents = Student::whereDate('created_at', today()->subDay())->count();
        $yesterdayEnrollments = Enrollment::whereDate('created_at', today()->subDay())->count();
        
        $todayStats['sales_trend'] = $yesterdayStudents > 0 
            ? round((($todayStats['total_sales'] - $yesterdayStudents) / $yesterdayStudents) * 100, 1)
            : 0;
        $todayStats['orders_trend'] = $yesterdayEnrollments > 0
            ? round((($todayStats['total_orders'] - $yesterdayEnrollments) / $yesterdayEnrollments) * 100, 1)
            : 0;

        // Total Revenue (Weekly Enrollments)
        $weeklyRevenue = $this->getWeeklyEnrollments();

        // Customer Satisfaction (Student Performance)
        $customerSatisfaction = $this->getStudentPerformance();

        // Target vs Reality (Enrollment Goals)
        $targetReality = $this->getEnrollmentTargets();

        // Top Products (Popular Courses)
        $topProducts = $this->getTopCourses();

        // Sales Mapping by Country (Students by Department)
        $salesByCountry = $this->getStudentsByDepartment();

        // Volume vs Service Level (Enrollments vs Capacity)
        $volumeService = $this->getEnrollmentCapacity();

        // Visitor Insights (Monthly Trends)
        $visitorInsights = $this->getMonthlyTrends();

        return view('admin.dashboard', compact(
            'todayStats',
            'weeklyRevenue',
            'customerSatisfaction',
            'targetReality',
            'topProducts',
            'salesByCountry',
            'volumeService',
            'visitorInsights'
        ));
    }

    /**
     * Get weekly enrollment data
     */
    protected function getWeeklyEnrollments()
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $data = [];

        foreach ($days as $day) {
            $date = now()->startOfWeek()->addDays(array_search($day, $days));
            
            $data[$day] = [
                'online' => Enrollment::whereDate('created_at', $date)
                    ->where('status', 'registered')
                    ->count(),
                'offline' => Enrollment::whereDate('created_at', $date)
                    ->where('status', 'completed')
                    ->count(),
            ];
        }

        return $data;
    }

    /**
     * Get student performance metrics
     */
    protected function getStudentPerformance()
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = [
                'month' => $month->format('M'),
                'last_month' => Student::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->where('cumulative_gpa', '>=', 3.0)
                    ->count(),
                'this_month' => Student::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->where('cumulative_gpa', '>=', 3.5)
                    ->count(),
            ];
        }

        return $months;
    }

    /**
     * Get enrollment targets vs reality
     */
    protected function getEnrollmentTargets()
    {
        $months = ['March', 'April', 'May', 'June', 'July'];
        $data = [];

        foreach ($months as $index => $month) {
            $monthNumber = now()->startOfYear()->addMonths($index + 2)->month;
            
            $reality = Enrollment::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $monthNumber)
                ->count();
            
            $target = $reality + rand(50, 200); // Simulated target
            
            $data[$month] = [
                'reality' => $reality,
                'target' => $target,
            ];
        }

        return $data;
    }

    /**
     * Get top courses by enrollment
     */
    protected function getTopCourses()
    {
        return Course::select('courses.*')
            ->join('course_sections', 'courses.id', '=', 'course_sections.course_id')
            ->join('enrollments', 'course_sections.id', '=', 'enrollments.course_section_id')
            ->groupBy('courses.id', 'courses.name', 'courses.code', 
                     'courses.description', 'courses.credits', 'courses.level',
                     'courses.is_elective', 'courses.department_id', 'courses.is_active', 
                     'courses.created_at', 'courses.updated_at', 'courses.deleted_at')
            ->selectRaw('COUNT(enrollments.id) as enrollment_count')
            ->orderByDesc('enrollment_count')
            ->limit(4)
            ->get()
            ->map(function ($course, $index) {
                return [
                    'rank' => $index + 1,
                    'name' => $course->name,
                    'popularity' => min(100, $course->enrollment_count * 5),
                    'sales' => $course->enrollment_count,
                ];
            });
    }

    /**
     * Get students distribution by department
     */
    protected function getStudentsByDepartment()
    {
        return Department::select('departments.name', 'departments.code')
            ->join('programs', 'departments.id', '=', 'programs.department_id')
            ->join('students', 'programs.id', '=', 'students.program_id')
            ->groupBy('departments.id', 'departments.name', 'departments.code', 
                     'departments.description', 'departments.head_of_department_id', 
                     'departments.is_active', 'departments.created_at', 
                     'departments.updated_at', 'departments.deleted_at')
            ->selectRaw('COUNT(students.id) as student_count')
            ->orderByDesc('student_count')
            ->limit(5)
            ->get()
            ->map(function ($dept) {
                return [
                    'name' => $dept->name,
                    'code' => $dept->code,
                    'count' => $dept->student_count,
                ];
            });
    }

    /**
     * Get enrollment capacity metrics
     */
    protected function getEnrollmentCapacity()
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $enrollments = Enrollment::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            
            $months[] = [
                'month' => $month->format('M'),
                'volume' => $enrollments,
                'service' => max(0, $enrollments - rand(50, 150)),
            ];
        }

        return $months;
    }

    /**
     * Get monthly visitor trends
     */
    protected function getMonthlyTrends()
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $data = [];

        foreach ($months as $index => $month) {
            $monthNumber = $index + 1;
            
            $data[$month] = [
                'loyal' => Student::whereYear('created_at', now()->year)
                    ->whereMonth('created_at', $monthNumber)
                    ->where('cumulative_gpa', '>=', 3.5)
                    ->count(),
                'new' => Student::whereYear('created_at', now()->year)
                    ->whereMonth('created_at', $monthNumber)
                    ->where('cumulative_gpa', '<', 3.5)
                    ->count(),
                'unique' => User::whereYear('created_at', now()->year)
                    ->whereMonth('created_at', $monthNumber)
                    ->count(),
            ];
        }

        return $data;
    }
}

