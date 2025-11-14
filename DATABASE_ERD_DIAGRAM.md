# 🗺️ مخطط قاعدة البيانات
## Database Entity Relationship Diagram (ERD)

---

## 📊 **رسم بياني شامل للعلاقات**

### **كيفية القراءة:**
- `||--o{` = علاقة واحد لمتعدد (One to Many)
- `||--||` = علاقة واحد لواحد (One to One)
- `}o--o{` = علاقة متعدد لمتعدد (Many to Many)

---

## 🎨 **Mermaid ERD Diagram**

```mermaid
erDiagram
    %% User Management Group
    users ||--|| students : "has"
    users ||--|| faculty : "has"
    users ||--o{ audit_logs : "performs"
    users ||--o{ notifications : "receives"
    
    %% Academic Structure
    colleges ||--o{ departments : "contains"
    departments ||--o{ programs : "offers"
    departments ||--o{ courses : "owns"
    departments ||--o{ faculty : "employs"
    
    programs ||--o{ students : "enrolls"
    programs ||--o{ applicants : "applies_to"
    
    %% Course Prerequisites
    courses }o--o{ courses : "prerequisite_for"
    courses ||--o{ course_sections : "has_sections"
    
    %% Terms and Sections
    terms ||--o{ course_sections : "contains"
    terms ||--o{ applicants : "accepts_for"
    
    course_sections ||--o{ enrollments : "has_enrollments"
    course_sections ||--o{ waitlists : "has_waitlist"
    course_sections ||--o{ schedules : "has_schedule"
    course_sections }o--|| faculty : "taught_by"
    
    %% Student Enrollments
    students ||--o{ enrollments : "enrolls_in"
    students ||--o{ waitlists : "waits_for"
    students ||--o{ student_term_records : "has_records"
    students ||--|| applicants : "originated_from"
    
    %% Audit and Documents
    audit_logs }o--|| users : "logged_by"
    documents }o--|| applicants : "attached_to"
    
    %% Table Definitions
    users {
        bigint id PK
        varchar national_id UK
        varchar name_ar
        varchar name_en
        varchar email UK
        varchar password
        varchar phone
        text address
        date date_of_birth
        enum gender
        varchar status
    }
    
    students {
        bigint id PK
        bigint user_id FK
        varchar student_id UK
        bigint program_id FK
        date enrollment_date
        date graduation_date
        varchar status
        decimal cumulative_gpa
        int total_credits_earned
    }
    
    faculty {
        bigint id PK
        bigint user_id FK
        varchar employee_id UK
        bigint department_id FK
        varchar academic_rank
        text specialization
        date hire_date
    }
    
    colleges {
        bigint id PK
        varchar code UK
        varchar name_ar
        varchar name_en
        text description
        varchar dean_name
        enum status
    }
    
    departments {
        bigint id PK
        bigint college_id FK
        varchar code UK
        varchar name
        text description
        int total_credits_required
    }
    
    programs {
        bigint id PK
        bigint department_id FK
        varchar code UK
        varchar name
        enum degree_type
        int duration_years
        int total_credits_required
    }
    
    courses {
        bigint id PK
        varchar code UK
        varchar name
        int credits
        bigint department_id FK
        enum level
        boolean is_elective
        int max_students
    }
    
    terms {
        bigint id PK
        varchar name
        varchar code UK
        enum type
        int year
        date start_date
        date end_date
        date registration_start_date
        date registration_end_date
    }
    
    course_sections {
        bigint id PK
        bigint course_id FK
        bigint term_id FK
        bigint faculty_id FK
        varchar section_number
        int capacity
        int enrolled_count
        varchar room
        text schedule
    }
    
    enrollments {
        bigint id PK
        bigint student_id FK
        bigint course_section_id FK
        datetime enrollment_date
        enum status
        decimal midterm_grade
        decimal final_grade
    }
    
    waitlists {
        bigint id PK
        bigint student_id FK
        bigint course_section_id FK
        int position
        enum status
    }
    
    applicants {
        bigint id PK
        varchar application_number UK
        varchar first_name
        varchar last_name
        varchar email
        bigint program_id FK
        bigint term_id FK
        decimal high_school_gpa
        enum status
        decimal ranking_score
    }
    
    audit_logs {
        bigint id PK
        bigint user_id FK
        varchar action
        varchar model_type
        bigint model_id
        json changes
        varchar ip_address
    }
    
    notifications {
        bigint id PK
        bigint user_id FK
        varchar title
        text message
        enum type
        boolean is_read
    }
```

