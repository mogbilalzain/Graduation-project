# Academic Management System - Complete Implementation Roadmap

## 📋 **Overview: 8 Major Tasks**

This document outlines the complete implementation of the Academic Management System covering:

### **Module 1: Academic Catalog** (TASKS 010-012)
- Department Management
- Program Management  
- Course Management with Prerequisites

### **Module 2: Terms & Schedules** (TASKS 013-014)
- Academic Terms Management
- Timetable/Class Scheduling

### **Module 3: Course Registration** (TASKS 015-017)
- Student Course Registration
- Student Schedule View
- Registrar Management Interface

---

## 🗄️ **Existing Database Schema**

### Already Exist ✅
- `users` - User accounts
- `students` - Student records
- `programs` - Academic programs
- `departments` - Academic departments
- `courses` - Course catalog
- `course_sections` - Course instances per term
- `terms` - Academic periods
- `enrollments` - Student registrations
- `applicants` - Admission applications

### Need Migration Updates 🔧
- `course_sections` - Add scheduling fields
- `courses` - Add prerequisites table
- `enrollments` - Add audit fields

---

## 📊 **Task-by-Task Implementation Plan**

### **TASK-010: Departments CRUD** ⏳

**Status:** Model exists, needs controller & views

**What Exists:**
- ✅ `departments` table
- ✅ `Department` model with relationships
- ✅ Factory for testing

**What's Needed:**
```
Files to Create:
- app/Http/Controllers/Admin/DepartmentController.php
- app/Http/Requests/DepartmentRequest.php
- resources/views/admin/departments/index.blade.php
- resources/views/admin/departments/create.blade.php
- resources/views/admin/departments/edit.blade.php
- tests/Feature/DepartmentCrudTest.php
```

**Features:**
- List all departments with pagination
- Create new department with validation
- Edit department details
- Delete department (soft delete)
- Show related programs

**Routes:**
```php
Route::resource('admin/departments', DepartmentController::class);
```

**Validation Rules:**
- name: required, max 255
- code: required, unique, max 20
- head_of_department_id: nullable, exists in users

---

### **TASK-011: Programs CRUD** ⏳

**Status:** Model exists, needs controller & views

**What Exists:**
- ✅ `programs` table
- ✅ `Program` model with department relationship
- ✅ Factory for testing

**What's Needed:**
```
Files to Create:
- app/Http/Controllers/Admin/ProgramController.php
- app/Http/Requests/ProgramRequest.php
- resources/views/admin/programs/index.blade.php
- resources/views/admin/programs/create.blade.php
- resources/views/admin/programs/edit.blade.php
- tests/Feature/ProgramCrudTest.php
```

**Features:**
- List programs with department filter
- Create program linked to department
- Edit program details (duration, requirements)
- Delete program (cascade check)
- Show enrolled students count

**Routes:**
```php
Route::resource('admin/programs', ProgramController::class);
```

**Validation Rules:**
- name: required, max 255
- code: required, unique, max 20
- department_id: required, exists
- duration_years: required, integer, min 1
- total_credits_required: required, integer

---

### **TASK-012: Courses CRUD with Prerequisites** ⏳

**Status:** Model exists, needs prerequisites table

**What Exists:**
- ✅ `courses` table
- ✅ `Course` model
- ✅ Factory

**What's Needed:**
```
Migration:
- create_course_prerequisites_table (pivot)

Files to Create:
- app/Http/Controllers/Admin/CourseController.php
- app/Http/Requests/CourseRequest.php
- resources/views/admin/courses/index.blade.php
- resources/views/admin/courses/create.blade.php
- resources/views/admin/courses/edit.blade.php
- tests/Feature/CourseCrudTest.php
- tests/Unit/CoursePrerequisiteTest.php
```

**Database Schema:**
```sql
CREATE TABLE course_prerequisites (
    course_id BIGINT FK courses,
    prerequisite_course_id BIGINT FK courses,
    is_mandatory BOOLEAN DEFAULT true,
    minimum_grade VARCHAR(2) NULLABLE,
    PRIMARY KEY (course_id, prerequisite_course_id)
);
```

**Features:**
- List courses with filters (department, level)
- Create course with prerequisites selection
- Edit course details and prerequisites
- Capacity management
- Prerequisites validation on registration

