# 📋 دليل صفحات الاستمارة الكامل

## 🎯 موقع صفحات الاستمارة

تم إنشاء **3 صفحات رئيسية** للواجهة العامة في:

```
resources/views/public/
├── application-form.blade.php     ✅ (صفحة الاستمارة الرئيسية)
├── application-closed.blade.php   ✅ (صفحة الإغلاق/غير متاح)
└── application-thanks.blade.php   ✅ (صفحة الشكر بعد الإرسال)
```

---

## 📄 1. صفحة الاستمارة الرئيسية

### الملف:
`resources/views/public/application-form.blade.php`

### الرابط:
```
/form/{slug}
مثال: /form/admission-2025
```

### المحتويات:

#### أ) قسم المعلومات الشخصية 👤
- الاسم الأول ✅
- اسم العائلة ✅
- البريد الإلكتروني ✅
- رقم الهاتف ✅
- تاريخ الميلاد ✅
- الجنس (ذكر/أنثى) ✅
- الجنسية ✅
- العنوان ✅

#### ب) قسم المعلومات الأكاديمية 🎓
- البرنامج المطلوب (Dropdown) ✅
- الفصل الدراسي (Dropdown) ✅
- اسم الثانوية ✅
- المعدل (من 4.00) ✅
- سنة التخرج ✅
- التعليم السابق (اختياري) ✅
- البيان الشخصي (100+ حرف) ✅

#### ج) قسم المستندات 📎
- كشف الدرجات (PDF/JPG/PNG - 5MB) ⚠️ اختياري
- صورة الهوية (PDF/JPG/PNG - 5MB) ⚠️ اختياري
- الصورة الشخصية (JPG/PNG - 2MB) ⚠️ اختياري
- شهادة التخرج (PDF/JPG/PNG - 5MB) ⚠️ اختياري

### المميزات:
- ✅ **Responsive Design** (يعمل على جميع الشاشات)
- ✅ **Validation** شامل
- ✅ **Error Messages** واضحة
- ✅ **File Upload** مع قيود الحجم والنوع
- ✅ **تصميم عصري** بـ Tailwind CSS
- ✅ **Logo** الجامعة في الأعلى
- ✅ **Instructions Box** إذا كانت موجودة

---

## 🚫 2. صفحة الإغلاق/غير متاح

### الملف:
`resources/views/public/application-closed.blade.php`

### متى تظهر؟
يتم عرض هذه الصفحة تلقائياً عندما:
- ❌ الاستمارة **غير مفعلة** (`is_active = false`)
- ⏰ التاريخ **لم يحن بعد** (قبل `start_date`)
- 🔒 التاريخ **انتهى** (بعد `end_date`)
- 📊 **الحد الأقصى** من الطلبات تم الوصول إليه

### المحتويات:
```
├── Logo الجامعة
├── أيقونة تحذير 🟠
├── عنوان الاستمارة
├── Badge الحالة (غير مفعل/قريباً/مغلق/مكتمل)
├── رسالة توضيحية مخصصة حسب الحالة
├── معلومات التواصل 📧📱
└── زر "العودة للصفحة الرئيسية"
```

### الرسائل حسب الحالة:

| الحالة | الرسالة |
|--------|---------|
| **inactive** | "عذراً، هذه الاستمارة غير مفعلة حالياً" |
| **upcoming** | "هذه الاستمارة ستكون متاحة قريباً" + تاريخ البدء |
| **closed** | "عذراً، انتهت فترة التسجيل" + تاريخ الانتهاء |
| **full** | "تم الوصول للحد الأقصى من الطلبات" + الحد الأقصى |

---

## 🎉 3. صفحة الشكر

### الملف:
`resources/views/public/application-thanks.blade.php`

### الرابط:
```
/form/{slug}/thanks/{applicant_id}
مثال: /form/admission-2025/thanks/123
```

### متى تظهر؟
يتم الانتقال إليها تلقائياً بعد إرسال الطلب بنجاح.

### المحتويات:

#### أ) رسالة النجاح ✅
- أيقونة نجاح خضراء ✓
- "تم إرسال طلبك بنجاح! 🎉"
- رسالة شكر