---

## 📋 **شرح العلاقات بالتفصيل**

### **1. مجموعة المستخدمين (User Management)**

```
users (1) ←→ (1) students
- كل مستخدم له سجل طالب واحد فقط
- كل طالب يرتبط بمستخدم واحد

users (1) ←→ (1) faculty
- كل مستخدم له سجل محاضر واحد فقط
- كل محاضر يرتبط بمستخدم واحد

users (1) ←→ (*) audit_logs
- كل مستخدم يمكنه تنفيذ عمليات متعددة
- كل عملية مُسجلة من مستخدم واحد

users (1) ←→ (*) notifications
- كل مستخدم يمكنه استقبال إشعارات متعددة
- كل إشعار يخص مستخدم واحد
```

---

### **2. الهيكل الأكاديمي (Academic Structure)**

```
colleges (1) ←→ (*) departments
- كل كلية تحتوي على أقسام متعددة
- كل قسم ينتمي لكلية واحدة

departments (1) ←→ (*) programs
- كل قسم يقدم برامج متعددة
- كل برنامج ينتمي لقسم واحد

departments (1) ←→ (*) courses
- كل قسم يمتلك مقررات متعددة
- كل مقرر ينتمي لقسم واحد

departments (1) ←→ (*) faculty
- كل قسم يوظف محاضرين متعددين
- كل محاضر ينتمي لقسم واحد

programs (1) ←→ (*) students
- كل برنامج يسجل طلاب متعددين
- كل طالب مسجل في برنامج واحد

programs (1) ←→ (*) applicants
- كل برنامج يستقبل طلبات قبول متعددة
- كل طلب يخص برنامج واحد
```

---

### **3. المقررات والمتطلبات (Courses & Prerequisites)**

```
courses (*) ←→ (*) courses [prerequisites]
- المقرر يمكن أن يكون له متطلبات سابقة متعددة
- المقرر يمكن أن يكون متطلب سابق لمقررات متعددة
- علاقة many-to-many على نفس الجدول
- جدول الربط: course_prerequisites

courses (1) ←→ (*) course_sections
- كل مقرر له شعب متعددة عبر الفصول
- كل شعبة تخص مقرر واحد
```

---

### **4. الفصول والشعب (Terms & Sections)**

```
terms (1) ←→ (*) course_sections
- كل فصل دراسي يحتوي شعب متعددة
- كل شعبة تنتمي لفصل واحد

terms (1) ←→ (*) applicants
- كل فصل يستقبل متقدمين متعددين
- كل متقدم يقدم لفصل واحد

course_sections (1) ←→ (*) enrollments
- كل شعبة لها تسجيلات متعددة
- كل تسجيل في شعبة واحدة

course_sections (1) ←→ (*) waitlists
- كل شعبة لها قائمة انتظار واحدة (سجلات متعددة)
- كل سجل انتظار لشعبة واحدة

course_sections (1) ←→ (*) schedules
- كل شعبة لها جدول (يوم/وقت) متعدد
- كل جدول يخص شعبة واحدة

course_sections (*) ←→ (1) faculty
- الشعبة يدرسها محاضر واحد
- المحاضر يدرس شعب متعددة
```

---

### **5. تسجيلات الطلاب (Student Enrollments)**

```
students (1) ←→ (*) enrollments
- كل طالب له تسجيلات متعددة
- كل تسجيل يخص طالب واحد

students (1) ←→ (*) waitlists
- كل طالب يمكن أن يكون في قوائم انتظار متعددة
- كل قائمة انتظار لطالب واحد

students (1) ←→ (*) student_term_records
- كل طالب له سجلات فصلية متعددة
- كل سجل فصلي لطالب واحد

students (1) ←→ (0..1) applicants
- كل طالب نشأ من طلب قبول واحد (أو لا)
- كل طلب مقبول يتحول لطالب واحد
```

---

### **6. المستندات والتدقيق (Documents & Audit)**

