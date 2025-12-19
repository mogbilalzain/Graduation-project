<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\StudentLoginController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Student\RegistrationController;
use App\Http\Controllers\Student\ScheduleController;
use App\Http\Controllers\Student\TranscriptController;
use App\Http\Controllers\Registrar\StudentRegistrationController;
use App\Http\Controllers\Instructor\GradeEntryController;
use Illuminate\Support\Facades\App;

// Language switcher
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
        App::setLocale($locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/', function () {
    return view('landing');
})->name('landing');

// Unified Login Page (for both students and staff)
Route::middleware('guest')->get('/login', function () {
    return view('auth.unified-login');
})->name('login');

// Old welcome page (if needed)
Route::get('/welcome-old', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Public Admission Application Routes (TASK-007 - Phase 5)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admission\ApplicationController;

Route::prefix('apply')->name('applicant.')->group(function () {
    Route::get('/', [ApplicationController::class, 'create'])->name('create');
    Route::post('/save-draft', [ApplicationController::class, 'saveDraft'])->name('save_draft');
    Route::post('/submit', [ApplicationController::class, 'submit'])->name('store');
    Route::post('/upload-document', [ApplicationController::class, 'uploadDocument'])->name('upload_document');
    Route::get('/status/{applicationNumber}', [ApplicationController::class, 'status'])->name('status');
});

/*
|--------------------------------------------------------------------------
| Student Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('student')->name('student.')->group(function () {
    // Guest routes (login form and login submission)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [StudentLoginController::class, 'showLoginForm'])
            ->name('login');
        
        Route::post('/login', [StudentLoginController::class, 'login'])
            ->middleware('throttle:5,1'); // 5 attempts per minute
    });
    
    // Authenticated student routes
    Route::middleware(['auth', \App\Http\Middleware\EnsureStudentRole::class])->group(function () {
        Route::post('/logout', [StudentLoginController::class, 'logout'])
            ->name('logout');
        
        // Dashboard (Phase 6)
        Route::get('/dashboard', [\App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [\App\Http\Controllers\Student\DashboardController::class, 'quickStats'])->name('dashboard.stats');
        Route::get('/dashboard/deadlines', [\App\Http\Controllers\Student\DashboardController::class, 'upcomingDeadlines'])->name('dashboard.deadlines');
        Route::get('/dashboard/announcements', [\App\Http\Controllers\Student\DashboardController::class, 'announcements'])->name('dashboard.announcements');
        
        // Profile (Phase 6)
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Student\ProfileController::class, 'show'])->name('show');
            Route::get('/edit', [\App\Http\Controllers\Student\ProfileController::class, 'edit'])->name('edit');
            Route::put('/update', [\App\Http\Controllers\Student\ProfileController::class, 'update'])->name('update');
            Route::post('/photo', [\App\Http\Controllers\Student\ProfileController::class, 'updatePhoto'])->name('photo');
            Route::post('/document', [\App\Http\Controllers\Student\ProfileController::class, 'updateDocument'])->name('document');
            Route::put('/password', [\App\Http\Controllers\Student\ProfileController::class, 'changePassword'])->name('password');
            Route::get('/download/{type}', [\App\Http\Controllers\Student\ProfileController::class, 'downloadDocument'])->name('download');
        });
        
        // Course Registration (Phase 7) ✅
        Route::prefix('registration')->name('registration.')->group(function () {
            Route::get('/', [RegistrationController::class, 'index'])->name('index');
            Route::get('/my-courses', [RegistrationController::class, 'myEnrollments'])->name('my-courses');
            Route::post('/enroll/{section}', [RegistrationController::class, 'enroll'])->name('enroll');
            Route::post('/drop/{enrollment}', [RegistrationController::class, 'drop'])->name('drop');
            Route::post('/join-waitlist/{section}', [RegistrationController::class, 'joinWaitlist'])->name('join_waitlist');
            Route::post('/leave-waitlist/{waitlist}', [RegistrationController::class, 'leaveWaitlist'])->name('leave_waitlist');
            Route::get('/check-prerequisites/{section}', [RegistrationController::class, 'checkPrerequisites'])->name('check-prerequisites');
        });
        
        // Student Schedule (Phase 7) ✅
        Route::prefix('schedule')->name('schedule.')->group(function () {
            Route::get('/', [ScheduleController::class, 'index'])->name('index');
            Route::get('/calendar', [ScheduleController::class, 'calendar'])->name('calendar');
            Route::get('/timeline', [ScheduleController::class, 'timeline'])->name('timeline');
            Route::get('/export-pdf', [ScheduleController::class, 'exportPdf'])->name('export-pdf');
            Route::get('/export-ics', [ScheduleController::class, 'exportIcs'])->name('export-ics');
        });
        
        // Grades & Progress (Phase 8) ✅
        Route::prefix('grades')->name('grades.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Student\GradesController::class, 'index'])->name('index');
            Route::get('/calculator', [\App\Http\Controllers\Student\GradesController::class, 'calculator'])->name('calculator');
            Route::post('/calculate-whatif', [\App\Http\Controllers\Student\GradesController::class, 'calculateWhatIf'])->name('calculate_whatif');
            Route::get('/degree-audit', [\App\Http\Controllers\Student\GradesController::class, 'degreeAudit'])->name('degree_audit');
            Route::get('/academic-standing', [\App\Http\Controllers\Student\GradesController::class, 'academicStanding'])->name('academic_standing');
            Route::get('/gpa-trend', [\App\Http\Controllers\Student\GradesController::class, 'gpaTrend'])->name('gpa_trend');
        });
        
        // Graduation (Phase 9) ✅
        Route::prefix('graduation')->name('graduation.')->group(function () {
            Route::get('/check-eligibility', [\App\Http\Controllers\Student\GraduationController::class, 'checkEligibility'])->name('check-eligibility');
            Route::get('/apply', [\App\Http\Controllers\Student\GraduationController::class, 'createApplication'])->name('create-application');
            Route::post('/apply', [\App\Http\Controllers\Student\GraduationController::class, 'storeApplication'])->name('store-application');
            Route::get('/application/{id}', [\App\Http\Controllers\Student\GraduationController::class, 'showApplication'])->name('show-application');
            Route::get('/transcript', [\App\Http\Controllers\Student\GraduationController::class, 'transcript'])->name('transcript');
            Route::get('/transcript/download', [\App\Http\Controllers\Student\GraduationController::class, 'downloadTranscript'])->name('download-transcript');
            Route::get('/diploma/download', [\App\Http\Controllers\Student\GraduationController::class, 'downloadDiploma'])->name('download-diploma');
            Route::get('/alumni', [\App\Http\Controllers\Student\GraduationController::class, 'alumni'])->name('alumni');
            Route::post('/request-document', [\App\Http\Controllers\Student\GraduationController::class, 'requestDocument'])->name('request-document');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Staff Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('staff')->name('staff.')->group(function () {
    // Guest routes (login form and login submission)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [StaffAuthController::class, 'showLoginForm'])
            ->name('login');
        
        Route::post('/login', [StaffAuthController::class, 'login'])
            ->middleware('throttle:5,1'); // 5 attempts per minute
    });
    
    // Authenticated staff routes
    Route::middleware(['auth', \App\Http\Middleware\EnsureStaffRole::class])->group(function () {
        Route::post('/logout', [StaffAuthController::class, 'logout'])
            ->name('logout');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Academic Catalog Management (TASKS 010-012)
    Route::resource('departments', DepartmentController::class);
    Route::resource('programs', ProgramController::class);
    Route::resource('courses', CourseController::class);
    
    // Terms Management (TASK-013)
    Route::resource('terms', TermController::class);
    Route::post('terms/{term}/toggle-active', [TermController::class, 'toggleActive'])->name('terms.toggle-active');
    
    // Reports Dashboard (TASK-020)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/export-csv/{type}', [ReportsController::class, 'exportCsv'])->name('export-csv');
        Route::get('/export-pdf/{type}', [ReportsController::class, 'exportPdf'])->name('export-pdf');
    });
    
    // Audit Logs (TASK-021)
    Route::prefix('audit-logs')->name('audit-logs.')->group(function () {
        Route::get('/', [AuditLogController::class, 'index'])->name('index');
        Route::get('/{log}', [AuditLogController::class, 'show'])->name('show');
        Route::get('/export/csv', [AuditLogController::class, 'export'])->name('export');
    });

    // Students Management
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\StudentController::class, 'index'])->name('index');
        Route::get('/export', [\App\Http\Controllers\Admin\StudentController::class, 'export'])->name('export');
        Route::get('/{student}', [\App\Http\Controllers\Admin\StudentController::class, 'show'])->name('show');
        Route::get('/{student}/edit', [\App\Http\Controllers\Admin\StudentController::class, 'edit'])->name('edit');
        Route::put('/{student}', [\App\Http\Controllers\Admin\StudentController::class, 'update'])->name('update');
        Route::delete('/{student}', [\App\Http\Controllers\Admin\StudentController::class, 'destroy'])->name('destroy');
        Route::post('/{student}/status', [\App\Http\Controllers\Admin\StudentController::class, 'updateStatus'])->name('update-status');
        Route::post('/{student}/reset-password', [\App\Http\Controllers\Admin\StudentController::class, 'resetPassword'])->name('reset-password');
    });
});

/*
|--------------------------------------------------------------------------
| Registrar Dashboard Routes
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Registrar\ApplicationReviewController;

Route::prefix('registrar')->name('registrar.')->middleware(['auth', 'role:registrar'])->group(function () {
    Route::get('/dashboard', function () {
        return view('registrar.dashboard');
    })->name('dashboard');
    
    // Application Review (Phase 5)
    Route::prefix('applications')->name('applications.')->group(function () {
        Route::get('/', [ApplicationReviewController::class, 'index'])->name('index');
        Route::get('/{id}', [ApplicationReviewController::class, 'show'])->name('show');
        Route::post('/{id}/accept', [ApplicationReviewController::class, 'accept'])->name('accept');
        Route::post('/{id}/reject', [ApplicationReviewController::class, 'reject'])->name('reject');
        Route::post('/{id}/request-documents', [ApplicationReviewController::class, 'requestDocuments'])->name('request_documents');
        Route::post('/bulk-action', [ApplicationReviewController::class, 'bulkAction'])->name('bulk_action');
        Route::get('/{id}/download/{documentType}', [ApplicationReviewController::class, 'downloadDocument'])->name('download_document');
    });
    
    // Student Registration Management (TASK-017)
    Route::prefix('registrations')->name('registrations.')->group(function () {
        Route::get('/', [StudentRegistrationController::class, 'index'])->name('index');
        Route::get('/student/{student}', [StudentRegistrationController::class, 'show'])->name('show');
        Route::post('/student/{student}/force-add', [StudentRegistrationController::class, 'forceAdd'])->name('force-add');
        Route::post('/enrollment/{enrollment}/force-drop', [StudentRegistrationController::class, 'forceDrop'])->name('force-drop');
        Route::post('/enrollment/{enrollment}/update', [StudentRegistrationController::class, 'updateEnrollment'])->name('update-enrollment');
        Route::get('/audit-log', [StudentRegistrationController::class, 'auditLog'])->name('audit-log');
    });
});

/*
|--------------------------------------------------------------------------
| Instructor/Faculty Routes (TASK-018)
|--------------------------------------------------------------------------
*/
Route::prefix('instructor')->name('instructor.')->middleware(['auth', 'role:faculty|admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('instructor.dashboard');
    })->name('dashboard');
    
    // Grade Entry (TASK-018)
    Route::prefix('grades')->name('grades.')->group(function () {
        Route::get('/', [GradeEntryController::class, 'index'])->name('index');
        Route::get('/{section}', [GradeEntryController::class, 'show'])->name('show');
        Route::post('/{enrollment}/update', [GradeEntryController::class, 'updateGrade'])->name('update');
        Route::post('/{section}/bulk-update', [GradeEntryController::class, 'bulkUpdate'])->name('bulk-update');
        Route::post('/{section}/import-csv', [GradeEntryController::class, 'importCsv'])->name('import-csv');
        Route::get('/{section}/export-csv', [GradeEntryController::class, 'exportCsv'])->name('export-csv');
        Route::get('/{section}/template', [GradeEntryController::class, 'downloadTemplate'])->name('template');
        Route::post('/{section}/toggle-lock', [GradeEntryController::class, 'toggleLock'])->name('toggle-lock');
    });
});

