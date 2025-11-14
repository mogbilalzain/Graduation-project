<?php

use App\Models\{User, Student, Program, Department};
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RoleAndPermissionSeeder']);
    $this->admin = User::where('email', 'admin@admission.edu')->first();
});

test('admin can create student', function () {
    $department = Department::factory()->create();
    $program = Program::factory()->create(['department_id' => $department->id]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->postJson('/api/students', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'date_of_birth' => '2000-01-01',
            'gender' => 'male',
            'program_id' => $program->id,
            'student_id' => 'STU2024001',
            'admission_year' => 2024,
        ]);

    $response->assertStatus(201)
        ->assertJsonStructure(['id', 'user_id', 'program_id', 'student_id']);
    
    $this->assertDatabaseHas('students', [
        'student_id' => 'STU2024001',
    ]);
});

test('can list all students', function () {
    $department = Department::factory()->create();
    $program = Program::factory()->create(['department_id' => $department->id]);
    Student::factory()->count(5)->create(['program_id' => $program->id]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->getJson('/api/students');

    $response->assertStatus(200)
        ->assertJsonStructure(['data', 'links', 'meta']);
});

test('can get single student', function () {
    $department = Department::factory()->create();
    $program = Program::factory()->create(['department_id' => $department->id]);
    $student = Student::factory()->create(['program_id' => $program->id]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->getJson("/api/students/{$student->id}");

    $response->assertStatus(200)
        ->assertJson(['id' => $student->id]);
});

test('can update student', function () {
    $department = Department::factory()->create();
    $program = Program::factory()->create(['department_id' => $department->id]);
    $student = Student::factory()->create(['program_id' => $program->id]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->putJson("/api/students/{$student->id}", [
            'status' => 'suspended',
        ]);

    $response->assertStatus(200);
    
    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'status' => 'suspended',
    ]);
});

test('can delete student', function () {
    $department = Department::factory()->create();
    $program = Program::factory()->create(['department_id' => $department->id]);
    $student = Student::factory()->create(['program_id' => $program->id]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->deleteJson("/api/students/{$student->id}");

    $response->assertStatus(204);
    
    $this->assertSoftDeleted('students', [
        'id' => $student->id,
    ]);
});

