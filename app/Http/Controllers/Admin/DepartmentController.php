<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * TASK-010: Department CRUD Management
 * Allows admin to create, read, update, and delete departments
 */
class DepartmentController extends Controller
{
    /**
     * Display a listing of departments
     */
    public function index(Request $request): View
    {
        $query = Department::query()->withCount('programs');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $departments = $query->latest()->paginate(15);

        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new department
     */
    public function create(): View
    {
        $users = User::role('admin')->get();
        
        return view('admin.departments.create', compact('users'));
    }

    /**
     * Store a newly created department
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code'],
            'description' => ['nullable', 'string', 'max:1000'],
            'head_of_department_id' => ['nullable', 'exists:users,id'],
        ]);

        Department::create($validated);

        return redirect()->route('admin.departments.index')
            ->with('success', __('Department created successfully.'));
    }

    /**
     * Display the specified department
     */
    public function show(Department $department): View
    {
        $department->load(['programs', 'courses', 'headOfDepartment']);
        
        return view('admin.departments.show', compact('department'));
    }

    /**
     * Show the form for editing the specified department
     */
    public function edit(Department $department): View
    {
        $users = User::role('admin')->get();
        
        return view('admin.departments.edit', compact('department', 'users'));
    }

    /**
     * Update the specified department
     */
    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code,' . $department->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'head_of_department_id' => ['nullable', 'exists:users,id'],
        ]);

        $department->update($validated);

        return redirect()->route('admin.departments.index')
            ->with('success', __('Department updated successfully.'));
    }

    /**
     * Remove the specified department
     */
    public function destroy(Department $department): RedirectResponse
    {
        // Check if department has programs
        if ($department->programs()->count() > 0) {
            return redirect()->route('admin.departments.index')
                ->with('error', __('Cannot delete department with associated programs.'));
        }

        $department->delete();

        return redirect()->route('admin.departments.index')
            ->with('success', __('Department deleted successfully.'));
    }
}

