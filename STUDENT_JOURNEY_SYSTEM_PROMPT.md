# 🎓 Cursor AI Prompt: Complete Student Journey System
## نظام رحلة الطالب الكامل - من القبول إلى التخرج

---

## 📋 **استخدم هذا الـ Prompt مع Cursor AI:**

```
TASK: Build a Complete Student Journey Management System for Al-Nasr Technical University

PROJECT CONTEXT:
- University: جامعة النصر التقنية (Al-Nasr Technical University)
- Technology: Laravel 10+ with Blade templates
- Database: MySQL 8.0
- Styling: Tailwind CSS 3.x
- Language: Arabic (RTL) + English support
- Existing System: Admission, Course Registration, Grades modules (partially implemented)
- Purpose: Complete end-to-end student lifecycle management from admission to graduation

SYSTEM SCOPE - STUDENT JOURNEY PHASES:

Phase 1: 📝 Admission & Application
Phase 2: ✅ Acceptance & Account Creation  
Phase 3: 🎓 Student Onboarding
Phase 4: 📚 Academic Registration
Phase 5: 📖 Course Management
Phase 6: 📊 Grades & Performance
Phase 7: 📈 Academic Progress Tracking
Phase 8: 🎉 Graduation Processing

═══════════════════════════════════════════════════════════════════════

PHASE 1: 📝 ADMISSION & APPLICATION
═══════════════════════════════════════════════════════════════════════

1.1 PUBLIC APPLICATION FORM
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /apply (public, no authentication required)
File: resources/views/admission/application-form.blade.php

FEATURES:
✅ Multi-step application form (4 steps)
✅ Progress indicator (step 1/4, 2/4, etc.)
✅ Auto-save draft functionality
✅ Document upload (ID, certificate, photo, transcript)
✅ Program selection with prerequisites display
✅ Academic background (high school info)
✅ Personal information
✅ Contact information
✅ Emergency contact

STEP 1: Program Selection
- Dropdown of active programs
- Display: program name, duration, credits, tuition
- Show prerequisites and requirements
- "Learn More" button for each program

STEP 2: Personal Information
Fields:
- First name (AR), Last name (AR)
- First name (EN), Last name (EN)
- National ID (validated)
- Date of birth (date picker)
- Gender (male/female)
- Nationality (dropdown)
- Place of birth
- Marital status

STEP 3: Academic Background
Fields:
- High school name
- High school country
- High school graduation year
- High school GPA (out of 100)
- Certificate type (scientific, literary, etc.)
- Upload high school certificate (PDF/JPG, max 5MB)
- Upload transcript (PDF, max 5MB)
- Previous university (if transfer student)
- Transfer credits (if applicable)

STEP 4: Contact & Documents
Fields:
- Email (with confirmation)
- Mobile phone (with validation)
- Alternative phone
- Current address (full details)
- Permanent address (checkbox: same as current)
- Emergency contact name
- Emergency contact relationship
- Emergency contact phone
- Upload national ID (front & back)
- Upload personal photo (passport size)

Validation Rules:
- National ID: 10 digits, unique
- Email: valid format, unique
- Phone: starts with country code
- GPA: between 0 and 100
- Files: specific types, size limits
- Required fields marked with *

Submit Options:
- "Save Draft" - saves progress, can continue later
- "Submit Application" - final submission, cannot edit
- Draft expires after 30 days

After Submission:
- Display application number
- Send confirmation email
- Redirect to application status page
- Show estimated review time (3-5 business days)

Controller: App\Http\Controllers\Admission\ApplicationController
Methods:
- create() - show form
- store() - save draft
- submit() - final submission
- uploadDocument() - handle file uploads
- getDraft($email) - retrieve draft

Database Tables:
- applicants (main application data)
- applicant_documents (uploaded files)
- application_drafts (auto-saved drafts)

━━━━━━━━━━━━━━━━━━━━━━━━━

1.2 APPLICATION STATUS TRACKING
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /application/status/{application_number}
File: resources/views/admission/status.blade.php

Display:
✅ Current status with visual indicator
✅ Timeline of status changes
✅ Estimated completion date
✅ Next steps
✅ Contact registrar option

Status Types:
1. draft - "مسودة" (gray)
2. submitted - "تم التقديم" (blue)
3. under_review - "قيد المراجعة" (yellow)
4. pending_documents - "في انتظار مستندات" (orange)
5. accepted - "مقبول" (green)
6. rejected - "مرفوض" (red)
7. waiting_list - "قائمة الانتظار" (purple)

Timeline Component:
<div class="status-timeline">
    <div class="timeline-item completed">
        <span class="timeline-icon">✓</span>
        <span class="timeline-label">تم التقديم</span>
        <span class="timeline-date">2025-01-15 10:30 AM</span>
    </div>
    <div class="timeline-item active">
        <span class="timeline-icon">●</span>
        <span class="timeline-label">قيد المراجعة</span>
        <span class="timeline-date">جاري...</span>
    </div>
    <div class="timeline-item pending">
        <span class="timeline-icon">○</span>
        <span class="timeline-label">قرار القبول</span>
    </div>
</div>

Actions Available:
- View application details (read-only)
- Download submitted documents
- Upload missing documents (if requested)
- Withdraw application (with confirmation)
- Contact support

Notifications:
- Email on each status change
- SMS for important updates (accepted/rejected)
- In-app notifications

━━━━━━━━━━━━━━━━━━━━━━━━━

1.3 REGISTRAR REVIEW INTERFACE
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /registrar/applications (auth, role:registrar)
File: resources/views/registrar/applications/index.blade.php

Features:
✅ List all applications with filters
✅ Search by name, email, application number
✅ Filter by status, program, date range
✅ Sort by date, GPA, name
✅ Bulk actions (accept, reject, request documents)
✅ Export to Excel/CSV
✅ Dashboard with statistics

Table Columns:
- Application # (clickable)
- Applicant name
- Program
- GPA
- Status
- Applied date
- Actions

Filters Panel:
- Status: dropdown (all, submitted, under_review, etc.)
- Program: dropdown (all programs)
- Date range: from/to date pickers
- GPA range: min/max sliders
- Documents: complete/incomplete

Bulk Actions:
- Select multiple applications (checkboxes)
- "Mark as Under Review"
- "Request Documents"
- "Send Email"
- "Export Selected"

Application Detail View:
Route: /registrar/applications/{id}
File: resources/views/registrar/applications/show.blade.php

Display:
✅ Applicant full information (all fields)
✅ Documents viewer/downloader
✅ Application timeline
✅ Ranking score (auto-calculated)
✅ Comparison with admission criteria
✅ Previous communications
✅ Internal notes section

Actions:
- Accept application → creates student account
- Reject application → with reason
- Request additional documents → send email
- Schedule interview (if required)
- Add internal note (visible to registrars only)
- Send message to applicant

Ranking Algorithm:
Score = (GPA × 60%) + (Documents Completeness × 20%) + 
        (Application Completeness × 10%) + (Early Application Bonus × 10%)

Documents Completeness:
- National ID: 10%
- High school certificate: 30%
- Transcript: 30%
- Personal photo: 10%
- Other documents: 20%

Decision Actions:
✅ Accept Button:
   - Confirm dialog
   - Auto-generate student ID (format: year + program code + sequence)
   - Create user account (email as username)
   - Generate random temporary password
   - Send welcome email with credentials
   - Change status to "accepted"
   - Log action in audit trail

✅ Reject Button:
   - Reason required (dropdown + text)
   - Confirm dialog
   - Send rejection email (professional, helpful)
   - Change status to "rejected"
   - Option to add to waiting list
   - Log action

Reasons for Rejection:
- Does not meet GPA requirements
- Incomplete documents
- Program capacity reached
- Does not meet program prerequisites
- Other (specify)

═══════════════════════════════════════════════════════════════════════

PHASE 2: ✅ ACCEPTANCE & ACCOUNT CREATION
═══════════════════════════════════════════════════════════════════════

2.1 ACCOUNT AUTO-CREATION
━━━━━━━━━━━━━━━━━━━━━━━━━

When Registrar Accepts Application:

Step 1: Create User Account
Table: users
Fields:
- name: from application (AR name)
- email: from application
- password: bcrypt(random 8-char password)
- status: 'active'
- created_at, updated_at

Step 2: Assign Role
Table: model_has_roles (Spatie)
- Assign role: 'student'

Step 3: Create Student Record
Table: students
Fields:
- user_id: from created user
- student_id: auto-generated (format: YYYYPPSSSS)
  * YYYY: year (2025)
  * PP: program code (CS, BA, etc.)
  * SSSS: sequence number (0001, 0002, ...)
- program_id: from application
- national_id: from application
- full_name: first + last name
- enrollment_date: today
- admission_year: current year
- admission_term_id: current active term
- status: 'active'
- cumulative_gpa: 0.00
- total_credits_earned: 0
- total_credits_attempted: 0
- photo_path: copy from application
- id_document_path: copy from application

Step 4: Link Application
- Update applicants table:
  * student_id: newly created student ID
  * status: 'accepted'
  * reviewed_by: current registrar ID
  * reviewed_at: now()

Step 5: Send Welcome Email
Template: emails/student/welcome.blade.php
Content:
- Congratulations message
- Student ID
- Temporary password
- Link to activate account
- Next steps
- Important dates
- Contact information

Email Subject: "مبروك! تم قبولك في جامعة النصر التقنية 🎉"

Email Body:
```
عزيزي/عزيزتي [Student Name],

