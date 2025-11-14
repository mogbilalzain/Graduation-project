<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * TASK-011: Program CRUD Management
 * Allows admin to create, read, update, and delete academic programs
 */
class ProgramController extends Controller
{
    /**
     * Display a listing of programs
     */
    public function index(Request $request): View
    {
        $query = Program::query()->with('department')->withCount('students');

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $programs = $query->latest()->paginate(15);
        $departments = Department::all();

        return view('admin.programs.index', compact('programs', 'departments'));
    }

    /**
     * Show the form for creating a new program
     */
    public function create(): View
    {
        $departments = Department::all();
        
        return view('admin.programs.create', compact('departments'));
    }

    /**
     * Store a newly created program
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:programs,code'],
            'department_id' => ['required', 'exists:departments,id'],
            'degree_type' => ['required', 'in:diploma,bachelor,master,phd'],
            'duration_years' => ['required', 'integer', 'min:1', 'max:10'],
            'total_credits_required' => ['required', 'integer', 'min:30', 'max:300'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['boolean'],
        ]);

        Program::create($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', __('Program created successfully.'));
    }

    /**
     * Display the specified program
     */
    public function show(Program $program): View
    {
        $program->load(['department', 'students', 'courses']);
        
        return view('admin.programs.show', compact('program'));
    }

    /**
     * Show the form for editing the specified program
     */
    public function edit(Program $program): View
    {
        $departments = Department::all();
        
        return view('admin.programs.edit', compact('program', 'departments'));
    }

    /**
     * Update the specified program
     */
    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:programs,code,' . $program->id],
            'department_id' => ['required', 'exists:departments,id'],
            'degree_type' => ['required', 'in:diploma,bachelor,master,phd'],
            'duration_years' => ['required', 'integer', 'min:1', 'max:10'],
            'total_credits_required' => ['required', 'integer', 'min:30', 'max:300'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['boolean'],
        ]);

        $program->update($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', __('Program updated successfully.'));
    }

    /**
     * Remove the specified program
     */
    public function destroy(Program $program): RedirectResponse
    {
        // Check if program has students
        if ($program->students()->count() > 0) {
            return redirect()->route('admin.programs.index')
                ->with('error', __('Cannot delete program with enrolled students.'));
        }

        $program->delete();

        return redirect()->route('admin.programs.index')
            ->with('success', __('Program deleted successfully.'));
    }
}