```
documents (*) ←→ (1) applicants [polymorphic]
- كل متقدم يمكنه رفع مستندات متعددة
- كل مستند يخص متقدم واحد
- علاقة polymorphic (documentable_type, documentable_id)

audit_logs (*) ←→ (1) users
- كل سجل تدقيق مُسجل من مستخدم واحد
- كل مستخدم له سجلات تدقيق متعددة
```

---

## 🔄 **رسم مبسط للعلاقات الأساسية**

```
                    ┌──────────┐
                    │ colleges │
                    └────┬─────┘
                         │
                         │ (1:M)
                         │
                    ┌────▼─────────┐
                    │ departments  │
                    └────┬─────────┘
                         │
           ┌─────────────┼─────────────┐
           │             │             │
           │ (1:M)       │ (1:M)       │ (1:M)
           │             │             │
      ┌────▼────┐   ┌────▼────┐   ┌────▼────┐
      │programs │   │ courses │   │ faculty │
      └────┬────┘   └────┬────┘   └────┬────┘
           │             │             │
           │ (1:M)       │ (1:M)       │ (1:M)
           │             │             │
      ┌────▼────┐   ┌────▼────────────▼──────┐
      │students │   │  course_sections        │
      └────┬────┘   └────┬────────────────────┘
           │             │
           │             │ (1:M)
           │             │
           └──────┬──────▼────────┐
                  │                │
             ┌────▼─────┐    ┌────▼─────┐
             │enrollments│    │waitlists │
             └───────────┘    └──────────┘
```

---

## 📊 **جداول الربط (Junction/Pivot Tables)**

### **1. course_prerequisites**
```sql
course_id → courses.id
prerequisite_course_id → courses.id
min_grade (optional)
```
**الغرض:** ربط المقررات مع متطلباتها السابقة

---

### **2. model_has_roles** *(Spatie Permission)*
```sql
role_id → roles.id
model_type → 'App\Models\User'
model_id → users.id
```
**الغرض:** ربط المستخدمين بالأدوار

---

### **3. model_has_permissions** *(Spatie Permission)*
```sql
permission_id → permissions.id
model_type → 'App\Models\User'
model_id → users.id
```
**الغرض:** منح صلاحيات مباشرة للمستخدمين

---

### **4. role_has_permissions** *(Spatie Permission)*
```sql
permission_id → permissions.id
role_id → roles.id
```
**الغرض:** ربط الأدوار بالصلاحيات

---

## 🎯 **أهم القيود (Constraints)**

### **Foreign Keys with CASCADE:**
```sql
-- حذف الكلية = حذف جميع الأقسام
departments.college_id → colleges.id ON DELETE CASCADE

-- حذف القسم = حذف جميع البرامج والمقررات
programs.department_id → departments.id ON DELETE CASCADE
courses.department_id → departments.id ON DELETE CASCADE

-- حذف المقرر = حذف جميع الشعب
course_sections.course_id → courses.id ON DELETE CASCADE

-- حذف الطالب = حذف جميع التسجيلات
enrollments.student_id → students.id ON DELETE CASCADE
```

### **Foreign Keys with SET NULL:**
```sql
-- حذف المحاضر = الشعبة تبقى بدون محاضر
course_sections.faculty_id → faculty.id ON DELETE SET NULL

-- حذف المستخدم من audit_logs = السجل يبقى
audit_logs.user_id → users.id ON DELETE SET NULL
```

### **Unique Constraints:**
```sql
UNIQUE (email) ON users
UNIQUE (student_id) ON students
UNIQUE (employee_id) ON faculty
UNIQUE (code) ON departments, programs, courses
UNIQUE (student_id, course_section_id) ON enrollments
UNIQUE (course_id, term_id, section_number) ON course_sections
```

---

## 🔍 **Indexes الموصى بها**

### **Primary Keys (Auto-indexed):**
```sql
id ON all tables
```

### **Foreign Keys (Auto-indexed):**
```sql
user_id ON students, faculty
program_id ON students
department_id ON faculty, programs, courses
course_id ON course_sections
term_id ON course_sections
student_id ON enrollments, waitlists
course_section_id ON enrollments, waitlists
```

### **Custom Indexes:**
```sql
INDEX (email) ON users
INDEX (student_id) ON students
INDEX (status) ON students, applicants
INDEX (user_id, created_at) ON audit_logs
INDEX (user_id, is_read) ON notifications
INDEX (student_id, status) ON enrollments
INDEX (course_section_id, position) ON waitlists
INDEX (code) ON departments, programs, courses, terms
```

