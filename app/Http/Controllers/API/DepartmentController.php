<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Departments", description="Department management endpoints")
 */
class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with(['headOfDepartment', 'programs', 'courses'])
            ->withCount(['programs', 'courses', 'faculty'])
            ->get();
        
        return response()->json($departments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments',
            'description' => 'nullable|string',
            'head_of_department_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
        ]);

        $department = Department::create($validated);
        
        return response()->json($department, 201);
    }

    public function show(Department $department)
    {
        return response()->json($department->load(['headOfDepartment', 'programs', 'courses', 'faculty']));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:50|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
            'head_of_department_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
        ]);

        $department->update($validated);
        
        return response()->json($department);
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return response()->json(null, 204);
    }
}