#### ب) معلومات الطلب 📋
```
- رقم الطلب: #123
- الاسم: محمد أحمد
- البريد الإلكتروني: mohamed@email.com
- البرنامج: علوم الحاسب
- الفصل الدراسي: خريف 2025
- تاريخ التقديم: 2025-11-16 01:30
- الحالة: قيد المراجعة 🟡
```

#### ج) الخطوات التالية 📝
1. ✉️ تم إرسال رسالة تأكيد للبريد
2. 👥 سيتم مراجعة الطلب من لجنة القبول
3. 📧 إشعار بالنتيجة عبر البريد
4. 🔑 بيانات الدخول عند القبول

#### د) تنبيه مهم ⚠️
"يرجى التحقق من بريدك الإلكتروني بانتظام"

#### هـ) معلومات التواصل 📞
- البريد الإلكتروني
- رقم الهاتف
- ساعات العمل

#### و) أزرار الإجراءات
- 🏠 **العودة للصفحة الرئيسية**
- 🖨️ **طباعة التفاصيل**

### المميزات:
- ✅ **Print-Friendly** (يمكن طباعتها)
- ✅ **معلومات كاملة** للطلب
- ✅ **تصميم جذاب** ومُطمئن

---

## 🔄 سير العمل الكامل

### 1. المستخدم يفتح الاستمارة:
```
User → /form/admission-2025
  ↓
System يتحقق من isAvailable():
  ✅ is_active = true
  ✅ start_date <= today
  ✅ end_date >= today
  ✅ submissions < max_submissions
  ↓
إذا متاح → application-form.blade.php
إذا غير متاح → application-closed.blade.php
```

### 2. المستخدم يملأ الاستمارة:
```
User → يملأ جميع الحقول المطلوبة (*)
User → يرفع المستندات (اختياري)
User → يضغط "إرسال الطلب"
  ↓
POST /form/admission-2025
  ↓
Validation:
  - جميع الحقول المطلوبة موجودة
  - البريد الإلكتروني فريد (unique)
  - المستندات ضمن الحجم المسموح
  ↓
إذا Validation نجح:
  - إنشاء Applicant جديد
  - رفع المستندات للـ storage
  - إرسال ApplicationSubmittedMail
  - redirect → /form/admission-2025/thanks/123
  
إذا Validation فشل:
  - إعادة التوجيه مع رسائل الخطأ
```

### 3. صفحة الشكر:
```
GET /form/admission-2025/thanks/123
  ↓
عرض معلومات الطلب + الخطوات التالية
  ↓
User يمكنه:
  - طباعة التفاصيل
  - العودة للصفحة الرئيسية
```

---

## 🎨 التصميم

### الألوان المستخدمة:
| العنصر | الألوان |
|--------|---------|
| **Background** | Gradient (gray-50 → blue-50 → purple-50) |
| **Primary Buttons** | Gradient (blue-600 → purple-600) |
| **Success** | Green (green-100, green-600) |
| **Warning** | Orange (orange-100, orange-600) |
| **Info** | Blue (blue-50, blue-600) |
| **Sections** | Blue/Green/Purple borders |

### الأقسام:
- 🔵 **المعلومات الشخصية** - Border Blue
- 🟢 **المعلومات الأكاديمية** - Border Green
- 🟣 **المستندات** - Border Purple

---

## 📱 Responsive Design

### Mobile (< 768px):
- عمود واحد لجميع الحقول
- Logo أصغر
- Padding أقل

### Tablet (768px - 1024px):
- عمودين للحقول
- Layout متوازن

### Desktop (> 1024px):
- max-width: 4xl (896px)
- عمودين للحقول
- Spacing أوسع

---

## 🔒 الأمان والـ Validation

### Server-Side Validation:
```php
- first_name: required|string|max:255
- last_name: required|string|max:255
- email: required|email|unique:applicants,email
- phone: required|string|max:20
- date_of_birth: required|date|before:today
- gender: required|in:male,female,other
- nationality: required|string|max:100
- address: required|string
- program_id: required|exists:programs,id
- term_id: required|exists:terms,id
- high_school_name: required|string|max:255
- high_school_gpa: required|numeric|min:0|max:4
- high_school_graduation_year: required|integer|min:1950|max:2026
- personal_statement: required|string|min:100|max:5000
- transcript: nullable|file|mimes:pdf,jpg,jpeg,png|max:5120
- id_document: nullable|file|mimes:pdf,jpg,jpeg,png|max:5120
- photo: nullable|file|mimes:jpg,jpeg,png|max:2048
- certificate: nullable|file|mimes:pdf,jpg,jpeg,png|max:5120
```

