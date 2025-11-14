# 🎓 Student Journey System - Quick Reference Card

## 🗃️ Database Tables (All Migrated ✅)

| Table | Purpose | Key Fields |
|-------|---------|------------|
| `application_drafts` | Save form progress | email, form_data, current_step, expires_at |
| `graduation_applications` | Graduation workflow | application_number, status, total_fees, fees_paid |
| `students` | Student records | 14 new fields added (see below) |
| `enrollments` | Course enrollments | 6 new fields for drop/override tracking |
| `student_term_records` | Per-term GPA | 5 new fields for standing/status |
| `waitlists` | Course waitlists | Already existed, verified working |

### New Student Fields:
```php
admission_term_id, expected_graduation_date, current_semester,
academic_standing, photo_path, id_document_path,
emergency_contact_name, emergency_contact_relationship,
emergency_contact_phone, emergency_contact_email,
notification_preferences, preferred_language,
profile_completed, profile_completed_at
```

---

## 📦 Models (Complete)

### Student Model
```php
// Relationships
$student->admissionTerm
$student->waitlists
$student->graduationApplication
$student->currentEnrollments()
$student->completedEnrollments()

// Methods
$student->getMaxAllowedCredits()        // 12-21 based on GPA
$student->getDegreeProgress()           // % completion
$student->isEligibleForGraduation()     // true/false
$student->completeProfile()
$student->updateAcademicStanding()

// Scopes
Student::active()->get()
Student::byProgram($id)->get()
Student::onDeansList()->get()
```

### ApplicationDraft Model
```php
// Create/Update Draft
ApplicationDraft::updateOrCreate(
    ['email' => $email],
    ['form_data' => $data, 'current_step' => 2]
);

// Retrieve Draft
$draft = ApplicationDraft::byEmail($email)->active()->first();
$draft->isExpired()
$draft->extend(30)
$draft->saveStep(2, $data)
$draft->getStepData(2)
```

### GraduationApplication Model
```php
// Workflow
$app->submit()
$app->approve($reviewerId)
$app->reject($reviewerId, $reason)
$app->markFeesPaid()

// Status
$app->isSubmitted()
$app->isApproved()
$app->isFeesPaid()

// Scopes
GraduationApplication::submitted()->get()
GraduationApplication::pendingReview()->get()
GraduationApplication::approved()->get()
```

---

## ⚙️ Services

### StudentAccountService
```php
use App\Services\StudentAccountService;

$service = new StudentAccountService();

// Create student from application
$student = $service->createFromApplication($applicant);

// Setup preferences
$service->setupDefaultPreferences($student);

// Prepare email data
$emailData = $service->prepareWelcomeEmailData($student, $password);
```

### DegreeAuditService
```php
use App\Services\DegreeAuditService;

$service = new DegreeAuditService();

// Full degree audit
$audit = $service->checkRequirements($student);
// Returns: overall_progress, general_education, core_major, 
//          major_electives, total_credits, gpa

// Progress percentage
$progress = $service->calculateProgress($student); // 67.5%

// Completed courses
$completed = $service->getCompletedCourses($student);

// Remaining courses
$remaining = $service->getRemainingCourses($student);

// What-if analysis
$analysis = $service->whatIfAnalysis($student, $newProgramId);
```

### GraduationService
```php
use App\Services\GraduationService;

$service = new GraduationService(new DegreeAuditService());

// Check eligibility
$eligibility = $service->checkEligibility($student);
// Returns: eligible (bool), requirements (array), estimated_graduation

// Process application
$application = $service->processApplication($student, $data);

// Generate transcript
$transcript = $service->generateTranscript($student, $official = false);

// Issue diploma
$diploma = $service->issueDiploma($student);
```

---

## 📋 Quick Commands

### Migrations
```bash
php artisan migrate                    # Run migrations
php artisan migrate:status             # Check migration status
php artisan migrate:fresh --seed       # Fresh install with seed data
```

### Testing Services
```bash
php artisan tinker

# Test StudentAccountService
$applicant = App\Models\Applicant::first();
$service = new App\Services\StudentAccountService();
$student = $service->createFromApplication($applicant);

# Test DegreeAuditService
$student = App\Models\Student::first();
$audit = new App\Services\DegreeAuditService();
$result = $audit->checkRequirements($student);

# Test GraduationService
$graduation = new App\Services\GraduationService(new App\Services\DegreeAuditService());
$eligible = $graduation->checkEligibility($student);
```