---

## 📈 **Query Optimization Examples**

### **❌ Bad Query (N+1 Problem):**
```php
$students = Student::all();
foreach ($students as $student) {
    echo $student->user->name;        // N queries
    echo $student->program->name;     // N queries
}
// Total: 1 + N + N queries
```

### **✅ Good Query (Eager Loading):**
```php
$students = Student::with(['user', 'program.department'])->get();
foreach ($students as $student) {
    echo $student->user->name;
    echo $student->program->name;
}
// Total: 3 queries (students, users, programs+departments)
```

---

### **❌ Bad Query (Missing Index):**
```sql
SELECT * FROM enrollments WHERE student_id = 123;
-- Without index: Full table scan
```

### **✅ Good Query (With Index):**
```sql
-- With INDEX(student_id)
SELECT * FROM enrollments WHERE student_id = 123;
-- Fast lookup
```

---

## 🎨 **Visual Table Grouping**

```
┌─────────────────────────────────────────────────────┐
│         👥 USER MANAGEMENT (3 tables)               │
│  ┌────────┐  ┌──────────┐  ┌────────┐              │
│  │ users  │  │ students │  │ faculty│              │
│  └────────┘  └──────────┘  └────────┘              │
└─────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────┐
│      📚 ACADEMIC STRUCTURE (6 tables)               │
│  ┌──────────┐  ┌─────────────┐  ┌──────────┐       │
│  │ colleges │  │ departments │  │ programs │       │
│  └──────────┘  └─────────────┘  └──────────┘       │
│  ┌─────────┐  ┌──────────────────────┐             │
│  │ courses │  │ course_prerequisites │             │
│  └─────────┘  └──────────────────────┘             │
└─────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────┐
│        📅 SCHEDULING (3 tables)                     │
│  ┌───────┐  ┌─────────────────┐  ┌───────────┐    │
│  │ terms │  │ course_sections │  │ schedules │    │
│  └───────┘  └─────────────────┘  └───────────┘    │
└─────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────┐
│    📝 REGISTRATION & GRADES (4 tables)              │
│  ┌─────────────┐  ┌───────────┐                    │
│  │ enrollments │  │ waitlists │                    │
│  └─────────────┘  └───────────┘                    │
│  ┌──────────────────────┐  ┌────────┐              │
│  │ student_term_records │  │ grades │              │
│  └──────────────────────┘  └────────┘              │
└─────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────┐
│         📋 ADMISSIONS (2 tables)                    │
│  ┌────────────┐  ┌───────────┐                     │
│  │ applicants │  │ documents │                     │
│  └────────────┘  └───────────┘                     │
└─────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────┐
│      🔍 SYSTEM & AUDIT (3 tables)                   │
│  ┌────────────┐  ┌───────────────┐  ┌──────────┐  │
│  │ audit_logs │  │ notifications │  │ settings │  │
│  └────────────┘  └───────────────┘  └──────────┘  │
└─────────────────────────────────────────────────────┘
```

---

## 🎯 **ملخص العلاقات**

| الجدول | عدد العلاقات | أهم العلاقات |
|--------|--------------|--------------|
| **users** | 4 | students, faculty, audit_logs, notifications |
| **students** | 5 | user, program, enrollments, waitlists, term_records |
| **faculty** | 3 | user, department, course_sections |
| **departments** | 4 | college, programs, courses, faculty |
| **programs** | 3 | department, students, applicants |
| **courses** | 3 | department, prerequisites (self), sections |
| **course_sections** | 6 | course, term, faculty, enrollments, waitlists, schedules |
| **enrollments** | 2 | student, course_section |
| **applicants** | 3 | program, term, documents |

---

## 📝 **Notes**

1. **Polymorphic Relations:**
   - `documents` table can attach to any model (applicants, students, etc.)

2. **Self-Referencing:**
   - `courses` table references itself for prerequisites

3. **Soft Deletes:**
   - Not implemented yet, but can be added with `deleted_at` column

4. **Timestamps:**
   - All tables have `created_at` and `updated_at` (except audit_logs)

---

**End of ERD Documentation**

© 2025 Al-Nasr University Database Design

