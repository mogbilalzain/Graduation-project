# إصلاح مشكلة لوحة تحكم الأدمن

## 🐛 المشكلة

```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'courses.name_en' in 'group statement'
```

### السبب:
كان الكود يحاول الوصول إلى أعمدة غير موجودة في جدول `courses`:
- ❌ `name_en` (غير موجود)
- ❌ `name_ar` (غير موجود)
- ❌ `description_en` (غير موجود)
- ❌ `description_ar` (غير موجود)

### البنية الفعلية لجدول courses:
- ✅ `name` (موجود)
- ✅ `code` (موجود)
- ✅ `description` (موجود)
- ✅ `credits` (موجود)
- ✅ `level` (موجود)
- ✅ `is_elective` (موجود)
- ✅ `department_id` (موجود)
- ✅ `is_active` (موجود)

---

## ✅ الحل

تم تحديث دالة `getTopCourses()` في:
```
app/Http/Controllers/Admin/DashboardController.php
```

### التغييرات:

#### قبل الإصلاح:
```php
->groupBy('courses.id', 'courses.name_en', 'courses.name_ar', 'courses.code', 
         'courses.description_en', 'courses.description_ar', 'courses.credits', 
         'courses.department_id', 'courses.is_active', 'courses.created_at', 
         'courses.updated_at', 'courses.deleted_at')
```

#### بعد الإصلاح:
```php
->groupBy('courses.id', 'courses.name', 'courses.code', 
         'courses.description', 'courses.credits', 'courses.level',
         'courses.is_elective', 'courses.department_id', 'courses.is_active', 
         'courses.created_at', 'courses.updated_at', 'courses.deleted_at')
```

---

## 🧪 الاختبار

### 1. تحديث الصفحة:
```
http://localhost:8000/admin/dashboard
```

### 2. التحقق من البيانات:
يجب أن تظهر الآن:
- ✅ إحصائيات اليوم
- ✅ الرسوم البيانية
- ✅ أفضل المقررات (Top Products)
- ✅ جميع الأقسام الأخرى

---

## 📝 ملاحظات

### إذا كانت البيانات فارغة:
قد تحتاج إلى إضافة بيانات تجريبية:

```bash
# إضافة مقررات
php artisan tinker
```

```php
// إنشاء مقرر تجريبي
$dept = App\Models\Department::first();
$course = App\Models\Course::create([
    'name' => 'مقدمة في علوم الحاسب',
    'code' => 'CS101',
    'department_id' => $dept->id,
    'description' => 'مقرر تمهيدي',
    'credits' => 3,
    'level' => '100',
    'is_active' => true,
]);

// إنشاء قسم للمقرر
$term = App\Models\Term::first();
$faculty = App\Models\Faculty::first();
$section = App\Models\CourseSection::create([
    'course_id' => $course->id,
    'term_id' => $term->id,
    'section_number' => '001',
    'instructor_id' => $faculty->id,
    'capacity' => 30,
    'schedule' => 'الأحد والثلاثاء 10:00-11:30',
]);

// إنشاء تسجيلات
$students = App\Models\Student::take(5)->get();
foreach ($students as $student) {
    App\Models\Enrollment::create([
        'student_id' => $student->id,
        'course_section_id' => $section->id,
        'status' => 'registered',
    ]);
}
```

---

## ✅ تم الإصلاح!

الآن يجب أن تعمل لوحة التحكم بشكل صحيح بدون أخطاء. 🎉

---

**تاريخ الإصلاح:** نوفمبر 2024  
**الملف المُعدّل:** `app/Http/Controllers/Admin/DashboardController.php`

