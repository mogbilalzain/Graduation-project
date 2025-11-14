<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Term;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Terms", description="Term/Semester management endpoints")
 */
class TermController extends Controller
{
    public function index()
    {
        $terms = Term::orderBy('year', 'desc')
            ->orderBy('type')
            ->get();
        
        return response()->json($terms);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:terms',
            'type' => 'required|in:fall,spring,summer',
            'year' => 'required|integer|min:2000',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'registration_start_date' => 'required|date',
            'registration_end_date' => 'required|date|after:registration_start_date',
            'add_drop_deadline' => 'required|date',
            'is_active' => 'boolean',
        ]);

        $term = Term::create($validated);
        
        return response()->json($term, 201);
    }

    public function show(Term $term)
    {
        return response()->json($term->load(['courseSections.course', 'courseSections.faculty']));
    }

    public function update(Request $request, Term $term)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:50|unique:terms,code,' . $term->id,
            'type' => 'sometimes|in:fall,spring,summer',
            'year' => 'sometimes|integer|min:2000',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'registration_start_date' => 'sometimes|date',
            'registration_end_date' => 'sometimes|date|after:registration_start_date',
            'add_drop_deadline' => 'sometimes|date',
            'is_active' => 'boolean',
        ]);

        $term->update($validated);
        
        return response()->json($term);
    }

    public function destroy(Term $term)
    {
        $term->delete();
        return response()->json(null, 204);
    }

    public function activeTerm()
    {
        $term = Term::where('is_active', true)->first();
        
        if (!$term) {
            return response()->json(['message' => 'No active term found'], 404);
        }
        
        return response()->json($term);
    }
}

