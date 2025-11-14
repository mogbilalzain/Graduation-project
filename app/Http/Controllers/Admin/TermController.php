<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Term;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * TASK-013: Terms (Academic Periods) Management
 * Allows admin to create and manage academic terms with registration windows
 */
class TermController extends Controller
{
    /**
     * Display a listing of terms
     */
    public function index(Request $request): View
    {
        $query = Term::query()->withCount('courseSections');

        // Filter by year
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $terms = $query->latest('year')->latest('type')->paginate(15);
        
        // Get unique years for filter
        $years = Term::distinct()->pluck('year')->sort()->reverse();

        return view('admin.terms.index', compact('terms', 'years'));
    }

    /**
     * Show the form for creating a new term
     */
    public function create(): View
    {
        return view('admin.terms.create');
    }

    /**
     * Store a newly created term
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:terms,code'],
            'type' => ['required', 'in:fall,spring,summer'],
            'year' => ['required', 'integer', 'min:2020', 'max:2099'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'registration_start_date' => ['required', 'date', 'before:start_date'],
            'registration_end_date' => ['required', 'date', 'after:registration_start_date', 'before:end_date'],
            'add_drop_deadline' => ['required', 'date', 'after:start_date', 'before:end_date'],
            'is_active' => ['boolean'],
        ]);

        // If setting as active, deactivate all other terms
        if ($request->boolean('is_active')) {
            Term::where('is_active', true)->update(['is_active' => false]);
        }

        Term::create($validated);

        return redirect()->route('admin.terms.index')
            ->with('success', __('Term created successfully.'));
    }

    /**
     * Display the specified term
     */
    public function show(Term $term): View
    {
        $term->load(['courseSections.course', 'enrollments']);
        
        // Calculate statistics
        $stats = [
            'total_sections' => $term->courseSections()->count(),
            'total_enrollments' => $term->enrollments()->count(),
            'active_students' => $term->enrollments()->distinct('student_id')->count(),
        ];

        return view('admin.terms.show', compact('term', 'stats'));
    }

    /**
     * Show the form for editing the specified term
     */
    public function edit(Term $term): View
    {
        return view('admin.terms.edit', compact('term'));
    }

    /**
     * Update the specified term
     */
    public function update(Request $request, Term $term): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:terms,code,' . $term->id],
            'type' => ['required', 'in:fall,spring,summer'],
            'year' => ['required', 'integer', 'min:2020', 'max:2099'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'registration_start_date' => ['required', 'date', 'before:start_date'],
            'registration_end_date' => ['required', 'date', 'after:registration_start_date', 'before:end_date'],
            'add_drop_deadline' => ['required', 'date', 'after:start_date', 'before:end_date'],
            'is_active' => ['boolean'],
        ]);

        // If setting as active, deactivate all other terms
        if ($request->boolean('is_active') && !$term->is_active) {
            Term::where('is_active', true)->update(['is_active' => false]);
        }

        $term->update($validated);

        return redirect()->route('admin.terms.index')
            ->with('success', __('Term updated successfully.'));
    }

    /**
     * Remove the specified term
     */
    public function destroy(Term $term): RedirectResponse
    {
        // Check if term has course sections
        if ($term->courseSections()->count() > 0) {
            return redirect()->route('admin.terms.index')
                ->with('error', __('Cannot delete term with existing course sections.'));
        }

        $term->delete();

        return redirect()->route('admin.terms.index')
            ->with('success', __('Term deleted successfully.'));
    }

    /**
     * Toggle term active status
     */
    public function toggleActive(Term $term): RedirectResponse
    {
        if (!$term->is_active) {
            // Deactivate all other terms
            Term::where('is_active', true)->update(['is_active' => false]);
            $term->update(['is_active' => true]);
            $message = __('Term activated successfully.');
        } else {
            $term->update(['is_active' => false]);
            $message = __('Term deactivated successfully.');
        }

        return redirect()->back()->with('success', $message);
    }
}