// Password reset routes (placeholder for now)
Route::get('/password/reset', function () {
    return 'Password reset page - to be implemented';
})->name('password.request');

/*
|--------------------------------------------------------------------------
| Password Change Routes (TASK-FORM-TEMPLATES)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Auth\PasswordChangeController;

Route::middleware('auth')->group(function () {
    Route::get('/password/change', [PasswordChangeController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [PasswordChangeController::class, 'update'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Form Templates & Application Management (TASK-FORM-TEMPLATES)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\FormTemplateController;
use App\Http\Controllers\Admin\ApplicantReviewController;
use App\Http\Controllers\Public\ApplicationController as PublicApplicationController;

// Public Application Forms (New Dynamic Form Templates)
Route::prefix('form')->name('form.')->group(function () {
    Route::get('/{slug}', [PublicApplicationController::class, 'show'])->name('show');
    Route::post('/{slug}', [PublicApplicationController::class, 'store'])->name('store');
    Route::get('/{slug}/thanks/{id?}', [PublicApplicationController::class, 'thanks'])->name('thanks');
});

// Admin - Form Templates Management
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('form-templates', FormTemplateController::class);
    Route::post('form-templates/{formTemplate}/toggle', [FormTemplateController::class, 'toggle'])->name('form-templates.toggle');
    Route::post('form-templates/{formTemplate}/change-status', [FormTemplateController::class, 'changeStatus'])->name('form-templates.change-status');
});

// Admin/Staff - Applicant Review
Route::middleware(['auth', 'role:admin|staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('applicants', [ApplicantReviewController::class, 'index'])->name('applicants.index');
    Route::get('applicants/{applicant}', [ApplicantReviewController::class, 'show'])->name('applicants.show');
    Route::post('applicants/{applicant}/approve', [ApplicantReviewController::class, 'approve'])->name('applicants.approve');
    Route::post('applicants/{applicant}/reject', [ApplicantReviewController::class, 'reject'])->name('applicants.reject');
    Route::post('applicants/{applicant}/under-review', [ApplicantReviewController::class, 'underReview'])->name('applicants.under-review');
    Route::post('applicants/{applicant}/waitlist', [ApplicantReviewController::class, 'waitlist'])->name('applicants.waitlist');
});