### Client-Side:
- `required` على الحقول الإجبارية
- `type="email"` للبريد
- `type="date"` للتاريخ
- `min/max` للأرقام
- `accept` للملفات
- `minlength` للبيان الشخصي

### CSRF Protection:
```php
@csrf
```

---

## 📂 التخزين

### المستندات:
```
storage/app/public/
├── applicant-documents/
│   ├── transcript_{id}.pdf
│   ├── id_document_{id}.pdf
│   └── certificate_{id}.pdf
└── applicant-photos/
    └── photo_{id}.jpg
```

### تفعيل Storage Link:
```bash
php artisan storage:link
```

---

## 🧪 كيفية الاختبار

### 1. إنشاء استمارة (Admin):
```bash
# سجّل الدخول كـ admin
http://127.0.0.1:8000/admin/form-templates

# اضغط "إنشاء استمارة جديدة"
# املأ:
- title: "استمارة القبول 2025"
- slug: "admission-2025" (أو اتركه فارغ)
- is_active: ✓ true
- start_date: (اختياري)
- end_date: (اختياري)

# احفظ
```

### 2. تفعيل الاستمارة:
```bash
# في قائمة الاستمارات
# اضغط زر "تفعيل" إن كانت معطلة
```

### 3. افتح الاستمارة:
```bash
http://127.0.0.1:8000/form/admission-2025
```

### 4. املأ الاستمارة:
```
- املأ جميع الحقول المطلوبة (*)
- ارفع مستند واحد على الأقل (اختياري)
- اضغط "إرسال الطلب"
```

### 5. تحقق من:
```
✓ صفحة الشكر ظهرت
✓ رقم الطلب موجود
✓ إيميل تأكيد أُرسل (تحقق من logs إن mail driver = log)
✓ السجل في database (applicants table)
```

### 6. اختبر الحالات المختلفة:
```bash
# غير مفعلة
Admin → is_active = false
User → /form/admission-2025
Result: application-closed.blade.php (غير مفعل)

# قريباً
Admin → start_date = tomorrow
Result: application-closed.blade.php (قريباً)

# منتهية
Admin → end_date = yesterday
Result: application-closed.blade.php (مغلق)

# مكتملة
Admin → max_submissions = 5, submissions = 5
Result: application-closed.blade.php (مكتمل)
```

---

## 🐛 استكشاف الأخطاء

### المشكلة: الصفحة لا تظهر
```
الحل:
1. تأكد من وجود المسار: resources/views/public/
2. تأكد من routes في web.php
3. نظّف cache: php artisan view:clear
```

### المشكلة: المستندات لا تُرفع
```
الحل:
1. تأكد من storage link: php artisan storage:link
2. تحقق من permissions: storage/app/public/
3. تحقق من php.ini: upload_max_filesize
```

### المشكلة: البريد لا يُرسل
```
الحل:
1. تحقق من .env: MAIL_*
2. للتطوير: MAIL_MAILER=log
3. تحقق من logs: storage/logs/laravel.log
```

---

## ✅ الخلاصة

تم إنشاء **3 صفحات كاملة** للواجهة العامة:

| الصفحة | الملف | الحالة |
|--------|------|---------|
| **الاستمارة** | application-form.blade.php | ✅ مكتمل 100% |
| **الإغلاق** | application-closed.blade.php | ✅ مكتمل 100% |
| **الشكر** | application-thanks.blade.php | ✅ مكتمل 100% |

### المميزات الرئيسية:
- ✅ تصميم عصري responsive
- ✅ 3 أقسام منظمة (شخصي + أكاديمي + مستندات)
- ✅ Validation شامل
- ✅ رفع مستندات
- ✅ رسائل خطأ واضحة
- ✅ صفحة شكر مفصّلة
- ✅ حالات مختلفة (مفعل/معطل/مغلق/مكتمل)

**النظام جاهز للاستخدام! 🚀**

---

**تاريخ الإنشاء:** 16 نوفمبر 2025  
**الحالة:** ✅ Ready for Production