نبارك لك قبولك في جامعة النصر التقنية!

معلومات حسابك:
━━━━━━━━━━━━━━━━━━━━━━
الرقم الجامعي: [Student ID]
البريد الإلكتروني: [Email]
كلمة المرور المؤقتة: [Temporary Password]

رابط تفعيل الحساب:
[Activation Link]

الخطوات التالية:
━━━━━━━━━━━━━━━━━━━━━━
1. قم بتفعيل حسابك من الرابط أعلاه
2. غيّر كلمة المرور
3. أكمل معلومات ملفك الشخصي
4. راجع الإرشادات الأكاديمية
5. سجّل في المقررات الدراسية

المواعيد المهمة:
━━━━━━━━━━━━━━━━━━━━━━
بداية التسجيل: [Registration Start]
نهاية التسجيل: [Registration End]
بداية الدراسة: [Term Start]

لأي استفسار، تواصل معنا:
📧 [Support Email]
📞 [Support Phone]

مع تحياتنا،
فريق القبول والتسجيل
جامعة النصر التقنية
```

Step 6: Create Audit Log
Table: audit_logs
- user_id: registrar ID
- action: 'applicant_accepted'
- model_type: 'Applicant'
- model_id: applicant ID
- changes: JSON of created records
- ip_address, user_agent
- created_at

━━━━━━━━━━━━━━━━━━━━━━━━━

2.2 ACCOUNT ACTIVATION
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/activate/{token}
File: resources/views/student/activate.blade.php

Process:
1. Verify activation token (valid, not expired)
2. Show activation form
3. Student must:
   - Confirm email
   - Set new password (8+ chars, mixed case, numbers)
   - Confirm password
   - Agree to terms & conditions
   - Set security question (optional)

Form Fields:
- Email (readonly, from token)
- New Password (with strength indicator)
- Confirm Password
- Security Question (dropdown)
- Security Answer
- [ ] I agree to terms and conditions (link)
- [ ] I agree to privacy policy (link)

Password Strength Indicator:
- Weak (red): < 8 chars or simple
- Medium (yellow): 8+ chars, mixed case
- Strong (green): 8+ chars, mixed case, numbers, symbols

After Activation:
- Mark email_verified_at in users table
- Change password from temporary to new one
- Redirect to first-time login wizard
- Log action

━━━━━━━━━━━━━━━━━━━━━━━━━

2.3 FIRST-TIME LOGIN WIZARD
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/welcome-wizard
File: resources/views/student/welcome-wizard.blade.php

Multi-step wizard (5 steps):

Step 1: Welcome & Overview
- Welcome message with student name
- Brief introduction to system
- Video tour (optional)
- "Let's Get Started" button

Step 2: Complete Your Profile
Fields:
- Upload better photo (optional but recommended)
- Phone number (verify via SMS)
- Alternative email
- Date of birth (confirm from application)
- Address (confirm from application)
- Bio/About me (optional)
- Interests (optional)
- Social media links (optional)

Step 3: Emergency Contact
Fields:
- Emergency contact name (required)
- Relationship (dropdown)
- Phone number (required)
- Alternative phone
- Email (optional)
- Address (optional)

Step 4: Academic Preferences
- Preferred communication method (email/SMS/both)
- Notification preferences (checkboxes)
  [ ] Course registration reminders
  [ ] Grade posting alerts
  [ ] Important announcements
  [ ] Upcoming deadlines
  [ ] Event notifications
- Language preference (Arabic/English)
- Time zone

Step 5: System Tour
- Interactive guide:
  * Dashboard overview
  * Course registration
  * View schedule
  * Check grades
  * Download transcript
  * Update profile
- Tips and shortcuts
- FAQs
- Support resources

Completion:
- Mark profile as complete
- Award "Welcome Bonus" badge (gamification)
- Redirect to student dashboard
- Show success message

═══════════════════════════════════════════════════════════════════════

PHASE 3: 🎓 STUDENT ONBOARDING
═══════════════════════════════════════════════════════════════════════

3.1 STUDENT DASHBOARD (HOME)
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/dashboard
File: resources/views/student/dashboard.blade.php

Layout Structure:
┌─────────────────────────────────────────────────────┐
│ Header: Welcome [Student Name] | [Semester Name]   │
├─────────────────────────────────────────────────────┤
│ Quick Stats (4 cards in row):                      │
│ [GPA] [Credits] [Current Courses] [Next Class]     │
├─────────────────────────────────────────────────────┤
│ Left Column (60%):                                  │
│ ┌─ Current Enrollments ─────────────────┐          │
│ │ List of current courses                │          │
│ │ - Course code & name                   │          │
│ │ - Instructor                            │          │
│ │ - Schedule                              │          │
│ │ - Next session                          │          │
│ └────────────────────────────────────────┘          │
│ ┌─ Upcoming Deadlines ──────────────────┐          │
│ │ - Assignment due dates                 │          │
│ │ - Exam dates                            │          │
│ │ - Registration deadlines                │          │
│ └────────────────────────────────────────┘          │
├─────────────────────────────────────────────────────┤
│ Right Column (40%):                                 │
│ ┌─ Quick Actions ───────────────────────┐          │
│ │ [Register for Courses]                 │          │
│ │ [View Schedule]                         │          │
│ │ [Check Grades]                          │          │
│ │ [Download Transcript]                   │          │
│ │ [Update Profile]                        │          │
│ └────────────────────────────────────────┘          │
│ ┌─ Announcements ───────────────────────┐          │
│ │ Latest news and updates                 │          │
│ └────────────────────────────────────────┘          │
│ ┌─ Academic Calendar ───────────────────┐          │
│ │ Mini calendar with important dates      │          │
│ └────────────────────────────────────────┘          │
└─────────────────────────────────────────────────────┘

Quick Stats Cards:

Card 1: GPA
- Large number: current GPA (e.g., 3.75)
- Label: "المعدل التراكمي"
- Icon: star
- Color: gradient blue
- Trend indicator: ↑ 0.15 from last semester

Card 2: Credits
- Large number: credits earned / total required (e.g., 45/120)
- Label: "الساعات المكتسبة"
- Icon: book
- Color: gradient green
- Progress bar

Card 3: Current Courses
- Large number: count (e.g., 5)
- Label: "المقررات الحالية"
- Icon: layers
- Color: gradient purple
- Link to view all

Card 4: Next Class
- Time: e.g., "1:30 PM"
- Course name
- Label: "الحصة التالية"
- Icon: clock
- Color: gradient orange
- Location

Current Enrollments Section:
For each course:
┌──────────────────────────────────────┐
│ CS101 - Introduction to Programming  │
│ 👨‍🏫 Dr. Ahmed Ali                      │
│ 📅 Sun/Tue 10:00-11:30 AM            │
│ 📍 Room A-301                        │
│ Next: Tomorrow at 10:00 AM           │
│ [View Details] [Course Materials]    │
└──────────────────────────────────────┘

Quick Actions Buttons:
- Large, colorful, icon-based
- Each with:
  * Icon
  * Title
  * Short description
  * Click opens respective page

Announcements:
- Latest 5 announcements
- Show: date, title, excerpt
- "View All" link
- Types: academic, administrative, events

Academic Calendar:
- Mini calendar widget
- Highlight important dates:
  * Registration periods (blue)
  * Exams (red)
  * Holidays (green)
  * Deadlines (yellow)
- Click date for details

Controller: App\Http\Controllers\Student\DashboardController
Methods:
- index() - main dashboard
- quickStats() - API for stats
- upcomingDeadlines() - get deadlines
- announcements() - latest announcements

━━━━━━━━━━━━━━━━━━━━━━━━━

3.2 STUDENT PROFILE
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/profile
File: resources/views/student/profile/show.blade.php

Tabs:
1. Personal Information
2. Academic Information
3. Contact Information
4. Documents
5. Account Settings

Tab 1: Personal Information
Display (with edit button):
- Full name (AR/EN)
- National ID
- Date of birth
- Gender
- Nationality
- Place of birth
- Marital status
- Photo

Edit Mode:
Route: /student/profile/edit
- Can edit: phone, address, photo
- Cannot edit: name, national ID, DOB (must contact registrar)

Tab 2: Academic Information
Display (read-only):
- Student ID
- Program name
- Department
- College
- Enrollment date
- Expected graduation
- Academic standing
- Cumulative GPA
- Total credits earned
- Credits remaining
- Current semester

Academic Standing Logic:
- Dean's List: GPA ≥ 3.70
- Good Standing: GPA ≥ 3.00
- Acceptable: GPA ≥ 2.00
- Academic Probation: GPA ≥ 1.70
- Academic Suspension: GPA < 1.70

Tab 3: Contact Information
Display (with edit button):
- Email (primary, verified)
- Alternative email
- Mobile phone (verified)
- Alternative phone
- Current address
- Permanent address
- Emergency contact (name, relationship, phone)

Edit Mode:
- Can update all fields
- Email change requires verification
- Phone change requires SMS verification

Tab 4: Documents
List of uploaded documents:
For each document:
- Document type
- File name
- Upload date
- Size
- Status (pending/approved)
- Actions: [View] [Download] [Replace]

Document types:
- National ID (front/back)
- High school certificate
- Personal photo
- Transcript
- Transfer documents (if applicable)
- Other documents

Upload new document:
- Button: "Upload New Document"
- Modal with:
  * Document type (dropdown)
  * File upload (drag & drop)
  * Description (optional)
  * Submit button

Tab 5: Account Settings
Sections:
a) Change Password
- Current password
- New password (with strength meter)
- Confirm new password
- Submit button

b) Security
- Two-factor authentication (enable/disable)
- Security question & answer
- Login history (last 10 logins)
  * Date/time
  * IP address
  * Device/browser
  * Location (if available)

c) Preferences
- Language (Arabic/English)
- Time zone
- Date format
- Notification preferences
- Email frequency (instant/daily digest/weekly)

d) Privacy
- Profile visibility (public/students only/private)
- Show email to others (yes/no)
- Show phone to others (yes/no)

e) Danger Zone
- Download my data (GDPR compliance)
- Deactivate account (disabled - must contact registrar)
- Delete account (disabled - must contact registrar)

═══════════════════════════════════════════════════════════════════════

PHASE 4: 📚 ACADEMIC REGISTRATION
═══════════════════════════════════════════════════════════════════════

4.1 COURSE REGISTRATION
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/registration
File: resources/views/student/registration/index.blade.php

Registration Window Check:
IF not in registration window:
- Show banner: "Registration opens on [date] at [time]"
- Display countdown timer
- Disable all registration buttons
- Show previous semester courses (for reference)

IF in registration window:
- Show time remaining: "Registration closes in X days Y hours"
- Enable all features
- Show registered/available credits

Layout:
┌─────────────────────────────────────────────────────┐
│ Registration Status Bar:                            │
│ Credits: 12/18 | Status: Open | Ends: Jan 25, 2025 │
├─────────────────────────────────────────────────────┤
│ Filters:                                            │
│ [Search] [Department] [Level] [Days] [Time] [Clear]│
├─────────────────────────────────────────────────────┤
│ Available Courses (Left 70%):                       │
│ ┌─ Course Card ─────────────────────────────────┐  │
│ │ CS201 - Data Structures                       │  │
│ │ 👨‍🏫 Dr. Ahmad    📚 3 Credits    📅 Sun/Tue      │  │
│ │ 🕐 10:00-11:30   📍 A-301      👥 25/40        │  │
│ │ Prerequisites: CS101 (✓ Passed)                │  │
│ │ [Register] [Details] [Waitlist: 3]            │  │
│ └───────────────────────────────────────────────┘  │
├─────────────────────────────────────────────────────┤
│ My Registration (Right 30%):                        │
│ ┌─ Registered Courses ──────────────────────────┐  │
│ │ CS201 - Data Structures (3 credits)           │  │
│ │ Status: Registered ✓                           │  │
│ │ [Drop] [View Details]                          │  │
│ │                                                 │  │
│ │ Total: 12 credits                              │  │
│ │ Remaining: 6 credits available                 │  │
│ │                                                 │  │
│ │ [Generate Schedule] [Submit Registration]     │  │
│ └────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────┘

Course Card Details:
For each course section:
- Course code & name
- Instructor name (with photo)
- Credits
- Schedule (days & times)
- Room/location
- Current enrollment / capacity
- Prerequisites with status:
  ✓ CS101 (Passed with B+)
  ✗ MA102 (Not taken)
  ⚠ PH101 (Failed - need to retake)
- Status indicators:
  * Available (green)
  * Almost full (yellow, < 5 seats)
  * Full - Join waitlist (red)
  * Closed (gray)
- Actions:
  * [Register] - if available
  * [Waitlist] - if full
  * [Details] - show full info
  * [×] Drop - if already registered

Registration Validation (Real-time):
Before allowing registration, check:

1. ✅ Registration Window
   - Must be within start and end dates
   - Show error if outside window

2. ✅ Prerequisites
   - All required courses must be passed
   - Show which prerequisites are missing
   - Allow override with registrar approval

3. ✅ Credit Limit
   - Default max: 18 credits per semester
   - Can vary based on GPA:
     * GPA ≥ 3.70: up to 21 credits
     * GPA < 2.00: max 12 credits (probation)
   - Show remaining credits available

4. ✅ Time Conflicts
   - Check if new course overlaps with registered courses
   - Show visual conflict indicator
   - Prevent registration if conflict exists

5. ✅ Capacity
   - Check current enrollment vs max capacity
   - If full, offer waitlist option
   - Update count in real-time

6. ✅ Already Registered
   - Check if student already in this course section
   - Check if student passed this course before
   - Prevent duplicate registration

Registration Process:

Step 1: Click [Register] button
- Show loading spinner
- Run all validations

Step 2: Validation Results
IF all passed:
  - Create enrollment record
  - Update course section enrolled_count
  - Add to "My Registration" panel
  - Show success message with checkmark animation
  - Update credits counter
  - Enable [Drop] button

IF failed:
  - Show error modal with details:
    "Cannot Register"
    Reason: [specific reason]
    [Details]
    [OK] button
  
  Possible reasons:
  - Prerequisites not met: Show list of missing prereqs
  - Time conflict: Show conflicting course
  - Credit limit exceeded: Show current/max credits
  - Course full: Offer waitlist option
  - Already registered: Show message

Step 3: Waitlist Option (if course full)
- Show modal:
  "This course is full. Would you like to join the waitlist?"
  Current position: #3
  Estimated wait time: 1-3 days
  [Join Waitlist] [Cancel]
  
- If joins waitlist:
  * Create waitlist record with position
  * Send email notification
  * Show waitlist badge on course card
  * When seat opens, auto-enroll and notify

Drop Course Process:

Step 1: Click [Drop] button
- Show confirmation dialog:
  "Are you sure you want to drop [Course Name]?"
  Warning: This action cannot be undone.
  [Yes, Drop Course] [Cancel]

Step 2: Confirm Drop
- Check drop deadline
- IF before deadline:
  * Remove enrollment
  * Decrease enrolled_count
  * Free up credits
  * Process waitlist (enroll first in queue)
  * Show success message
  
- IF after deadline:
  * Show error: "Drop deadline has passed"
  * Suggest: "Contact registrar for late drop"

My Registration Panel:
- Live updating list of registered courses
- Show for each:
  * Course code & name
  * Credits
  * Schedule
  * Status (registered/waitlisted/pending)
  * [Drop] button (if before deadline)

- Summary:
  * Total credits: X
  * Remaining: Y (max is Z)
  * Progress bar

- Actions:
  * [Generate Schedule] - creates visual timetable
  * [Submit Registration] - final confirmation (if required)
  * [Print] - print course list

Advanced Features:

A) Search & Filters:
- Text search: course code, name, instructor
- Department filter: dropdown of all departments
- Level filter: 100, 200, 300, 400, etc.
- Days filter: select preferred days
- Time range: morning/afternoon/evening
- Instructor filter: search by instructor name
- Credits filter: 1, 2, 3, 4 credits
- Status filter: available, almost full, has waitlist
- Delivery mode: in-person, online, hybrid

B) Saved Schedules:
- Save multiple schedule combinations
- Name: "Plan A", "Plan B", etc.
- Compare schedules side-by-side
- Quick switch between plans

C) Course Recommendations:
- Based on program requirements
- Based on prerequisites met
- Based on peer reviews/ratings
- "Students who took this also took..."

D) Shopping Cart:
- Add courses to cart before registering
- Review all at once
- Check for conflicts in cart
- Register all with one click

Controller: App\Http\Controllers\Student\RegistrationController
Methods:
- index() - main registration page
- availableCourses() - get list with filters
- checkPrerequisites($sectionId) - validate
- enroll($sectionId) - register student
- drop($enrollmentId) - drop course
- joinWaitlist($sectionId) - add to waitlist
- myEnrollments() - get student's courses

Service: App\Services\CourseRegistrationService
Methods:
- validateRegistration($studentId, $sectionId)
- checkTimeConflict($studentId, $sectionId)
- checkCreditLimit($studentId, $credits)
- checkPrerequisites($studentId, $courseId)
- processWaitlist($sectionId)

━━━━━━━━━━━━━━━━━━━━━━━━━

4.2 COURSE SCHEDULE VIEW
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/schedule
File: resources/views/student/schedule/index.blade.php

View Options:
1. Calendar View (default)
2. List View
3. Timeline View

Calendar View:
- Weekly grid layout
- Days: Saturday to Friday (or custom)
- Time slots: 8 AM to 8 PM
- Each course as colored block:
  * Course code
  * Room number
  * Time range
  * Instructor (on hover)
  * Click for details

Visual Design:
┌────┬────────────┬────────────┬────────────┬────────────┬────────────┐
│Time│ Saturday   │ Sunday     │ Monday     │ Tuesday    │ Wednesday  │
├────┼────────────┼────────────┼────────────┼────────────┼────────────┤
│8:00│            │            │            │            │            │
│8:30│            │ CS201      │            │ CS201      │            │
│9:00│            │ A-301      │            │ A-301      │            │
│9:30│            │ Dr. Ahmad  │            │ Dr. Ahmad  │            │
├────┼────────────┼────────────┼────────────┼────────────┼────────────┤
│10:0│ MA102      │            │ MA102      │            │            │
│10:3│ B-201      │            │ B-201      │            │            │
│11:0│            │            │            │            │            │
└────┴────────────┴────────────┴────────────┴────────────┴────────────┘

Color Coding:
- Each course has unique color
- Color legend below calendar
- Opacity for online classes
- Striped pattern for hybrid

List View:
Grouped by day:

📅 Saturday:
  ┌─ MA102 - Calculus II ──────────────────────┐
  │ 🕐 10:00 - 11:30 AM                         │
  │ 📍 Room B-201                                │
  │ 👨‍🏫 Dr. Fatima Hassan                        │
  │ 📚 3 Credits                                 │
  │ [View Course] [Course Materials]            │
  └──────────────────────────────────────────────┘

📅 Sunday:
  [Similar cards for Sunday courses]

Timeline View:
Linear timeline showing:
- Current time indicator (moving line)
- Past classes (grayed out)
- Current class (highlighted)
- Upcoming classes (normal)
- Breaks between classes

Actions:
- [Export to PDF] - printable schedule
- [Export to iCal] - add to Google/Outlook calendar
- [Share] - generate shareable link
- [Print] - printer-friendly version
- [Set Reminders] - get notifications before class

Filters:
- Show: All | In-person Only | Online Only
- Current week / Next week / Full semester

Additional Info Panels:

A) Today's Classes:
Quick view of today's schedule:
- Next class: time, location
- Classes remaining today: count
- Total hours today: sum

B) Weekly Summary:
- Total class hours: X
- Busiest day: [Day] (Y hours)
- Free days: [List]
- Most common time: [Time range]

C) Conflicts Warning:
IF conflicts exist:
- Show warning banner
- List conflicting courses
- Suggest: "Contact registrar"

Controller: App\Http\Controllers\Student\ScheduleController
Methods:
- index() - main schedule page
- calendar() - weekly grid data
- list() - list view data
- export() - PDF/iCal generation
- reminders() - set notifications

━━━━━━━━━━━━━━━━━━━━━━━━━

4.3 COURSE DETAILS & MATERIALS
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/courses/{enrollment_id}
File: resources/views/student/courses/show.blade.php

Page Structure:

Header:
- Course code & full name
- Instructor info (photo, name, email, office hours)
- Meeting times & location
- Credits & section number

Tabs:
1. Overview
2. Syllabus
3. Materials
4. Assignments
5. Grades
6. Classmates

Tab 1: Overview
- Course description
- Learning objectives
- Prerequisites
- Textbook(s)
- Grading breakdown:
  * Midterm: 30%
  * Final: 40%
  * Assignments: 20%
  * Participation: 10%
- Important dates:
  * Midterm exam: [Date]
  * Final exam: [Date]
  * Project due: [Date]

Tab 2: Syllabus
- Full course syllabus (PDF viewer)
- Weekly schedule/topics
- Download button

Tab 3: Materials
List of course materials:
- Lecture notes (PPT/PDF)
- Readings
- Videos
- Links
- Supplementary materials

For each material:
┌─ Material Card ─────────────────────────┐
│ 📄 Lecture 1: Introduction               │
│ Uploaded: Jan 10, 2025                   │
│ Size: 2.5 MB                             │
│ [Download] [View] [Open in Browser]     │
└──────────────────────────────────────────┘

Tab 4: Assignments
List of assignments:
For each:
- Assignment name
- Due date & time (with countdown)
- Status: Not Started | In Progress | Submitted | Graded
- Score (if graded)
- [View Instructions] [Submit] buttons

Submission interface:
- Text editor (for written assignments)
- File upload (drag & drop)
- Support multiple files
- Submission confirmation
- Resubmission allowed before deadline (if enabled)

Tab 5: Grades
- Current grade breakdown
- Graded items with scores
- What-if calculator: "What if I get X% on final?"
- Grade history/changes

Tab 6: Classmates
- List of students in same section
- Photos, names, emails (if public)
- Study group formation
- Class group chat (if enabled)

═══════════════════════════════════════════════════════════════════════

PHASE 5: 📖 COURSE MANAGEMENT (During Semester)
═══════════════════════════════════════════════════════════════════════

5.1 ATTENDANCE TRACKING
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/attendance
File: resources/views/student/attendance/index.blade.php

For each enrolled course:
┌─ CS201 - Data Structures ───────────────────┐
│ Attendance: 85% (17/20 sessions)             │
│ Status: Good 🟢                               │
│                                               │
│ Session History:                              │
│ Jan 15: ✓ Present                            │
│ Jan 13: ✓ Present                            │
│ Jan 10: ✗ Absent                             │
│ Jan 08: E Excused                            │
│ [View Full History] [Request Excuse]        │
└───────────────────────────────────────────────┘

Attendance Status Colors:
- 🟢 Good: ≥ 85%
- 🟡 Warning: 75-84%
- 🔴 Critical: < 75% (may affect grade)

Request Excuse Feature:
- Select absent date
- Upload supporting document (medical report, etc.)
- Reason (text)
- Submit to instructor for approval

━━━━━━━━━━━━━━━━━━━━━━━━━

5.2 ANNOUNCEMENTS & NOTIFICATIONS
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/notifications
File: resources/views/student/notifications/index.blade.php

Notification Types:
1. Grade Posted 📊
2. Assignment Due 📝
3. Exam Schedule 📅
4. Announcement 📢
5. Registration Reminder 🔔
6. System Update ⚙️

Display:
- Unread count badge
- List of notifications (newest first)
- Group by date: Today, Yesterday, This Week, Older
- Mark as read/unread
- Mark all as read
- Delete notification

Each notification:
┌─ Notification Card ─────────────────────────┐
│ 🔵 [Icon] [Type]                    [Time]  │
│ Title/Subject                                │
│ Preview text...                              │
│ [View Details] [Mark as Read] [Delete]      │
└──────────────────────────────────────────────┘

Settings:
- Email notifications (on/off per type)
- SMS notifications (on/off)
- Push notifications (if PWA)
- Notification sound (on/off)
- Digest frequency (instant/daily/weekly)

━━━━━━━━━━━━━━━━━━━━━━━━━

5.3 ACADEMIC ADVISING
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/advising
File: resources/views/student/advising/index.blade.php

Features:
- Assigned academic advisor info
- Schedule meeting (calendar integration)
- Meeting history
- Advice notes
- Degree plan/roadmap
- Progress tracking

Degree Plan:
Visual roadmap showing:
- Completed courses ✓
- Currently enrolled courses →
- Upcoming required courses ○
- Elective options □

For each semester:
Year 1, Semester 1:
  ✓ CS101 (Completed - A)
  ✓ MA101 (Completed - B+)
  ✓ EN101 (Completed - A-)
  
Year 1, Semester 2:
  → CS201 (Current)
  → MA102 (Current)
  → PH101 (Current)

Year 2, Semester 1:
  ○ CS301 (Planned)
  ○ Database (Planned)

Progress Indicators:
- Completion: 45/120 credits (37%)
- Progress bar
- On track / Behind schedule
- Estimated graduation: [Date]

Meeting Scheduler:
- View advisor's available times
- Book 30-min slot
- Add meeting notes/agenda
- Receive confirmation
- Reminders before meeting

═══════════════════════════════════════════════════════════════════════

PHASE 6: 📊 GRADES & PERFORMANCE
═══════════════════════════════════════════════════════════════════════

6.1 GRADES VIEW
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/grades
File: resources/views/student/grades/index.blade.php

Current Semester Grades:
For each enrolled course:
┌─ CS201 - Data Structures ───────────────────┐
│ Instructor: Dr. Ahmad Ali                     │
│                                               │
│ Grade Breakdown:                              │
│ • Midterm Exam:    85/100 (30%) ━━━━━━━━━░  │
│ • Assignments:     90/100 (20%) ━━━━━━━━━━  │
│ • Participation:   95/100 (10%) ━━━━━━━━━━  │
│ • Final Exam:      ---/100 (40%) ░░░░░░░░░░  │
│                                               │
│ Current Grade: B+ (87.5%)                     │
│ Projected Final: A- (90% if 88+ on final)   │
│                                               │
│ [View Details] [Grade History] [What-If]    │
└───────────────────────────────────────────────┘

Grade History:
- All past semesters
- Expandable/collapsible by term

Term: Fall 2024
  CS101 - Introduction to Programming: A (4.00)
  MA101 - Calculus I: B+ (3.30)
  EN101 - English Composition: A- (3.70)
  PH101 - Physics I: B (3.00)
  
  Term GPA: 3.50
  Cumulative GPA: 3.50
  Credits Earned: 12

What-If Calculator:
"What grade do I need on the final to get [desired grade]?"
- Select course
- Select desired final grade
- Shows required score on remaining items
- Interactive sliders

Grade Change Requests:
If student believes grade is incorrect:
- [Request Review] button
- Fill form with reason
- Upload supporting evidence
- Submit to instructor
- Track request status

━━━━━━━━━━━━━━━━━━━━━━━━━

6.2 GPA CALCULATOR
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/gpa-calculator
File: resources/views/student/gpa-calculator.blade.php

Features:
1. Current GPA Display
   - Cumulative GPA (large)
   - Term GPA
   - Major GPA (if applicable)

2. GPA Trend Chart
   - Line graph showing GPA over time
   - X-axis: semesters
   - Y-axis: GPA (0-4.0)
   - Points for each term
   - Trend line

3. GPA Projection
   "If I get these grades next semester:"
   - Add hypothetical courses
   - Input expected grades
   - Calculate projected GPA
   - "Add to plan" feature

4. GPA Requirements
   Show requirements for:
   - Graduation: ≥ 2.00
   - Dean's List: ≥ 3.70
   - Honor Society: ≥ 3.50
   - Scholarship: ≥ 3.30
   - Good Standing: ≥ 2.00
   
   Display as progress bars with current position

5. Grade Distribution
   Pie chart or bar chart:
   - A grades: X%
   - B grades: Y%
   - C grades: Z%
   - etc.

═══════════════════════════════════════════════════════════════════════

PHASE 7: 📈 ACADEMIC PROGRESS TRACKING
═══════════════════════════════════════════════════════════════════════

7.1 DEGREE AUDIT
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/degree-audit
File: resources/views/student/degree-audit/index.blade.php

Purpose: Show complete picture of degree requirements and progress

Structure:

Overall Progress:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 45/120 (37%)

Requirements Breakdown:

1. General Education (30 credits)
   ━━━━━━━━━━━━━━━━━━░░░░░░░░░░ 18/30 (60%)
   
   Required Courses:
   ✓ EN101 - English I (3 credits) - Grade: A
   ✓ EN102 - English II (3 credits) - Grade: B+
   ✓ AR101 - Arabic I (3 credits) - Grade: A-
   → AR102 - Arabic II (3 credits) - In Progress
   ○ IS101 - Islamic Studies (3 credits) - Not Taken
   ○ PS101 - Psychology (3 credits) - Not Taken
   
2. Core Major (60 credits)
   ━━━━━━━━━━░░░░░░░░░░░░░░░░░░ 21/60 (35%)
   
   ✓ CS101 - Intro to Programming (4) - A
   ✓ CS102 - OOP (4) - B+
   → CS201 - Data Structures (4) - In Progress
   → CS202 - Algorithms (3) - In Progress
   ○ CS301 - Database Systems (4) - Not Taken
   [+10 more courses]
   
3. Major Electives (15 credits)
   ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ 0/15 (0%)
   
   Choose 5 courses from:
   □ CS401 - Machine Learning
   □ CS402 - Web Development
   □ CS403 - Mobile Apps
   [+15 more options]
   
4. General Electives (15 credits)
   ━━━━░░░░░░░░░░░░░░░░░░░░░░░░░░ 6/15 (40%)
   
   ✓ MU101 - Music Appreciation (3) - A
   ✓ AR201 - Art History (3) - B
   ○ Any course (9 credits remaining)

Legend:
✓ Completed
→ In Progress
○ Not Taken
✗ Failed (need retake)
E Exempt/Transferred

Actions:
- [Print Audit] - PDF version
- [Share with Advisor] - send via email
- [Plan Courses] - opens course planner
- [What If] - explore different program

What-If Analysis:
"What if I change my major to [X]?"
- Select different program
- Show new requirements
- Highlight transferable courses
- Show additional courses needed

━━━━━━━━━━━━━━━━━━━━━━━━━

7.2 ACADEMIC STANDING
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/academic-standing
File: resources/views/student/academic-standing.blade.php

Display:

Current Status: Good Standing 🟢
Effective Date: Fall 2024

Definition:
Good Standing means your cumulative GPA is 3.00 or higher.
You are eligible for all university privileges and activities.

Standing History:
Fall 2024: Good Standing
Spring 2024: Good Standing
Fall 2023: Dean's List 🌟
Spring 2023: Good Standing

Academic Standing Types:

1. Dean's List 🌟
   - Cumulative GPA ≥ 3.70
   - Benefits:
     * Letter of recognition
     * Certificate
     * Priority registration
     * Can enroll up to 21 credits

2. Good Standing 🟢
   - Cumulative GPA ≥ 3.00
   - Normal registration privileges

3. Acceptable Standing 🟡
   - Cumulative GPA ≥ 2.00
   - Normal privileges maintained
   - Encouraged to seek academic support

4. Academic Probation ⚠️
   - Cumulative GPA ≥ 1.70 but < 2.00
   - Restrictions:
     * Limited to 12 credits per semester
     * Required to meet with advisor
     * Must improve GPA or face suspension
   - Support available:
     * Tutoring services
     * Study skills workshops
     * Academic counseling

5. Academic Suspension 🔴
   - Cumulative GPA < 1.70
   - Suspended for one semester
   - Must apply for readmission
   - Conditions for return

Improvement Plan:
IF on probation:
  Show personalized improvement plan:
  - Target GPA for next semester
  - Recommended courses
  - Support resources
  - Advisor contact
  - Progress checkpoints

═══════════════════════════════════════════════════════════════════════

PHASE 8: 🎉 GRADUATION PROCESSING
═══════════════════════════════════════════════════════════════════════

8.1 GRADUATION ELIGIBILITY CHECK
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/graduation/check
File: resources/views/student/graduation/check.blade.php

Automatic Eligibility Check:

✅ Completed Requirements:
   ✓ Total Credits: 120/120 (100%)
   ✓ Cumulative GPA: 3.25 (≥ 2.00 required)
   ✓ Core Courses: All completed
   ✓ Major Requirements: All completed
   ✓ Electives: Sufficient credits
   ✓ No failing grades
   ✓ No outstanding fees
   ✓ No disciplinary issues

⚠️ Pending Requirements:
   ○ Final semester grades (in progress)
   ○ Exit survey completion
   ○ Library clearance

🎉 Graduation Status: Eligible

Estimated Graduation: May 2025

Next Steps:
1. Complete current semester
2. Submit graduation application
3. Pay graduation fees
4. Order cap & gown
5. Attend graduation ceremony

If NOT Eligible:
Show clear checklist of what's missing:

❌ Incomplete Requirements:
   ✗ Credits: 115/120 (5 credits short)
     → Need: Any 1 elective course (3-4 credits)
   
   ✗ Core Course: CS450 - Senior Project
     → Status: Not enrolled
     → Offered: Next semester
   
   ✓ GPA: 3.15 (meets minimum)
   ✓ Financial: No outstanding fees

Estimated Graduation: December 2025 (if enroll in CS450)

Actions: [Plan Next Semester] [Contact Advisor]

━━━━━━━━━━━━━━━━━━━━━━━━━

8.2 GRADUATION APPLICATION
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/graduation/apply
File: resources/views/student/graduation/apply.blade.php

Graduation Application Form:

Step 1: Verify Information
- Full name (as it will appear on diploma)
- Student ID
- Program
- Expected graduation date
- Cumulative GPA
- Total credits
- [Confirm] checkbox

Step 2: Ceremony Preferences
- Attend ceremony: Yes / No / Undecided
- Number of guests (max 4)
- Cap & gown size (dropdown)
- Special accommodations (if needed)
- Photography package (optional)

Step 3: Post-Graduation Plans
- Employment status:
  □ Already employed
  □ Job seeking
  □ Continuing education
  □ Other
  
- If employed:
  * Company name
  * Position
  * Start date
  
- If continuing education:
  * Institution
  * Program
  * Start date

Step 4: Alumni Information
- Preferred email (to stay connected)
- Phone number
- LinkedIn profile (optional)
- Join alumni association: Yes / No
- Volunteer for mentorship: Yes / No

Step 5: Exit Survey
Required feedback questions:
- Overall satisfaction (1-5 stars)
- Program quality
- Faculty support
- Facilities
- Career preparation
- Would you recommend university?
- Comments/suggestions

Step 6: Fees Payment
- Graduation fee: 500 SAR
- Diploma issuance: 200 SAR
- Cap & gown rental: 150 SAR
- Total: 850 SAR

Payment methods:
- Online (credit card)
- Bank transfer
- In-person at bursar's office

Step 7: Final Submission
- Review all information
- Agree to terms
- Submit application
- Receive confirmation email
- Application number

After Submission:
"Your graduation application has been submitted successfully!"
Application #: GRAD-2025-00123
Status: Under Review
Next Steps:
1. Wait for verification (3-5 days)
2. Complete any pending clearances
3. Attend mandatory graduation meeting (if applicable)
4. Receive diploma confirmation

━━━━━━━━━━━━━━━━━━━━━━━━━

8.3 TRANSCRIPT & DIPLOMA
━━━━━━━━━━━━━━━━━━━━━━━━━

Route: /student/transcript
File: resources/views/student/transcript/index.blade.php

Official Transcript:

Options:
1. View Online (unofficial)
2. Download PDF (unofficial)
3. Request Official (sealed, mailed)

Unofficial Transcript (Free):
Shows:
- Student information
- Program details
- Complete course history
- All grades
- Term GPAs
- Cumulative GPA
- Credits summary
- Academic standing history
- Honors/awards
- Watermark: "UNOFFICIAL TRANSCRIPT"

Actions:
- [View] - opens in browser
- [Download PDF] - saves to computer
- [Print] - printer-friendly version
- [Email to Self] - send copy

Official Transcript Request:

Form:
- Purpose: dropdown (job application, further studies, personal, other)
- Delivery method:
  □ Electronic (PDF via email)
  □ Physical (sealed envelope)
  
- If Physical:
  * Recipient name
  * Recipient address
  * Number of copies (1-5)
  * Rush delivery: +50 SAR
  
- Fee: 100 SAR per copy
- Processing time: 3-5 business days (10 days for physical)

Submit Request:
- Pay online
- Receive confirmation
- Track status
- Get notification when ready

Transcript includes:
- Official university seal
- Registrar's signature
- Security features (hologram, watermark)
- QR code for verification

Diploma:

Digital Diploma:
- Blockchain-verified
- Shareable link
- QR code for verification
- Cannot be altered
- Permanent record

Physical Diploma:
- Issued at graduation ceremony
- OR mailed after ceremony
- In protective folder
- With university seal
- Signed by president & dean

Lost Diploma Replacement:
- Request form
- Affidavit of loss
- Fee: 300 SAR
- 2-3 weeks processing

═══════════════════════════════════════════════════════════════════════

TECHNICAL REQUIREMENTS
═══════════════════════════════════════════════════════════════════════

CONTROLLERS TO CREATE/UPDATE:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. App\Http\Controllers\Admission\ApplicationController
   - create, store, submit, uploadDocument, getDraft, status

2. App\Http\Controllers\Student\DashboardController
   - index, quickStats, upcomingDeadlines, announcements

3. App\Http\Controllers\Student\ProfileController
   - show, edit, update, updatePhoto, updateDocument, changePassword

4. App\Http\Controllers\Student\RegistrationController
   - index, availableCourses, enroll, drop, waitlist, myEnrollments

5. App\Http\Controllers\Student\ScheduleController
   - index, calendar, export, reminders

6. App\Http\Controllers\Student\CourseController
   - show, materials, assignments, submitAssignment

7. App\Http\Controllers\Student\GradesController
   - index, show, history, whatIfCalculator

8. App\Http\Controllers\Student\DegreeAuditController
   - index, whatIf, print

9. App\Http\Controllers\Student\GraduationController
   - checkEligibility, application, submitApplication, transcript

10. App\Http\Controllers\Registrar\ApplicationReviewController
    - index, show, accept, reject, requestDocuments, bulkActions

SERVICES TO CREATE:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. App\Services\CourseRegistrationService
   - validateRegistration()
   - checkPrerequisites()
   - checkTimeConflict()
   - checkCreditLimit()
   - processWaitlist()
   - autoEnrollFromWaitlist()

2. App\Services\GpaCalculationService
   - calculateTermGpa()
   - calculateCumulativeGpa()
   - determineAcademicStanding()
   - projectGpa()
   - gradeToPoints()

3. App\Services\DegreeAuditService
   - checkRequirements()
   - calculateProgress()
   - getCompletedCourses()
   - getRemainingCourses()
   - whatIfAnalysis()

4. App\Services\GraduationService
   - checkEligibility()
   - processApplication()
   - generateTranscript()
   - issueDiploma()

5. App\Services\StudentAccountService
   - createFromApplication()
   - generateStudentId()
   - sendWelcomeEmail()
   - setupDefaultPreferences()

MODELS TO CREATE/UPDATE:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. App\Models\Applicant (update existing)
   - Add methods: submit(), accept(), reject()
   - Relationships: program, term, documents, reviewer

2. App\Models\Student (update existing)
   - Add methods: currentEnrollments(), calculateGpa(), degreeProgress()
   - Relationships: user, program, enrollments, grades, termRecords

3. App\Models\Enrollment (update existing)
   - Add methods: drop(), canDrop(), isActive()
   - Scopes: active(), completed(), currentTerm()

4. App\Models\Waitlist (existing)
   - Methods: processQueue(), getPosition(), autoEnroll()

5. App\Models\StudentTermRecord (existing)
   - Methods: calculateGpa(), updateCredits()

6. App\Models\GraduationApplication (new)
   - Fields: student_id, application_date, ceremony_attendance, status
   - Methods: submit(), approve(), generateDiploma()

7. App\Models\ApplicationDraft (new)
   - Fields: email, form_data (JSON), expires_at
   - Methods: save(), load(), extend()

REQUESTS TO CREATE:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. App\Http\Requests\ApplicationSubmitRequest
   - Validation for all application fields
   - File upload validation
   - Custom rules for national ID, GPA

2. App\Http\Requests\StudentProfileUpdateRequest
   - Validation for profile updates
   - Photo upload rules

3. App\Http\Requests\CourseEnrollmentRequest
   - Validation for course registration
   - Custom rules for prerequisites, conflicts

4. App\Http\Requests\GraduationApplicationRequest
   - Validation for graduation application
   - Payment validation

MIDDLEWARE TO CREATE:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. App\Http\Middleware\CheckRegistrationWindow
   - Verify registration period is active
   - Redirect if closed with message

2. App\Http\Middleware\CheckAcademicStanding
   - Verify student not suspended
   - Redirect if suspended

3. App\Http\Middleware\CheckGraduationEligibility
   - Verify student eligible for graduation
   - Redirect if not eligible

JOBS/QUEUES:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. App\Jobs\ProcessWaitlist
   - When student drops course
   - Auto-enroll next in waitlist
   - Send notification

2. App\Jobs\SendWelcomeEmail
   - Send to newly accepted students
   - Include credentials
   - Background processing

3. App\Jobs\CalculateGpaForTerm
   - Run at end of term
   - Update all student GPAs
   - Update academic standing

4. App\Jobs\SendRegistrationReminder
   - Before registration window
   - To all eligible students

5. App\Jobs\GenerateTranscript
   - Heavy PDF generation
   - Queue for background

NOTIFICATIONS:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. App\Notifications\ApplicationStatusChanged
   - On status change (accepted, rejected, etc.)
   - Via email + database

2. App\Notifications\WelcomeNewStudent
   - After acceptance
   - With credentials

3. App\Notifications\CourseEnrolled
   - After successful registration

4. App\Notifications\GradePosted
   - When instructor posts grade

5. App\Notifications\RegistrationOpening
   - Before registration window

6. App\Notifications\GraduationEligible
   - When student becomes eligible

VIEWS TO CREATE:
━━━━━━━━━━━━━━━━━━━━━━━━━

ALL views in resources/views/student/:
- dashboard.blade.php
- profile/show.blade.php
- profile/edit.blade.php
- registration/index.blade.php
- schedule/index.blade.php
- courses/show.blade.php
- grades/index.blade.php
- degree-audit/index.blade.php
- graduation/check.blade.php
- graduation/apply.blade.php
- transcript/index.blade.php

ALL views in resources/views/admission/:
- application-form.blade.php
- status.blade.php

ALL views in resources/views/registrar/:
- applications/index.blade.php
- applications/show.blade.php

ROUTES TO ADD:
━━━━━━━━━━━━━━━━━━━━━━━━━

Student Routes (authenticated):
- /student/dashboard
- /student/profile
- /student/registration
- /student/schedule
- /student/courses/{id}
- /student/grades
- /student/degree-audit
- /student/graduation/*
- /student/transcript

Public Routes:
- /apply
- /application/status/{number}

Registrar Routes:
- /registrar/applications
- /registrar/applications/{id}
- /registrar/applications/{id}/accept
- /registrar/applications/{id}/reject

DATABASE MIGRATIONS:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. Add columns to students table:
   - admission_term_id
   - photo_path
   - id_document_path

2. Add columns to applicants table:
   - reviewer_notes
   - interview_scheduled_at

3. Create application_drafts table

4. Create graduation_applications table

5. Update enrollments table:
   - Add dropped_reason
   - Add override_by (registrar ID)

SEEDERS:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. DemoStudentSeeder
   - Create sample students at different stages
   - With realistic data

2. SampleCoursesSeeder
   - Various courses across departments
   - With different statuses

DESIGN REQUIREMENTS:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. Use Tailwind CSS throughout
2. RTL support (Arabic primary)
3. Responsive design (mobile-first)
4. Consistent color scheme:
   - Primary: Blue (#1e40af)
   - Success: Green (#10b981)
   - Warning: Yellow (#f59e0b)
   - Danger: Red (#ef4444)

5. Icons: Font Awesome or Heroicons
6. Charts: Chart.js or ApexCharts
7. Date pickers: Flatpickr
8. Rich text editor: Quill or TinyMCE

SECURITY:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. All routes must have authentication
2. Role-based authorization (student role)
3. CSRF protection on all forms
4. Input validation on all submissions
5. File upload validation (type, size)
6. SQL injection prevention (Eloquent ORM)
7. XSS prevention (Blade escaping)
8. Rate limiting on sensitive actions
9. Audit logging for critical actions
10. Secure file storage (private disk)

TESTING:
━━━━━━━━━━━━━━━━━━━━━━━━━

Create feature tests for:
1. Application submission
2. Account creation
3. Course registration
4. Grade viewing
5. Graduation application

PERFORMANCE:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. Eager loading for relationships
2. Database indexing on foreign keys
3. Query result caching where appropriate
4. Lazy loading images
5. Pagination for large lists
6. Queue heavy operations

ACCESSIBILITY:
━━━━━━━━━━━━━━━━━━━━━━━━━

1. WCAG 2.1 AA compliance
2. Semantic HTML
3. ARIA labels
4. Keyboard navigation
5. Screen reader support
6. Color contrast ≥ 4.5:1

DELIVERABLES:
━━━━━━━━━━━━━━━━━━━━━━━━━

✅ All controllers with complete methods
✅ All models with relationships and methods
✅ All views with professional UI
✅ All routes properly configured
✅ All services with business logic
✅ All requests with validation
✅ All migrations executed
✅ All seeders with sample data
✅ All tests passing
✅ Documentation for each feature
✅ README with setup instructions

START CODING:
Build this complete student journey system from admission to graduation. 
Make it professional, user-friendly, and production-ready.
Focus on creating a seamless experience for students throughout their academic life.
Include proper error handling, validation, and user feedback at every step.
```

---

## 🎯 **كيفية استخدام هذا الـ Prompt:**

### **مع Cursor Composer:**
1. افتح Cursor Composer (`Ctrl + Shift + K`)
2. الصق الـ Prompt كاملاً
3. انتظر النتيجة (قد يستغرق 5-10 دقائق)

### **بالتجزئة (موصى به للأنظمة الكبيرة):**
استخدم كل phase على حدة:
```
"Implement Phase 1: Admission & Application from the Student Journey System Prompt"
"Implement Phase 2: Acceptance & Account Creation"
... وهكذا
```

---

## 📝 **ملاحظات:**

1. هذا prompt **شامل جداً** (8 مراحل)
2. قد يحتاج **تنفيذ على دفعات**
3. يمكنك **التركيز على مراحل معينة** حسب الأولوية
4. **مُحسّن للعربية** مع دعم الإنجليزية

---

**🎉 جاهز للاستخدام مع Cursor AI!**