**Model Enhancement:**
```php
// In Course model
public function prerequisites() {
    return $this->belongsToMany(Course::class, 'course_prerequisites', 
        'course_id', 'prerequisite_course_id')
        ->withPivot('is_mandatory', 'minimum_grade');
}

public function hasPrerequisite(Course $course): bool;
public function canStudentEnroll(Student $student): bool;
```

---

### **TASK-013: Terms Management** ⏳

**Status:** Model exists, needs registration windows

**What Exists:**
- ✅ `terms` table
- ✅ `Term` model

**What's Needed:**
```
Migration:
- add_registration_windows_to_terms_table

Files to Create:
- app/Http/Controllers/Admin/TermController.php
- app/Http/Requests/TermRequest.php
- resources/views/admin/terms/index.blade.php
- resources/views/admin/terms/create.blade.php
- resources/views/admin/terms/edit.blade.php
```

**Database Addition:**
```sql
ALTER TABLE terms ADD COLUMN:
    registration_start_date DATETIME
    registration_end_date DATETIME
    add_drop_deadline DATETIME
    is_active BOOLEAN DEFAULT false
```

**Features:**
- Create academic term (Fall 2025, Spring 2026)
- Set registration windows
- Mark term as active/current
- Close registration automatically
- View term statistics

**Validation:**
- Only one active term at a time
- Registration window within term dates
- No overlapping active terms

---

### **TASK-014: Timetable/Class Scheduling** ⏳

**Status:** Needs schedule model & conflict checker

**What's Needed:**
```
Migration:
- add_schedule_to_course_sections_table

Files to Create:
- app/Models/CourseSchedule.php (or add to CourseSection)
- app/Services/ScheduleConflictChecker.php
- app/Http/Controllers/Admin/ScheduleController.php
- resources/views/admin/schedules/index.blade.php
- resources/views/admin/schedules/edit.blade.php
```

**Database Schema:**
```sql
CREATE TABLE course_schedules (
    id BIGINT PRIMARY KEY,
    course_section_id BIGINT FK,
    day_of_week ENUM('Monday', 'Tuesday', ...),
    start_time TIME,
    end_time TIME,
    room VARCHAR,
    instructor_id BIGINT FK users,
    INDEX (instructor_id),
    INDEX (room, day_of_week, start_time)
);
```

**Conflict Checking:**
```php
class ScheduleConflictChecker {
    public function checkInstructorConflict(): bool;
    public function checkRoomConflict(): bool;
    public function checkStudentConflict(Student $student): bool;
}
```

---

### **TASK-015: Student Course Registration** ⏳

**Status:** Core exists, needs UI & business logic

**What Exists:**
- ✅ `enrollments` table
- ✅ `Enrollment` model

**What's Needed:**
```
Files to Create:
- app/Http/Controllers/Student/RegistrationController.php
- app/Services/CourseRegistrationService.php
- app/Services/WaitlistService.php
- resources/views/student/registration/index.blade.php
- resources/views/student/registration/confirm.blade.php
- tests/Feature/CourseRegistrationTest.php
```

**Business Logic:**
```php
class CourseRegistrationService {
    // Checks
    public function checkPrerequisites(Student $student, Course $course): bool;
    public function checkCapacity(CourseSection $section): bool;
    public function checkCreditLimit(Student $student, int $additionalCredits): bool;
    public function checkTimeConflict(Student $student, CourseSection $section): bool;
    public function checkRegistrationWindow(): bool;
    
    // Actions
    public function enrollStudent(Student $student, CourseSection $section): Enrollment;
    public function dropCourse(Enrollment $enrollment): void;
    public function addToWaitlist(Student $student, CourseSection $section): void;
}
```

**Features:**
- Browse available courses for program
- Filter by department/level
- View prerequisites & capacity
- Add course with validation
- Remove course
- Waitlist when full
- Real-time capacity updates

**Validation Rules:**
1. Registration window is open
2. Student meets prerequisites
3. Section has available seats
4. No schedule conflicts
5. Credit limit not exceeded (typically 18-21 credits)
6. Course not already taken

---

### **TASK-016: Student Schedule View** ⏳

**What's Needed:**
```
Files to Create:
- app/Http/Controllers/Student/ScheduleController.php
- resources/views/student/schedule/index.blade.php
- resources/views/student/schedule/calendar.blade.php
- resources/views/student/schedule/pdf.blade.php (for export)
- app/Http/Controllers/Student/SchedulePdfController.php
```

**Features:**
- Weekly calendar view
- List view of enrolled courses
- Show time conflicts (if any)
- Total credits display
- Export to PDF
- Print-friendly format

