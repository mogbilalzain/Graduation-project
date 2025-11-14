<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\API\{
    StudentController,
    DepartmentController,
    ProgramController,
    CourseController,
    TermController,
    FacultyController,
    AdmissionController,
    EnrollmentController,
    GradeController,
    ReportController
};

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Admission public routes
Route::prefix('admissions')->group(function () {
    Route::post('/applications', [AdmissionController::class, 'store']);
});

// Protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Students
    Route::apiResource('students', StudentController::class);
    
    // Departments
    Route::apiResource('departments', DepartmentController::class);
    
    // Programs
    Route::apiResource('programs', ProgramController::class);
    
    // Courses
    Route::apiResource('courses', CourseController::class);
    
    // Terms
    Route::apiResource('terms', TermController::class);
    Route::get('/terms/active/current', [TermController::class, 'activeTerm']);
    
    // Faculty
    Route::apiResource('faculty', FacultyController::class);
    
    // Admissions
    Route::prefix('admissions')->group(function () {
        Route::get('/applications', [AdmissionController::class, 'index']);
        Route::get('/applications/{applicant}', [AdmissionController::class, 'show']);
        Route::put('/applications/{applicant}', [AdmissionController::class, 'update']);
        Route::delete('/applications/{applicant}', [AdmissionController::class, 'destroy']);
        Route::post('/applications/{applicant}/submit', [AdmissionController::class, 'submit']);
        Route::post('/applications/{applicant}/documents', [AdmissionController::class, 'uploadDocument']);
        Route::post('/applications/{applicant}/review', [AdmissionController::class, 'review']);
        Route::post('/documents/{document}/verify', [AdmissionController::class, 'verifyDocument']);
    });
    
    // Enrollments
    Route::prefix('enrollments')->group(function () {
        Route::get('/', [EnrollmentController::class, 'index']);
        Route::post('/', [EnrollmentController::class, 'store']);
        Route::get('/available-sections', [EnrollmentController::class, 'availableSections']);
        Route::get('/{enrollment}', [EnrollmentController::class, 'show']);
        Route::post('/{enrollment}/drop', [EnrollmentController::class, 'drop']);
        Route::post('/{enrollment}/withdraw', [EnrollmentController::class, 'withdraw']);
    });
    
    // Grades
    Route::prefix('grades')->group(function () {
        Route::get('/students/{student}', [GradeController::class, 'studentGrades']);
        Route::get('/course-sections/{courseSection}', [GradeController::class, 'courseSectionGrades']);
        Route::post('/enrollments/{enrollment}', [GradeController::class, 'enterGrade']);
        Route::post('/course-sections/{courseSection}/batch', [GradeController::class, 'batchEnterGrades']);
        Route::post('/students/{student}/calculate-gpa', [GradeController::class, 'calculateGPA']);
        Route::get('/enrollments/{enrollment}/history', [GradeController::class, 'gradeHistory']);
    });
    
    // Reports
    Route::prefix('reports')->group(function () {
        Route::get('/enrollments', [ReportController::class, 'enrollmentReport']);
        Route::get('/grades', [ReportController::class, 'gradeReport']);
        Route::get('/capacity', [ReportController::class, 'capacityReport']);
        Route::get('/applicants', [ReportController::class, 'applicantReport']);
        Route::get('/transcripts/{student}', [ReportController::class, 'studentTranscript']);
    });
});

