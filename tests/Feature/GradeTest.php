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
    $this->course = Course::factory()->create(['department_id' => $this->department->id, 'credits' => 3]);
    $this->term = Term::factory()->create(['is_active' => true]);
    $this->courseSection = CourseSection::factory()->create([
        'course_id' => $this->course->id,
        'term_id' => $this->term->id,
    ]);
    $this->student = Student::factory()->create([
        'program_id' => $this->program->id,
        'status' => 'active',
    ]);
    $this->enrollment = Enrollment::factory()->create([
        'student_id' => $this->student->id,
        'course_section_id' => $this->courseSection->id,
        'term_id' => $this->term->id,
        'status' => 'enrolled',
    ]);
});

test('can enter grade for enrollment', function () {
    $response = $this->actingAs($this->admin, 'sanctum')
        ->postJson("/api/grades/enrollments/{$this->enrollment->id}", [
            'grade' => 85,
        ]);

    $response->assertStatus(200);
    
    $this->assertDatabaseHas('enrollments', [
        'id' => $this->enrollment->id,
        'grade' => 85,
        'letter_grade' => 'A-',
        'status' => 'completed',
    ]);
});

test('grade is correctly converted to letter grade', function () {
    $this->enrollment->assignGrade(92, $this->admin->id);
    
    $this->assertEquals('A', $this->enrollment->letter_grade);
    $this->assertEquals(4.00, $this->enrollment->grade_points);
});

test('can calculate student GPA', function () {
    // Complete the enrollment with a grade
    $this->enrollment->update([
        'status' => 'completed',
        'grade' => 85,
        'letter_grade' => 'A-',
        'grade_points' => 3.70,
    ]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->postJson("/api/grades/students/{$this->student->id}/calculate-gpa", [
            'term_id' => $this->term->id,
        ]);

    $response->assertStatus(200);
    
    $student = $this->student->fresh();
    $this->assertEquals(3.70, $student->cumulative_gpa);
    $this->assertEquals(3, $student->total_credits_earned);
});

test('can get student grades', function () {
    $this->enrollment->update([
        'status' => 'completed',
        'grade' => 85,
        'letter_grade' => 'A-',
        'grade_points' => 3.70,
    ]);

    $response = $this->actingAs($this->admin, 'sanctum')
        ->getJson("/api/grades/students/{$this->student->id}");

    $response->assertStatus(200)
        ->assertJsonStructure(['student', 'enrollments', 'cumulative_gpa']);
});

test('can get course section grades', function () {
    $response = $this->actingAs($this->admin, 'sanctum')
        ->getJson("/api/grades/course-sections/{$this->courseSection->id}");

    $response->assertStatus(200)
        ->assertJsonStructure(['course_section', 'enrollments']);
});

test('grade history is tracked', function () {
    $this->enrollment->assignGrade(85, $this->admin->id);
    
    $this->assertDatabaseHas('grade_history', [
        'enrollment_id' => $this->enrollment->id,
        'grade' => 85,
        'entered_by' => $this->admin->id,
    ]);
});

