# Admission and Registration Management System
## Al Nasr University

A **production-ready** comprehensive web system for managing university admissions and course registration built with Laravel, MySQL, Tailwind CSS, and Docker.

---

## 🎯 Table of Contents

- [Features](#-features)
- [Tech Stack](#️-tech-stack)
- [Prerequisites](#-prerequisites)
- [Quick Start](#-quick-start)
- [Database Schema](#-database-schema)
- [API Documentation](#-api-documentation)
- [Testing](#-running-tests)
- [Localization](#-localization--rtl-support)
- [Deployment](#-deployment)
- [Acceptance Criteria](#-acceptance-criteria)

---

## 📋 Features

### 1. Authentication & Authorization
- ✅ User registration, login, password reset
- ✅ Role-Based Access Control (RBAC): Super Admin, Admin (Registrar), Faculty, Student, Applicant
- ✅ Role-specific dashboard redirects
- ✅ Laravel Sanctum API authentication

### 2. Core Data Management
**Students Management:**
- student_id, national_id, full_name, email, phone, address
- gender, date_of_birth, enrollment_date, graduation_date
- status, program_id, GPA tracking

**Additional Entities:**
- Programs & Departments with full CRUD
- Courses with code, title, credit_hours, capacity, prerequisites
- Terms with registration windows
- Enrollments (pivot): student-course-term with status and grades

### 3. Admissions Module
- ✅ Online application form with secure file uploads (PDF/JPG)
- ✅ Admin review workflow (accept/reject/waitlist)
- ✅ Email notifications for status changes
- ✅ Application states: submitted, under_review, accepted, rejected
- ✅ Configurable ranking/sorting rules (GPA weight, test scores)
- ✅ Automated shortlisting based on scoring

### 4. Course Registration Module
- ✅ Time-windowed registration (start/end datetime per term)
- ✅ Prerequisites enforcement
- ✅ Maximum credit load validation (configurable)
- ✅ Course capacity checks
- ✅ **Waitlist handling** with automatic enrollment when slot opens
- ✅ Add/drop functionality within configured period
- ✅ Withdraw support after add/drop deadline

### 5. Grades & Results
- ✅ Faculty dashboard with assigned courses
- ✅ Grade entry (individual and batch)
- ✅ Automatic GPA calculation (semester & cumulative)
- ✅ Student transcript generation (PDF)
- ✅ Grade history tracking

### 6. Reports & Dashboards
- ✅ Applicants per program
- ✅ Acceptance rate statistics
- ✅ Course enrollment counts
- ✅ Pass/fail ratios
- ✅ Capacity utilization
- ✅ Export to CSV and PDF
- ✅ Filter by term, program, date range
- ✅ Basic analytics dashboard with KPIs

### 7. Additional Features
- ✅ Audit logging for all actions
- ✅ Configurable system settings
- ✅ Email notifications (queued)
- ✅ Background job processing
- ✅ Arabic localization with RTL support
- ✅ Mobile-responsive UI

---

## 🛠️ Tech Stack

| Component | Technology |
|-----------|-----------|
| **Backend** | Laravel 12 (PHP 8.2+) |
| **Database** | MySQL 8.0 |
| **Cache/Queue** | Redis 7 |
| **Frontend** | Blade Templates + Tailwind CSS 4 |
| **Authentication** | Laravel Sanctum + Spatie Permissions |
| **PDF Generation** | DomPDF |
| **Excel Export** | Maatwebsite Excel |
| **API Docs** | L5-Swagger (OpenAPI 3.0) |
| **Testing** | Pest PHP |
| **Containerization** | Docker + Docker Compose |
| **CI/CD** | GitHub Actions |

---

## 📋 Prerequisites

### Option 1: Docker (Recommended)
- Docker Engine 20.10+
- Docker Compose 2.0+
- Git

### Option 2: Local Development
- PHP 8.2+
- Composer 2.x
- Node.js 20+
- MySQL 8.0+
- Redis 7+
- Git

---

## 🚀 Quick Start

### Using Docker (Recommended)

```bash
# 1. Clone the repository
git clone <repository-url>
cd alnasr-app

# 2. Copy environment file
cp .env.example .env

# 3. Build and start containers
docker-compose up -d --build

# 4. Access the app container
docker-compose exec app bash

# 5. Install dependencies and set up
composer install
php artisan key:generate
php artisan migrate --seed
php artisan l5-swagger:generate
php artisan storage:link

# 6. Exit container
exit
```

**Access the application:**
- **Web App**: http://localhost:8000
- **API Docs**: http://localhost:8000/api/documentation
- **phpMyAdmin**: http://localhost:8080

**Default Credentials:**
- Email: `admin@admission.edu`
- Password: `password`

### Local Development Setup

```bash
# 1. Install dependencies
composer install
npm install

# 2. Environment setup
cp .env.example .env
php artisan key:generate

# 3. Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admission_system
DB_USERNAME=root
DB_PASSWORD=your_password

# 4. Run migrations
php artisan migrate --seed

# 5. Generate API documentation
php artisan l5-swagger:generate

# 6. Build frontend assets
npm run build

# 7. Start servers (in separate terminals)
php artisan serve
php artisan queue:work
npm run dev  # for development
```

---

## 🗄️ Database Schema

### Core Tables

```
users
├── id, name, email, password
├── phone, address, date_of_birth, gender
└── email_verified_at, remember_token

roles & permissions (Spatie)
├── roles: super_admin, admin, faculty, student
└── permissions: granular access control

students
├── id, user_id, program_id
├── student_id (unique), national_id (unique)
├── full_name, enrollment_date, graduation_date
└── status, cumulative_gpa, credits_earned/attempted

applicants
├── id, first_name, last_name, email, phone
├── program_id, term_id, status
├── high_school_gpa, entrance_test_score
├── ranking_score, rank_position
└── documents relation

programs & departments
├── programs: code, name, degree_type, credits_required
└── departments: code, name, head_of_department_id

courses
├── id, code, name, credits, level
├── department_id, prerequisites (many-to-many)
└── is_elective, is_active

terms
├── id, name, code, type, year
├── start_date, end_date
├── registration_start/end, add_drop_deadline
└── is_active

course_sections
├── id, course_id, term_id, faculty_id
├── section_number, capacity, enrolled_count
└── room, schedule, delivery_mode

enrollments (pivot)
├── id, student_id, course_section_id, term_id
├── status (enrolled/dropped/withdrawn/completed)
├── grade, letter_grade, grade_points
└── enrollment_date, drop_date

waitlists
├── id, student_id, course_section_id, term_id
├── position, status
└── notified_at, enrolled_at

documents
├── id, applicant_id, document_type
├── file_name, file_path, mime_type, file_size
└── verification_status, verified_by, verified_at

audit_logs
├── id, user_id, action
├── auditable_type, auditable_id
├── old_values, new_values
└── ip_address, user_agent

settings
├── id, key, value, type
└── group, description
```

---

## 📚 API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication Endpoints

#### 1. POST /api/auth/login
**Description:** Authenticate user and receive access token

**Request:**
```json
POST /api/login
Content-Type: application/json

{
  "email": "admin@admission.edu",
  "password": "password"
}
```

**Response (200 OK):**
```json
{
  "user": {
    "id": 1,
    "name": "Super Admin",
    "email": "admin@admission.edu",
    "roles": [
      {
        "id": 1,
        "name": "super_admin"
      }
    ]
  },
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz1234567890"
}
```

**Usage:**
```bash
# Store token and use in subsequent requests
curl -H "Authorization: Bearer YOUR_TOKEN" \
     http://localhost:8000/api/students
```

---

#### 2. POST /api/applications
**Description:** Submit new admission application

**Request:**
```json
POST /api/admissions/applications
Content-Type: application/json

{
  "first_name": "Ahmed",
  "last_name": "Mohammed",
  "email": "ahmed.mohammed@example.com",
  "phone": "+966501234567",
  "date_of_birth": "2005-05-15",
  "gender": "male",
  "nationality": "Saudi Arabia",
  "address": "Riyadh, Saudi Arabia",
  "program_id": 1,
  "term_id": 1,
  "high_school_name": "Al Nasr High School",
  "high_school_gpa": 3.8,
  "high_school_graduation_year": 2023,
  "personal_statement": "I am passionate about computer science and eager to pursue my education at Al Nasr University..."
}
```

**Response (201 Created):**
```json
{
  "id": 42,
  "first_name": "Ahmed",
  "last_name": "Mohammed",
  "email": "ahmed.mohammed@example.com",
  "program_id": 1,
  "term_id": 1,
  "status": "pending",
  "created_at": "2024-11-02T10:30:00.000000Z"
}
```

---

#### 3. POST /api/enrollments
**Description:** Enroll student in course section

**Request:**
```json
POST /api/enrollments
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "student_id": 5,
  "course_section_id": 12,
  "term_id": 1
}
```

**Response (201 Created):**
```json
{
  "id": 87,
  "student_id": 5,
  "course_section_id": 12,
  "term_id": 1,
  "status": "enrolled",
  "enrollment_date": "2024-11-02",
  "courseSection": {
    "id": 12,
    "course": {
      "code": "CS101",
      "name": "Introduction to Computer Science",
      "credits": 3
    },
    "section_number": "001",
    "faculty": {
      "user": {
        "name": "Dr. Sarah Ahmed"
      }
    }
  }
}
```

**Error Response (400 Bad Request):**
```json
{
  "message": "Prerequisites not met",
  "missing_prerequisites": [
    {
      "course": "Introduction to Programming",
      "code": "CS100",
      "min_grade": 2.0
    }
  ]
}
```

---

### Complete API Endpoints

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| POST | /api/register | User registration | No |
| POST | /api/login | User login | No |
| POST | /api/logout | User logout | Yes |
| POST | /api/forgot-password | Request password reset | No |
| POST | /api/reset-password | Reset password | No |
| GET | /api/user | Get authenticated user | Yes |
| **Students** |
| GET | /api/students | List all students | Yes |
| POST | /api/students | Create student | Yes |
| GET | /api/students/{id} | Get student details | Yes |
| PUT | /api/students/{id} | Update student | Yes |
| DELETE | /api/students/{id} | Delete student | Yes |
| **Programs & Courses** |
| GET | /api/programs | List programs | Yes |
| POST | /api/programs | Create program | Yes |
| GET | /api/courses | List courses | Yes |
| POST | /api/courses | Create course | Yes |
| **Admissions** |
| GET | /api/admissions/applications | List applications | Yes |
| POST | /api/admissions/applications | Submit application | No |
| POST | /api/admissions/applications/{id}/submit | Submit for review | Yes |
| POST | /api/admissions/applications/{id}/documents | Upload document | Yes |
| POST | /api/admissions/applications/{id}/review | Review application | Yes |
| **Enrollments** |
| GET | /api/enrollments | List enrollments | Yes |
| POST | /api/enrollments | Enroll in course | Yes |
| GET | /api/enrollments/available-sections | Get available sections | Yes |
| POST | /api/enrollments/{id}/drop | Drop course | Yes |
| POST | /api/enrollments/{id}/withdraw | Withdraw from course | Yes |
| **Grades** |
| GET | /api/grades/students/{id} | Get student grades | Yes |
| POST | /api/grades/enrollments/{id} | Enter grade | Yes |
| POST | /api/grades/course-sections/{id}/batch | Batch grade entry | Yes |
| POST | /api/grades/students/{id}/calculate-gpa | Calculate GPA | Yes |
| **Reports** |
| GET | /api/reports/enrollments | Enrollment report | Yes |
| GET | /api/reports/grades | Grade report | Yes |
| GET | /api/reports/capacity | Capacity report | Yes |
| GET | /api/reports/applicants | Applicant report | Yes |
| GET | /api/reports/transcripts/{id} | Student transcript | Yes |

**Full interactive API documentation:** http://localhost:8000/api/documentation

---

## 🧪 Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/AuthTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter test_user_can_login
```

### Test Coverage

- ✅ Authentication (register, login, logout)
- ✅ Student CRUD operations
- ✅ Enrollment validations (prerequisites, capacity, credits)
- ✅ Grade management and GPA calculation
- ✅ Admission application workflow
- ✅ Waitlist functionality
- ✅ API endpoint responses

---

## 🌍 Localization & RTL Support

The system supports **English** and **Arabic** with full RTL layout.

### Switch Language

- Web UI: Click language switcher in navigation
- API: Include `Accept-Language` header

```bash
curl -H "Accept-Language: ar" \
     -H "Authorization: Bearer TOKEN" \
     http://localhost:8000/api/students
```

### Translation Files
- `lang/en.json` - English translations
- `lang/ar.json` - Arabic translations
- `resources/css/rtl.css` - RTL styling

---

## 🚢 Deployment

### Production Checklist

1. **Environment Configuration**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://admission.alnasr.edu
```

2. **Optimize Application**
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

3. **Set Up Queue Worker** (Supervisor)
```ini
[program:laravel-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/storage/logs/queue.log
```

4. **Configure Cron Jobs**
```bash
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

5. **SSL Certificate** (Let's Encrypt)
6. **Database Backups** (automated daily)
7. **Monitoring** (Laravel Telescope or similar)

---

## ✅ Acceptance Criteria

### Test Scenarios

#### Scenario 1: Application Submission & Review
1. ✅ Applicant fills out online form
2. ✅ Applicant uploads required documents (transcript, ID, photo)
3. ✅ System validates file types and sizes
4. ✅ Applicant submits application
5. ✅ Admin reviews application in dashboard
6. ✅ Admin accepts application
7. ✅ System sends email notification to applicant
8. ✅ Application status changes to "accepted"

#### Scenario 2: Course Registration with Prerequisites
1. ✅ Student logs into portal
2. ✅ Student attempts to register for Advanced Course
3. ✅ System checks prerequisites
4. ✅ If prerequisites not met, system shows error with missing courses
5. ✅ If prerequisites met, system checks capacity
6. ✅ If course full, system offers waitlist option
7. ✅ Student successfully enrolls or joins waitlist

#### Scenario 3: Grade Entry and GPA Calculation
1. ✅ Faculty logs in and views assigned courses
2. ✅ Faculty selects a course section
3. ✅ Faculty enters numeric grades (0-100) for students
4. ✅ System converts to letter grades (A, B+, etc.)
5. ✅ System calculates grade points (0.0-4.0)
6. ✅ System computes semester GPA
7. ✅ System updates cumulative GPA
8. ✅ Student can view grades in portal

#### Scenario 4: Report Generation
1. ✅ Admin navigates to Reports section
2. ✅ Admin selects "Enrollment Report"
3. ✅ Admin filters by term and program
4. ✅ System generates report
5. ✅ Admin exports to CSV
6. ✅ File downloads with correct data

#### Scenario 5: Waitlist Auto-Enrollment
1. ✅ Course section is at full capacity
2. ✅ Student A joins waitlist (position 1)
3. ✅ Student B joins waitlist (position 2)
4. ✅ Enrolled student drops the course
5. ✅ System automatically enrolls Student A from waitlist
6. ✅ System sends email notification to Student A
7. ✅ Student B moves to position 1 on waitlist

---

## 📂 Project Structure

```
alnasr-app/
├── app/
│   ├── Exports/              # Excel export classes
│   ├── Http/
│   │   └── Controllers/
│   │       ├── API/          # API controllers
│   │       └── Auth/         # Auth controllers
│   ├── Jobs/                 # Background jobs
│   ├── Models/               # Eloquent models
│   └── Notifications/        # Email notifications
├── config/                   # Configuration files
├── database/
│   ├── factories/            # Model factories
│   ├── migrations/           # Database migrations (20 files)
│   └── seeders/              # Seeders
├── docker/                   # Docker configs
│   ├── nginx/
│   └── supervisor/
├── lang/                     # Translations
│   ├── ar.json
│   └── en.json
├── resources/
│   ├── css/                  # Styles + RTL
│   ├── js/                   # JavaScript
│   └── views/                # Blade templates
├── routes/
│   ├── api.php               # API routes
│   └── web.php               # Web routes
├── tests/                    # Tests
│   └── Feature/
├── .github/
│   └── workflows/
│       └── laravel.yml       # CI/CD pipeline
├── docker-compose.yml
├── Dockerfile
└── README.md
```

---

## 🤝 Support & Contributing

- **Documentation**: http://localhost:8000/api/documentation
- **Issues**: GitHub Issues
- **Email**: admin@admission.edu

---

## 📄 License

This project is licensed under the MIT License.

---

**Built with ❤️ for Al Nasr University**
# Graduation-project
