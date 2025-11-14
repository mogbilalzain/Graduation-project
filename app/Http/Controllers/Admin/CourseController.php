<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * TASK-012: Course CRUD Management with Prerequisites
 * Allows admin to create, read, update, and delete courses
 */
class CourseController extends Controller
{
    /**
     * Display a listing of courses
     */
    public function index(Request $request): View
    {
        $query = Course::query()->with('department');

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        // Filter by level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $courses = $query->latest()->paginate(20);
        $departments = Department::all();

        return view('admin.courses.index', compact('courses', 'departments'));
    }

    /**
     * Show the form for creating a new course
     */
    public function create(): View
    {
        $departments = Department::all();
        $allCourses = Course::all(); // For prerequisites selection
        
        return view('admin.courses.create', compact('departments', 'allCourses'));
    }

    /**
     * Store a newly created course
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:courses,code'],
            'department_id' => ['required', 'exists:departments,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'credits' => ['required', 'integer', 'min:1', 'max:6'],
            'level' => ['required', 'in:100,200,300,400,500,600'],
            'is_elective' => ['boolean'],
            'is_active' => ['boolean'],
            'prerequisites' => ['nullable', 'array'],
            'prerequisites.*' => ['exists:courses,id'],
            'min_grades' => ['nullable', 'array'],
            'min_grades.*' => ['nullable', 'numeric', 'min:0', 'max:4'],
        ]);

        $course = Course::create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'department_id' => $validated['department_id'],
            'description' => $validated['description'] ?? null,
            'credits' => $validated['credits'],
            'level' => $validated['level'],
            'is_elective' => $request->boolean('is_elective'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        // Attach prerequisites with minimum grades
        if ($request->filled('prerequisites')) {
            foreach ($request->prerequisites as $index => $prerequisiteId) {
                $minGrade = $request->min_grades[$index] ?? 2.00;
                $course->prerequisites()->attach($prerequisiteId, ['min_grade' => $minGrade]);
            }
        }

        return redirect()->route('admin.courses.index')
            ->with('success', __('Course created successfully.'));
    }

    /**
     * Display the specified course
     */
    public function show(Course $course): View
    {
        $course->load(['department', 'prerequisites', 'sections']);
        
        return view('admin.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified course
     */
    public function edit(Course $course): View
    {
        $departments = Department::all();
        $allCourses = Course::where('id', '!=', $course->id)->get(); // Exclude self
        $course->load('prerequisites');
        
        return view('admin.courses.edit', compact('course', 'departments', 'allCourses'));
    }

    /**
     * Update the specified course
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:courses,code,' . $course->id],
            'department_id' => ['required', 'exists:departments,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'credits' => ['required', 'integer', 'min:1', 'max:6'],
            'level' => ['required', 'in:100,200,300,400,500,600'],
            'is_elective' => ['boolean'],
            'is_active' => ['boolean'],
            'prerequisites' => ['nullable', 'array'],
            'prerequisites.*' => ['exists:courses,id', 'not_in:' . $course->id], // Prevent self-reference
            'min_grades' => ['nullable', 'array'],
            'min_grades.*' => ['nullable', 'numeric', 'min:0', 'max:4'],
        ]);

        $course->update([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'department_id' => $validated['department_id'],
            'description' => $validated['description'] ?? null,
            'credits' => $validated['credits'],
            'level' => $validated['level'],
            'is_elective' => $request->boolean('is_elective'),
            'is_active' => $request->boolean('is_active'),
        ]);

        // Sync prerequisites
        $course->prerequisites()->detach();
        if ($request->filled('prerequisites')) {
            foreach ($request->prerequisites as $index => $prerequisiteId) {
                $minGrade = $request->min_grades[$index] ?? 2.00;
                $course->prerequisites()->attach($prerequisiteId, ['min_grade' => $minGrade]);
            }
        }

        return redirect()->route('admin.courses.index')
            ->with('success', __('Course updated successfully.'));
    }

    /**
     * Remove the specified course
     */
    public function destroy(Course $course): RedirectResponse
    {
        // Check if course has sections
        if ($course->sections()->count() > 0) {
            return redirect()->route('admin.courses.index')
                ->with('error', __('Cannot delete course with existing sections.'));
        }

        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', __('Course deleted successfully.'));
    }
}

