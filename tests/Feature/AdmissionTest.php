<?php

use App\Models\{Applicant, Program, Term, Department};
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RoleAndPermissionSeeder']);
    $this->department = Department::factory()->create();
    $this->program = Program::factory()->create(['department_id' => $this->department->id]);
    $this->term = Term::factory()->create(['is_active' => true]);
});

test('can submit application', function () {
    $response = $this->postJson('/api/admissions/applications', [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.doe@example.com',
        'phone' => '1234567890',
        'date_of_birth' => '2000-01-01',
        'gender' => 'male',
        'nationality' => 'USA',
        'address' => '123 Main St',
        'program_id' => $this->program->id,
        'term_id' => $this->term->id,
        'high_school_name' => 'High School',
        'high_school_gpa' => 3.5,
        'high_school_graduation_year' => 2020,
        'personal_statement' => str_repeat('This is my personal statement. ', 20),
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure(['id', 'email', 'status']);
    
    $this->assertDatabaseHas('applicants', [
        'email' => 'john.doe@example.com',
        'status' => 'pending',
    ]);
});

test('applicant status changes when submitted', function () {
    $applicant = Applicant::factory()->create([
        'program_id' => $this->program->id,
        'term_id' => $this->term->id,
        'status' => 'pending',
    ]);

    $applicant->submit();
    
    $this->assertEquals('under_review', $applicant->status);
    $this->assertNotNull($applicant->submitted_at);
});

test('admin can accept applicant', function () {
    $admin = User::where('email', 'admin@admission.edu')->first();
    
    $applicant = Applicant::factory()->create([
        'program_id' => $this->program->id,
        'term_id' => $this->term->id,
        'status' => 'under_review',
    ]);

    $applicant->accept($admin->id, 'Excellent candidate');
    
    $this->assertEquals('accepted', $applicant->status);
    $this->assertEquals($admin->id, $applicant->reviewed_by);
    $this->assertEquals('Excellent candidate', $applicant->reviewer_notes);
});

test('admin can reject applicant', function () {
    $admin = User::where('email', 'admin@admission.edu')->first();
    
    $applicant = Applicant::factory()->create([
        'program_id' => $this->program->id,
        'term_id' => $this->term->id,
        'status' => 'under_review',
    ]);

    $applicant->reject($admin->id, 'Does not meet requirements');
    
    $this->assertEquals('rejected', $applicant->status);
    $this->assertEquals($admin->id, $applicant->reviewed_by);
});

test('can get full name attribute', function () {
    $applicant = Applicant::factory()->create([
        'program_id' => $this->program->id,
        'term_id' => $this->term->id,
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    $this->assertEquals('John Doe', $applicant->full_name);
});