**UI Components:**
- Calendar grid (7 days × time slots)
- Course cards with details
- Conflict warnings
- Credit counter

---

### **TASK-017: Registrar Management** ⏳

**What's Needed:**
```
Files to Create:
- app/Http/Controllers/Registrar/StudentRegistrationController.php
- app/Http/Requests/RegistrarOverrideRequest.php
- resources/views/registrar/registrations/index.blade.php
- resources/views/registrar/registrations/student.blade.php
- tests/Feature/RegistrarManagementTest.php
```

**Features:**
- Search students
- View student schedule
- Override prerequisites
- Force add to full course
- Drop student from course
- Audit log all changes
- Add notes/reason for override

**Override Types:**
1. Capacity override
2. Prerequisite override
3. Credit limit override
4. Registration window override
5. Time conflict override

**Audit Log Fields:**
```php
- registrar_user_id
- student_id
- action (add/drop/override)
- course_section_id
- override_type
- reason
- timestamp
```

---

## 🔄 **Data Flow**

### Course Registration Flow:
```
1. Student → Browse Courses
2. Student → Select Course
3. System → Validate (prerequisites, capacity, conflicts)
4. System → Enroll or Waitlist
5. System → Update capacity
6. System → Send confirmation
```

### Registrar Override Flow:
```
1. Registrar → Search Student
2. Registrar → View Schedule
3. Registrar → Select Override Action
4. Registrar → Enter Reason
5. System → Apply Override
6. System → Log Audit Entry
7. System → Notify Student (optional)
```

---

## 📦 **Implementation Phases**

### **Phase 1: Foundation** (2-3 hours)
- ✅ Review existing models
- Create missing migrations
- Update model relationships
- Set up prerequisites table

### **Phase 2: Admin CRUD** (3-4 hours)
- Department management
- Program management
- Course management
- Terms management

### **Phase 3: Scheduling** (2-3 hours)
- Schedule model
- Conflict checker
- Admin scheduling UI

### **Phase 4: Student Features** (4-5 hours)
- Course registration service
- Registration UI
- Schedule view
- Waitlist management

### **Phase 5: Registrar Tools** (2-3 hours)
- Override functionality
- Audit logging
- Management interface

### **Phase 6: Testing & Polish** (2-3 hours)
- Feature tests
- Unit tests
- Documentation
- Bug fixes

**Total Estimated Time:** 15-21 hours of development

---

## 🎯 **Critical Dependencies**

```mermaid
Department → Program → Course → CourseSection → Enrollment
                                      ↓
                                   Schedule
                                      ↓
                                  Conflicts
```

**Must implement in order:**
1. Departments (foundation)
2. Programs (depends on departments)
3. Courses (depends on programs)
4. Prerequisites (self-referential courses)
5. Terms (independent)
6. Schedules (depends on sections)
7. Registration (depends on all above)
8. Registrar tools (depends on registration)

---

## 📁 **File Count Estimate**

- **Migrations:** 5-6
- **Models:** Already exist (updates needed)
- **Controllers:** 10-12
- **Requests:** 8-10
- **Services:** 4-5
- **Views:** 25-30
- **Tests:** 15-20

**Total New Files:** ~70-85 files

---

## 🚀 **Quick Start Recommendation**

Given the scope, I recommend:

**Option A: Full Implementation** (I continue now)
- Build everything systematically
- ~100+ tool calls required
- 2-3 hours of processing time

**Option B: Phase by Phase** (More manageable)
- Implement Phase 1 now (foundations)
- You review and test
- Continue with Phase 2, etc.

**Option C: Core Features Only** (MVP approach)
- CRUD operations only
- Skip advanced features (conflicts, waitlist, etc.)
- Add features later

**Option D: Hybrid** (Recommended ⭐)
- Build complete admin CRUD now (Phases 1-2)
- Create student registration service
- Provide working prototype
- Polish and advanced features later

---

## 💡 **What I'll Do Next**

I'll start with **Phase 1 & 2** (Admin CRUD operations):

1. Create/update migrations for prerequisites
2. Build Department Controller & Views
3. Build Program Controller & Views
4. Build Course Controller & Views (with prerequisites)
5. Build Terms Controller & Views
6. Update routes
7. Create basic tests

This will give you a working admin panel for managing the academic catalog.

**Ready to proceed?** 🎯

Just say "continue" and I'll start building systematically!

