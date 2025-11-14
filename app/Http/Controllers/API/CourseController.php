<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Courses", description="Course management endpoints")
 */
class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with(['department', 'prerequisites'])
            ->get();
        
        return response()->json($courses);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:courses',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:6',
            'level' => 'required|in:100,200,300,400,500,600',
            'is_elective' => 'boolean',
            'is_active' => 'boolean',
            'prerequisites' => 'nullable|array',
            'prerequisites.*.course_id' => 'required|exists:courses,id',
            'prerequisites.*.min_grade' => 'required|numeric|min:0|max:4',
        ]);

        $course = Course::create($validated);

        // Attach prerequisites if provided
        if (!empty($validated['prerequisites'])) {
            foreach ($validated['prerequisites'] as $prerequisite) {
                $course->prerequisites()->attach($prerequisite['course_id'], [
                    'min_grade' => $prerequisite['min_grade']
                ]);
            }
        }
        
        return response()->json($course->load('prerequisites'), 201);
    }

    public function show(Course $course)
    {
        return response()->json($course->load(['department', 'prerequisites', 'requiredFor', 'courseSections']));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:50|unique:courses,code,' . $course->id,
            'department_id' => 'sometimes|exists:departments,id',
            'description' => 'nullable|string',
            'credits' => 'sometimes|integer|min:1|max:6',
            'level' => 'sometimes|in:100,200,300,400,500,600',
            'is_elective' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $course->update($validated);
        
        return response()->json($course);
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json(null, 204);
    }
}

