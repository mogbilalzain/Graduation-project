<?php

use App\Models\{User, Student, Enrollment, CourseSection, Course, Term, Department, Program};
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RoleAndPermissionSeeder']);
    $this->admin = User::where('email', 'admin@admission.edu')->first();
    
    // Setup test data
    $this->department = Department::factory()->create();
    $this->program = Program::factory()->create(['department_id' => $this->department->id]);
    $this->course = Course::factory()->create(['department_id' => $this->department->id]);
    $this->term = Term::factory()->create([
        'is_active' => true,
        'registration_start_date' => now()->subDays(5),
        'registration_end_date' => now()->addDays(5),
        'add_drop_deadline' => now()->addDays(10),
    ]);
    $this->courseSection = CourseSection::factory()->create([
        'course_id' => $this->course->id,
        'term_id' => $this->term->id,
        'capacity' => 30,
        'enrolled_count' => 0,
    ]);
    $this->student = Student::factory()->create([
        'program_id' => $this->program->id,
        'status' => 'active',
        'cumulative_gpa' => 3.0,
    ]);
});

test('student can enroll in course', function () {
    $response = $this->actingAs($this->admin, 'sanctum')
        ->postJson('/api/enrollments', [
            'student_id' => $this->student->id,
            'course_section_id' => $this->courseSection->id,
            'term_id' => $this->term->id,
        ]);

    $response->assertStatus(201)
        ->assertJsonStructure(['id', 'student_id', 'course_section_id', 'status']);
    
    $this->assertDatabaseHas('enrollments', [
        'student_id' => $this->student->id,
        'course_section_id' => $this->courseSection->id,
        'status' => 'enrolled',
    ]);
});

test('cannot enroll in full course', function () {
    $this->courseSection->update([
        'capacity' => 1,
        'enrolled_count' => 1,
    ]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->postJson('/api/enrollments', [
            'student_id' => $this->student->id,
            'course_section_id' => $this->courseSection->id,
            'term_id' => $this->term->id,
        ]);

    $response->assertStatus(400)
        ->assertJson(['message' => 'Course section is full']);
});

test('cannot enroll twice in same course', function () {
    Enrollment::factory()->create([
        'student_id' => $this->student->id,
        'course_section_id' => $this->courseSection->id,
        'term_id' => $this->term->id,
        'status' => 'enrolled',
    ]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->postJson('/api/enrollments', [
            'student_id' => $this->student->id,
            'course_section_id' => $this->courseSection->id,
            'term_id' => $this->term->id,
        ]);

    $response->assertStatus(400)
        ->assertJson(['message' => 'Student is already enrolled in this course section']);
});

test('student can drop course during add drop period', function () {
    $enrollment = Enrollment::factory()->create([
        'student_id' => $this->student->id,
        'course_section_id' => $this->courseSection->id,
        'term_id' => $this->term->id,
        'status' => 'enrolled',
    ]);

    $this->courseSection->update(['enrolled_count' => 1]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->postJson("/api/enrollments/{$enrollment->id}/drop");

    $response->assertStatus(200);
    
    $this->assertDatabaseHas('enrollments', [
        'id' => $enrollment->id,
        'status' => 'dropped',
    ]);
    
    $this->assertEquals(0, $this->courseSection->fresh()->enrolled_count);
});

test('can get available sections for term', function () {
    $response = $this->actingAs($this->admin, 'sanctum')
        ->getJson("/api/enrollments/available-sections?term_id={$this->term->id}");

    $response->assertStatus(200)
        ->assertJsonCount(1);
});

