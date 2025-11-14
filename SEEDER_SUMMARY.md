# ملخص Seeders النظام

## 📊 نظرة عامة

تم إنشاء ثلاثة seeders رئيسية لإضافة بيانات تجريبية للنظام:

### 1. **StaffAndAdminSeeder** - الموظفون والإداريون
- **3 مسؤولين** (Admins)
- **2 مسجلي قبول** (Registrars)  
- **11 عضو هيئة تدريس** (Faculty)
- **4 أقسام أكاديمية** (Departments)

### 2. **TwentyStudentSeeder** - الطلاب
- **20 طالب** مع بيانات كاملة

### 3. **RoleAndPermissionSeeder** - الأدوار والصلاحيات
- جميع الأدوار والصلاحيات المطلوبة

---

## 🚀 تشغيل جميع الـ Seeders

### الطريقة الأولى: تشغيل كل seeder منفرداً
```bash
php artisan db:seed --class=RoleAndPermissionSeeder
php artisan db:seed --class=StaffAndAdminSeeder
php artisan db:seed --class=TwentyStudentSeeder
```

### الطريقة الثانية: إعادة تعيين قاعدة البيانات وتشغيل الكل
```bash
php artisan migrate:fresh --seed
```

---

## 👥 بيانات الدخول

### المسؤولون (Admins)
| البريد الإلكتروني | كلمة المرور |
|-------------------|-------------|
| admin@alnasr.edu | Admin@123 |
| fatima.admin@alnasr.edu | Admin@123 |
| omar.admin@alnasr.edu | Admin@123 |

**رابط الدخول:** `/staff/login`  
**لوحة التحكم:** `/admin/dashboard`

---

### مسجلو القبول (Registrars)
| البريد الإلكتروني | كلمة المرور |
|-------------------|-------------|
| registrar@alnasr.edu | Registrar@123 |
| sara.registrar@alnasr.edu | Registrar@123 |

**رابط الدخول:** `/staff/login`  
**لوحة التحكم:** `/registrar/dashboard`

---

### أعضاء هيئة التدريس (Faculty) - عينة
| البريد الإلكتروني | كلمة المرور | القسم |
|-------------------|-------------|--------|
| khalid.faculty@alnasr.edu | Faculty@123 | علوم الحاسب |
| noura.faculty@alnasr.edu | Faculty@123 | علوم الحاسب |
| yasser.faculty@alnasr.edu | Faculty@123 | الهندسة |
| tariq.faculty@alnasr.edu | Faculty@123 | إدارة الأعمال |
| hassan.faculty@alnasr.edu | Faculty@123 | الرياضيات |

**رابط الدخول:** `/staff/login`  
**لوحة التحكم:** `/instructor/dashboard`

*جميع أعضاء هيئة التدريس (11 عضو) يستخدمون نفس كلمة المرور: `Faculty@123`*

---

### الطلاب (Students) - عينة
| البريد الإلكتروني | كلمة المرور | الرقم الجامعي |
|-------------------|-------------|---------------|
| ahmed.osman01@students.test | Student@123 | 20250001 |
| fatima.khalid02@students.test | Student@123 | 20250002 |
| hassan.abdalla03@students.test | Student@123 | 20250003 |

**رابط الدخول:** `/student/login`  
**لوحة التحكم:** `/student/dashboard`

*جميع الطلاب (20 طالب) يستخدمون نفس كلمة المرور: `Student@123`*

---

## 📁 الأقسام الأكاديمية

| الرمز | الاسم | الوصف |
|------|-------|-------|
| CS | علوم الحاسب | قسم علوم الحاسب والبرمجة |
| ENG | الهندسة | قسم الهندسة |
| BUS | إدارة الأعمال | قسم إدارة الأعمال |
| MATH | الرياضيات | قسم الرياضيات |

---

## 📈 الإحصائيات

### توزيع المستخدمين
- **المسؤولون:** 3 مستخدمين
- **المسجلون:** 2 مستخدمين
- **أعضاء هيئة التدريس:** 11 عضو
- **الطلاب:** 20 طالب
- **المجموع الكلي:** 36 مستخدم

### توزيع أعضاء هيئة التدريس حسب الرتبة
- **أستاذ (Professor):** 3 أعضاء (27%)
- **أستاذ مشارك (Associate Professor):** 4 أعضاء (36%)
- **أستاذ مساعد (Assistant Professor):** 2 أعضاء (18%)
- **محاضر (Instructor):** 2 أعضاء (18%)

### توزيع أعضاء هيئة التدريس حسب القسم
- **علوم الحاسب:** 4 أعضاء
- **الهندسة:** 3 أعضاء
- **إدارة الأعمال:** 2 أعضاء
- **الرياضيات:** 2 أعضاء

---

## 🔍 التحقق من البيانات

### عرض جميع المستخدمين حسب الدور
```bash
php artisan tinker
```

```php
// عرض المسؤولين
User::role('admin')->get(['name', 'email']);

// عرض المسجلين
User::role('registrar')->get(['name', 'email']);

// عرض أعضاء هيئة التدريس
User::role('faculty')->with('faculty.department')->get();

// عرض الطلاب
User::role('student')->with('student.program')->get();
```

### عرض الأقسام
```php
Department::all(['code', 'name']);
```

### عرض أعضاء هيئة التدريس مع أقسامهم
```php
Faculty::with('user', 'department')->get();
```

---

## 📝 ملاحظات مهمة

1. **الأمان:** 
   - هذه البيانات للتطوير والاختبار فقط
   - لا تستخدم كلمات مرور بسيطة في بيئة الإنتاج
   - قم بتغيير جميع كلمات المرور قبل النشر

2. **التكامل:**
   - يجب تشغيل `RoleAndPermissionSeeder` أولاً
   - الـ seeders تستخدم `firstOrCreate` لتجنب التكرار
   - يمكن تشغيل الـ seeders عدة مرات بأمان

3. **التخصيص:**
   - يمكن تعديل البيانات في ملفات الـ seeders
   - يمكن إضافة المزيد من المستخدمين حسب الحاجة
   - البيانات باللغة العربية لتسهيل الاختبار

---

## 📚 الملفات ذات الصلة

- `database/seeders/StaffAndAdminSeeder.php` - Seeder الموظفين
- `database/seeders/TwentyStudentSeeder.php` - Seeder الطلاب
- `database/seeders/RoleAndPermissionSeeder.php` - Seeder الأدوار
- `database/seeders/STAFF_SEEDER_README.md` - توثيق تفصيلي
- `STAFF_CREDENTIALS.md` - بيانات الدخول المختصرة

---

## 🎯 الاختبار السريع

### 1. تسجيل دخول كمسؤول
```
URL: http://your-domain/staff/login
Email: admin@alnasr.edu
Password: Admin@123
```

### 2. تسجيل دخول كطالب
```
URL: http://your-domain/student/login
Email: ahmed.osman01@students.test
Password: Student@123
```

### 3. تسجيل دخول كعضو هيئة تدريس
```
URL: http://your-domain/staff/login
Email: khalid.faculty@alnasr.edu
Password: Faculty@123
```

---

**آخر تحديث:** نوفمبر 2024  
**الإصدار:** 1.0

