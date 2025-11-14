# خطة تحويل قاعدة البيانات للتصميم الجديد

## 📋 **المطلوب:**

### 1. إضافة جدول الكليات (Colleges)
```sql
- إنشاء جدول colleges
- ربط departments بـ colleges بدلاً من أن تكون مستقلة
```

### 2. تعديل جدول المستخدمين
```sql
- إضافة national_id
- إضافة name_ar و name_en بدلاً من name
- تغيير user_type إلى ENUM('student', 'admin', 'instructor')
```

### 3. إعادة هيكلة الأقسام والبرامج
```sql
- departments: إضافة college_id
- departments: إضافة name_ar و name_en
- programs: تعديل ليشمل name_ar و name_en
```

### 4. تحويل faculty إلى instructors
```sql
- إعادة تسمية جدول faculty إلى instructors
- إضافة حقول إضافية (academic_rank, office_location, etc.)
```

### 5. تحويل terms إلى semesters
```sql
- إعادة تسمية جدول terms إلى semesters
- تعديل الأعمدة لتتطابق مع التصميم الجديد
```

### 6. إنشاء جدول schedules منفصل
```sql
- إنشاء جدول schedules
- نقل بيانات الجداول من course_sections
```

### 7. إنشاء جدول grades منفصل
```sql
- إنشاء جدول grades
- نقل الدرجات من enrollments
```

## 🔄 **خطوات التنفيذ:**

### المرحلة 1: النسخ الاحتياطي
```bash
php artisan db:backup
mysqldump -u user -p database_name > backup.sql
```

### المرحلة 2: إنشاء Migrations جديدة
- يتم إنشاء migration لكل تغيير
- الحفاظ على البيانات الموجودة

### المرحلة 3: تحديث Models
- تعديل العلاقات في Models
- تحديث الـ fillable و casts

### المرحلة 4: تحديث Controllers
- تعديل الـ Controllers لتتوافق مع الأسماء الجديدة

### المرحلة 5: الاختبار
- اختبار جميع الوظائف
- التأكد من عمل العلاقات

## ⚠️ **ملاحظات مهمة:**

1. **لا تقم بحذف الجداول القديمة** حتى تتأكد من نجاح التحويل
2. **اعمل نسخة احتياطية** قبل البدء
3. **اختبر على بيئة تطوير** أولاً
4. **قم بتحديث جميع References** في الكود

## 📝 **الكود المطلوب تحديثه:**

### Controllers (15 ملف)
- `DepartmentController` → ربط مع colleges
- `CourseController` → استخدام instructors بدلاً من faculty
- `TermController` → تغيير إلى SemesterController
- وغيرها...

### Models (16 ملف)
- تحديث جميع العلاقات
- تحديث fillable arrays
- إضافة name_ar و name_en attributes

### Views (40+ ملف)
- تحديث أسماء الحقول
- إضافة دعم العربي/الإنجليزي في العرض

## 🚀 **هل تريد المتابعة؟**

اختر:
1. **التحويل الكامل** - أنشئ migrations جديدة (4-6 ساعات)
2. **التحويل التدريجي** - نحول جزء جزء (أسبوع)
3. **الاحتفاظ بالتصميم الحالي** - نكمل مع بعض التعديلات البسيطة

