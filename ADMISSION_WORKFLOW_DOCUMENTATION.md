# نظام سير عمل القبول - Admission Workflow System

## نظرة عامة | Overview

هذا المستند يشرح تدفق العمل (Workflow) الكامل لعملية القبول في النظام، بدءاً من تقديم الطالب للاستمارة وانتهاءً بإنشاء حسابه الجامعي.

This document explains the complete workflow for the admission process in the system, from the student submitting the application form to creating their university account.

---

## 📋 مراحل سير العمل | Workflow Stages

### المرحلة 1: تقديم الطلب | Stage 1: Application Submission

**الرابط:** `http://localhost:8000/form/{formTemplate}`

عندما يقوم الطالب بتعبئة الاستمارة وإرسالها:

1. يتم حفظ بيانات الطالب في جدول `applicants` بحالة `pending`
2. يتم رفع المستندات المطلوبة (الشهادة، الهوية، الصورة الشخصية)
3. يتم إرسال بريد تأكيد للطالب على بريده الشخصي

```
Status: pending → بانتظار المراجعة
```

### المرحلة 2: مراجعة الأدمن | Stage 2: Admin Review

**الرابط:** `http://localhost:8000/admin/applicants`

الأدمن يمكنه:
- عرض جميع الطلبات المقدمة
- تصفية الطلبات حسب الحالة/البرنامج/الاستمارة
- مراجعة تفاصيل كل طلب
- تنفيذ أحد الإجراءات التالية:

| الإجراء | الوصف |
|---------|-------|
| **وضع تحت المراجعة** | تحويل الطلب لحالة المراجعة |
| **الموافقة (Approve)** | قبول الطلب وإنشاء حساب |
| **الرفض (Reject)** | رفض الطلب مع ذكر السبب |
| **قائمة الانتظار** | وضع الطلب في قائمة الانتظار |

### المرحلة 3: الموافقة على الطلب | Stage 3: Application Approval

عند ضغط الأدمن على **"الموافقة على الطلب"**، يحدث التالي:

#### 1. توليد البريد الجامعي
```
Format: s.{firstname}.{lastname}.{id}@alnasr.edu
Example: s.ahmed.mohammed.123@alnasr.edu
```

- يتم تحويل الأسماء العربية إلى حروف لاتينية
- إذا كان البريد موجوداً، يتم إضافة رقم تسلسلي

#### 2. توليد كلمة مرور مؤقتة
```
Length: 12 characters
Includes: Uppercase, Lowercase, Numbers, Special Characters
Example: Kj9#mNp2@xLq
```

#### 3. إنشاء حساب المستخدم (User)
- يتم إنشاء سجل في جدول `users`
- البريد الإلكتروني = البريد الجامعي المُولّد
- `must_change_password = true`
- يتم تعيين صلاحية `student`

#### 4. إنشاء سجل الطالب (Student)
- يتم إنشاء سجل في جدول `students`
- توليد رقم جامعي بالصيغة: `YYYYPPSSSS`
  - `YYYY` = السنة
  - `PP` = كود البرنامج
  - `SSSS` = التسلسل
- الحالة الأكاديمية: `good_standing`

#### 5. تحديث بيانات المتقدم
```php
$applicant->update([
    'status' => 'accepted',
    'user_id' => $user->id,
    'student_id' => $student->id,
    'university_email' => $universityEmail,
    'reviewed_by' => $reviewer->id,
    'reviewed_at' => now(),
]);
```

#### 6. إرسال البريد الإلكتروني
يتم إرسال بريد للطالب على **بريده الشخصي** (الذي أدخله في الاستمارة) يحتوي على:
- البريد الجامعي الجديد
- كلمة المرور المؤقتة
- رابط تسجيل الدخول
- تعليمات تغيير كلمة المرور

### المرحلة 4: الرفض | Stage 4: Rejection

عند رفض الطلب:
1. يتم تحديث الحالة إلى `rejected`
2. يتم إرسال بريد للطالب يحتوي على سبب الرفض
3. لا يتم إنشاء أي حساب

---

## 🗄️ هيكل قاعدة البيانات | Database Schema

### جدول المتقدمين (applicants)

| العمود | النوع | الوصف |
|--------|------|-------|
| `id` | bigint | المعرف الأساسي |
| `form_template_id` | foreignId | الاستمارة المستخدمة |
| `user_id` | foreignId (nullable) | الحساب المُنشأ (بعد الموافقة) |
| `student_id` | foreignId (nullable) | سجل الطالب (بعد الموافقة) |
| `first_name` | string | الاسم الأول |
| `last_name` | string | الاسم الأخير |
| `email` | string | البريد الشخصي |
| `university_email` | string (nullable) | البريد الجامعي المُولّد |
| `status` | enum | pending, under_review, accepted, rejected, waitlisted |
| `reviewed_by` | foreignId | المراجع |
| `reviewed_at` | timestamp | وقت المراجعة |
| ... | ... | باقي البيانات الشخصية والأكاديمية |

### جدول المستخدمين (users)

| العمود | النوع | الوصف |
|--------|------|-------|
| `email` | string | البريد الجامعي (للدخول) |
| `password` | string | كلمة المرور (مشفرة) |
| `must_change_password` | boolean | يجب تغيير كلمة المرور |

---

## 🔌 API Endpoints

### Public Routes

| Method | URL | الوصف |
|--------|-----|-------|
| GET | `/form/{slug}` | عرض استمارة التقديم |
| POST | `/form/{slug}` | إرسال الاستمارة |
| GET | `/form/{slug}/thanks/{id?}` | صفحة الشكر |

