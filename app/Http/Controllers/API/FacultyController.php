<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * @OA\Tag(name="Faculty", description="Faculty management endpoints")
 */
class FacultyController extends Controller
{
    public function index()
    {
        $faculty = Faculty::with(['user', 'department'])
            ->get();
        
        return response()->json($faculty);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'department_id' => 'required|exists:departments,id',
            'employee_id' => 'required|string|unique:faculty,employee_id',
            'rank' => 'required|in:instructor,assistant_professor,associate_professor,professor',
            'specialization' => 'nullable|string',
            'hire_date' => 'required|date',
            'office_location' => 'nullable|string',
            'office_hours' => 'nullable|string',
        ]);

        // Create user
        // Note: Don't use Hash::make() - User model has 'password' => 'hashed' cast
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // Will be auto-hashed by model cast
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
        ]);

        $user->assignRole('faculty');

        // Create faculty
        $faculty = Faculty::create([
            'user_id' => $user->id,
            'department_id' => $validated['department_id'],
            'employee_id' => $validated['employee_id'],
            'rank' => $validated['rank'],
            'specialization' => $validated['specialization'] ?? null,
            'hire_date' => $validated['hire_date'],
            'office_location' => $validated['office_location'] ?? null,
            'office_hours' => $validated['office_hours'] ?? null,
            'is_active' => true,
        ]);

        return response()->json($faculty->load(['user', 'department']), 201);
    }

    public function show(Faculty $faculty)
    {
        return response()->json($faculty->load(['user', 'department', 'courseSections.course']));
    }

    public function update(Request $request, Faculty $faculty)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $faculty->user_id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'department_id' => 'sometimes|exists:departments,id',
            'rank' => 'sometimes|in:instructor,assistant_professor,associate_professor,professor',
            'specialization' => 'nullable|string',
            'office_location' => 'nullable|string',
            'office_hours' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Update user
        if (isset($validated['name']) || isset($validated['email']) || isset($validated['phone']) || isset($validated['address'])) {
            $faculty->user->update(array_filter([
                'name' => $validated['name'] ?? null,
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
            ]));
        }

        // Update faculty
        $faculty->update(array_filter([
            'department_id' => $validated['department_id'] ?? null,
            'rank' => $validated['rank'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'office_location' => $validated['office_location'] ?? null,
            'office_hours' => $validated['office_hours'] ?? null,
            'is_active' => $validated['is_active'] ?? null,
        ]));

        return response()->json($faculty->load(['user', 'department']));
    }

    public function destroy(Faculty $faculty)
    {
        $faculty->delete();
        return response()->json(null, 204);
    }
}

