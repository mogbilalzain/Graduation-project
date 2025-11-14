<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Programs", description="Program management endpoints")
 */
class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::with(['department'])
            ->withCount(['students'])
            ->get();
        
        return response()->json($programs);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:programs',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string',
            'degree_type' => 'required|in:bachelor,master,phd,diploma',
            'duration_years' => 'required|integer|min:1',
            'total_credits_required' => 'required|integer|min:1',
            'min_gpa' => 'required|numeric|min:0|max:4',
            'is_active' => 'boolean',
        ]);

        $program = Program::create($validated);
        
        return response()->json($program, 201);
    }

    public function show(Program $program)
    {
        return response()->json($program->load(['department', 'students']));
    }

    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:50|unique:programs,code,' . $program->id,
            'department_id' => 'sometimes|exists:departments,id',
            'description' => 'nullable|string',
            'degree_type' => 'sometimes|in:bachelor,master,phd,diploma',
            'duration_years' => 'sometimes|integer|min:1',
            'total_credits_required' => 'sometimes|integer|min:1',
            'min_gpa' => 'sometimes|numeric|min:0|max:4',
            'is_active' => 'boolean',
        ]);

        $program->update($validated);
        
        return response()->json($program);
    }

    public function destroy(Program $program)
    {
        $program->delete();
        return response()->json(null, 204);
    }
}

