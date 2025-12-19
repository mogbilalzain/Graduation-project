<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * @OA\Tag(name="Students", description="Student management endpoints")
 */
class StudentController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/students",
     *     tags={"Students"},
     *     summary="Get all students",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="List of students")
     * )
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $students = Student::with(['user', 'program.department'])
            ->paginate($perPage);

        return response()->json($students);
    }

    /**
     * @OA\Post(
     *     path="/api/students",
     *     tags={"Students"},
     *     summary="Create new student",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=201, description="Student created successfully")
     * )
     */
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
            'program_id' => 'required|exists:programs,id',
            'student_id' => 'required|string|unique:students,student_id',
            'admission_year' => 'required|integer|min:2000',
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

        $user->assignRole('student');

        // Create student
        $student = Student::create([
            'user_id' => $user->id,
            'program_id' => $validated['program_id'],
            'student_id' => $validated['student_id'],
            'admission_year' => $validated['admission_year'],
            'status' => 'active',
        ]);

        return response()->json($student->load(['user', 'program']), 201);
    }

    /**
     * @OA\Get(
     *     path="/api/students/{id}",
     *     tags={"Students"},
     *     summary="Get student by ID",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Student details")
     * )
     */
    public function show(Student $student)
    {
        return response()->json($student->load(['user', 'program.department', 'enrollments.courseSection.course']));
    }

    /**
     * @OA\Put(
     *     path="/api/students/{id}",
     *     tags={"Students"},
     *     summary="Update student",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Student updated successfully")
     * )
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $student->user_id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'date_of_birth' => 'sometimes|date',
            'gender' => 'sometimes|in:male,female,other',
            'program_id' => 'sometimes|exists:programs,id',
            'status' => 'sometimes|in:active,graduated,suspended,withdrawn',
        ]);

        // Update user
        if (isset($validated['name']) || isset($validated['email']) || isset($validated['phone']) || 
            isset($validated['address']) || isset($validated['date_of_birth']) || isset($validated['gender'])) {
            $student->user->update(array_filter([
                'name' => $validated['name'] ?? null,
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
            ]));
        }

        // Update student
        $student->update(array_filter([
            'program_id' => $validated['program_id'] ?? null,
            'status' => $validated['status'] ?? null,
        ]));

        return response()->json($student->load(['user', 'program']));
    }

    /**
     * @OA\Delete(
     *     path="/api/students/{id}",
     *     tags={"Students"},
     *     summary="Delete student",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Student deleted successfully")
     * )
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(null, 204);
    }
}