### Admin Routes (تتطلب صلاحية admin/staff)

| Method | URL | الوصف |
|--------|-----|-------|
| GET | `/admin/applicants` | عرض جميع الطلبات |
| GET | `/admin/applicants/{id}` | عرض تفاصيل طلب |
| POST | `/admin/applicants/{id}/approve` | الموافقة على طلب |
| POST | `/admin/applicants/{id}/reject` | رفض طلب |
| POST | `/admin/applicants/{id}/under-review` | وضع تحت المراجعة |
| POST | `/admin/applicants/{id}/waitlist` | وضع في قائمة الانتظار |

---

## 📧 قوالب البريد الإلكتروني | Email Templates

### بريد الموافقة (application-approved)
**الموقع:** `resources/views/emails/application-approved.blade.php`

يحتوي على:
- تهنئة بالقبول
- البريد الجامعي الجديد
- كلمة المرور المؤقتة
- رابط تسجيل الدخول
- تعليمات الأمان
- الخطوات التالية

### بريد الرفض (application-rejected)
**الموقع:** `resources/views/emails/application-rejected.blade.php`

يحتوي على:
- إشعار بالرفض
- سبب الرفض
- اقتراحات للمستقبل

---

## 🔐 ملاحظات أمنية | Security Notes

### 1. تشفير كلمة المرور
```php
// كلمة المرور تُخزن مشفرة باستخدام bcrypt
$user->password = Hash::make($plainPassword);
```

### 2. صلاحيات الأدمن
```php
// المسارات محمية بـ middleware
Route::middleware(['auth', 'role:admin|staff'])
```

### 3. منع التكرار
```php
// التحقق من عدم وجود حساب مسبق
if ($applicant->hasAccountCreated()) {
    throw new \Exception('هذا الطلب تمت الموافقة عليه مسبقاً');
}
```

### 4. المعاملات (Transactions)
```php
// جميع العمليات تتم داخل transaction
DB::beginTransaction();
try {
    // ... operations
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack();
    throw $e;
}
```

### 5. Rate Limiting
```php
// تسجيل الدخول محمي بـ throttle
Route::post('/login')->middleware('throttle:5,1');
```

### 6. إجبار تغيير كلمة المرور
```php
// الطالب لا يمكنه استخدام النظام حتى يغير كلمة المرور
$user->must_change_password = true;
```

---

## 🛠️ الخدمات (Services)

### ApplicantReviewService
**الموقع:** `app/Services/ApplicantReviewService.php`

المسؤول عن:
- عملية الموافقة الكاملة
- عملية الرفض
- إحصائيات الطلبات

### UniversityEmailService
**الموقع:** `app/Services/UniversityEmailService.php`

المسؤول عن:
- توليد بريد جامعي فريد
- تحويل الأسماء العربية للاتينية
- التأكد من عدم التكرار

### TemporaryPasswordService
**الموقع:** `app/Services/TemporaryPasswordService.php`

المسؤول عن:
- توليد كلمات مرور آمنة
- إدارة حالة تغيير كلمة المرور

---

## 📱 واجهة المستخدم | User Interface

### لوحة مراجعة الطلبات
- إحصائيات سريعة (جديدة، تحت المراجعة، مقبولة، مرفوضة)
- فلترة متقدمة (الحالة، البرنامج، الاستمارة)
- جدول الطلبات مع pagination
- أزرار الإجراءات

### صفحة تفاصيل الطلب
- المعلومات الشخصية
- المعلومات الأكاديمية
- البيان الشخصي
- المستندات المرفقة
- **بيانات الحساب المُنشأ** (للطلبات المقبولة)
- سجل المراجعة

---

## 🧪 اختبار النظام | Testing

### سيناريو اختبار كامل:

1. **تقديم طلب:**
   ```
   GET http://localhost:8000/form/formTemplate
   ```
   - تعبئة جميع الحقول
   - رفع المستندات
   - إرسال الطلب

2. **مراجعة الطلب:**
   ```
   GET http://localhost:8000/admin/applicants
   ```
   - تسجيل دخول كأدمن
   - فتح تفاصيل الطلب

3. **الموافقة:**
   ```
   POST http://localhost:8000/admin/applicants/{id}/approve
   ```
   - التحقق من إنشاء الحساب
   - التحقق من إرسال البريد

4. **تسجيل دخول الطالب:**
   ```
   GET http://localhost:8000/student/login
   ```
   - استخدام البريد الجامعي وكلمة المرور المؤقتة
   - تغيير كلمة المرور

---

## 📝 ملاحظات التنفيذ | Implementation Notes

1. **الفرق بين pending و submitted:**
   - `pending`: الحالة الافتراضية عند الإرسال
   - `submitted`: حالة بديلة (متوافقة مع الكود القديم)

2. **البريد الجامعي الفريد:**
   - يتم التحقق من عدم وجود البريد في جدول users
   - إذا وجد تكرار، يتم إضافة رقم تسلسلي

3. **إرسال البريد:**
   - البريد يُرسل للبريد **الشخصي** للطالب
   - يحتوي على البريد **الجامعي** الجديد للدخول

---

## 🔧 التخصيص | Customization

### تغيير دومين البريد الجامعي:
```php
// في UniversityEmailService.php
protected string $domain = 'alnasr.edu';
```

### تغيير صيغة البريد:
```php
// في UniversityEmailService::generate()
$baseEmail = 's.' . $firstName . '.' . $lastName;
```

### تغيير طول كلمة المرور:
```php
// في TemporaryPasswordService::generate()
public function generate(int $length = 12): string
```

---

**تم التحديث:** 12 ديسمبر 2025