### Clearing Cache
```bash
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

## 🎯 Student ID Format

```
2025CS0001
│   ││  │
│   ││  └─ Sequence (0001-9999)
│   │└──── Program Code (CS, BA, ENG, etc.)
│   └───── Year (2025)
```

Generated automatically by `StudentAccountService::generateStudentId()`

---

## 💰 Graduation Fees

| Fee Type | Amount |
|----------|--------|
| Base graduation fee | 500 SAR |
| Diploma issuance | 200 SAR |
| Cap & gown rental | 150 SAR (if attending) |
| Photography package | 300 SAR (optional) |
| **Total (max)** | **1150 SAR** |

---

## 🎓 Academic Standing

| Standing | GPA Range | Credit Limit | Status |
|----------|-----------|--------------|--------|
| Dean's List | ≥ 3.70 | 21 credits | 🌟 Excellent |
| Good Standing | ≥ 3.00 | 18 credits | ✅ Good |
| Acceptable | ≥ 2.00 | 18 credits | ⚠️ Acceptable |
| Probation | ≥ 1.70 | 12 credits | ⚠️ Warning |
| Suspension | < 1.70 | 0 credits | ❌ Suspended |

Auto-calculated by: `$student->updateAcademicStanding()`

---

## 🏅 Honors Calculation

| Honor | GPA Requirement |
|-------|-----------------|
| Summa Cum Laude | ≥ 3.90 |
| Magna Cum Laude | ≥ 3.70 |
| Cum Laude | ≥ 3.50 |

Calculated at diploma issuance by `GraduationService::calculateHonors()`

---

## 📊 Degree Requirements (Default)

| Category | Credits | Percentage |
|----------|---------|------------|
| General Education | 30 | 25% |
| Core Major | 60 | 50% |
| Major Electives | 15 | 12.5% |
| General Electives | 15 | 12.5% |
| **Total** | **120** | **100%** |

---

## 🔐 Authentication Routes

| Route | Purpose | Middleware |
|-------|---------|------------|
| `/staff/login` | Staff/Admin login | guest |
| `/student/login` | Student login | guest |
| `/student/dashboard` | Student dashboard | auth, role:student |
| `/registrar/applications` | Application review | auth, role:registrar |
| `/admin/dashboard` | Admin dashboard | auth, role:admin |

---

## 📁 Key File Locations

```
app/
├── Models/
│   ├── Student.php                    ✅ Enhanced
│   ├── ApplicationDraft.php           ✅ New
│   └── GraduationApplication.php      ✅ New
│
└── Services/
    ├── StudentAccountService.php      ✅ New
    ├── DegreeAuditService.php        ✅ New
    └── GraduationService.php         ✅ New

database/
└── migrations/
    ├── *_create_application_drafts_table.php         ✅
    ├── *_create_graduation_applications_table.php     ✅
    ├── *_add_fields_to_student_term_records_table.php ✅
    ├── *_add_additional_fields_to_students_table.php  ✅
    └── *_add_waitlist_and_drop_fields_to_enrollments_table.php ✅

Documentation/
├── STUDENT_JOURNEY_SYSTEM_PROMPT.md              ✅ Original Prompt
├── STUDENT_JOURNEY_IMPLEMENTATION_GUIDE.md       ✅ Complete Guide
├── IMPLEMENTATION_STATUS.md                       ✅ Current Status
└── QUICK_REFERENCE.md                            ✅ This File
```

---

## ⏭️ Next Steps

### Phase 4: Form Requests (2-3 hours)
```bash
php artisan make:request ApplicationSubmitRequest
php artisan make:request StudentProfileUpdateRequest
php artisan make:request CourseEnrollmentRequest
php artisan make:request GraduationApplicationRequest
```

### Phase 5: Admission Module (8-10 hours)
- ApplicationController
- ApplicationReviewController
- Multi-step form views
- Status tracker
- Registrar interface

### Phase 6: Student Dashboard (6-8 hours)
- DashboardController
- ProfileController
- Dashboard view with stats
- Profile management

---

## 🆘 Troubleshooting

### Migration Error
```bash
php artisan migrate:rollback --step=1
php artisan migrate
```

### Class Not Found
```bash
composer dump-autoload
php artisan config:clear
```

### Service Not Working
```bash
# Check in Tinker
php artisan tinker
$service = new App\Services\StudentAccountService();
# Test methods
```

---

## 📞 Support

**Documentation**: See `STUDENT_JOURNEY_IMPLEMENTATION_GUIDE.md`  
**Status**: See `IMPLEMENTATION_STATUS.md`  
**Original Specs**: See `STUDENT_JOURNEY_SYSTEM_PROMPT.md`

---

**Quick Reference v1.0 | November 2025**
