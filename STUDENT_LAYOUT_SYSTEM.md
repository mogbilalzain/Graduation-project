# نظام Layout الموحد لبوابة الطالب

## 📋 نظرة عامة

تم إنشاء **Layout موحد** لجميع صفحات بوابة الطالب بنفس التصميم الموجود في صفحة Dashboard (`/student/dashboard`).

---

## 🎯 الهدف

ضمان **تناسق التصميم** في جميع صفحات الطالب من خلال:
- Navigation Bar موحد
- Sidebar موحد مع Active States
- نفس الألوان والخطوط
- تجربة مستخدم متسقة

---

## 📁 الملفات الرئيسية

### 1. Layout الأساسي
```
resources/views/layouts/student.blade.php
```

**المحتويات:**
- `<head>` مع Vite و Cairo Font
- Top Navigation Bar
- Sidebar
- Main Content Area (`@yield('content')`)
- Stack للـ Styles والـ Scripts

### 2. الصفحات التي تستخدم الـ Layout

#### صفحة الملف الشخصي (Show)
```
resources/views/student/profile/show.blade.php
```

#### صفحة تحرير الملف الشخصي
```
resources/views/student/profile/edit.blade.php
```

---

## 🎨 مكونات الـ Layout

### 1. Top Navigation Bar

```html
<nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
```

**المحتويات:**
- Logo وعنوان الجامعة (جامعة النجم الثاقبة)
- Language Switcher Button
- Notifications Button (مع Badge حمراء)
- User Profile (الاسم + الصورة الرمزية)
- Logout Button

**المميزات:**
- Sticky positioning (يظل ثابتًا في الأعلى عند التمرير)
- RTL Support
- Responsive Design

### 2. Sidebar Navigation

```html
<aside class="w-64 bg-white border-l border-gray-200 min-h-screen">
```

**الروابط:**
1. ✅ **الصفحة الرئيسية** - `student.dashboard`
2. 👤 **الملف الشخصي** - `student.profile.show`
3. 📝 **تسجيل المقررات** - `student.registration.index`
4. 📅 **الجدول الدراسي** - `student.schedule.index`
5. 📊 **الدرجات والتقدم** - `student.grades.index`
6. 📚 **المكتبة الإلكترونية** (قريبًا)
7. 💬 **التواصل مع الإدارة** (قريبًا)
8. ⚙️ **الإعدادات** (قريبًا)

**Active State:**
```php
{{ request()->routeIs('student.profile.*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-50' }}
```

### 3. Main Content Area

```html
<main class="flex-1 p-6">
    @yield('content')
</main>
```

---

## 📝 كيفية استخدام الـ Layout

### الطريقة الصحيحة

```blade
@extends('layouts.student')

@section('title', 'عنوان الصفحة')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">العنوان الرئيسي</h1>
        <p class="text-sm text-gray-600 mt-1">وصف الصفحة</p>
    </div>

    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="mb-6 rounded-lg bg-green-50 p-4 border border-green-200">
            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Page Content -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <!-- محتوى الصفحة هنا -->
    </div>
@endsection
```

### إضافة Styles خاصة

```blade
@push('styles')
<style>
    /* Custom styles */
</style>
@endpush
```

### إضافة Scripts خاصة

```blade
@push('scripts')
<script>
    // Custom JavaScript
</script>
@endpush
```

---

## 🎨 دليل التصميم

### الألوان الأساسية

| العنصر | اللون | Tailwind Class |
|--------|-------|----------------|
| Primary | أزرق | `blue-600` |
| Success | أخضر | `green-50`, `green-200`, `green-800` |
| Error | أحمر | `red-50`, `red-200`, `red-800` |
| Background | رمادي فاتح | `gray-50` |
| Text | رمادي داكن | `gray-900` |
| Secondary Text | رمادي متوسط | `gray-600` |

### الخطوط

```css
font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
```

### المسافات

- **Page Padding**: `p-6`
- **Section Spacing**: `mb-6` أو `space-y-6`
- **Card Padding**: `p-6` أو `p-8`

### الظلال

- **Card Shadow**: `shadow-md`
- **Large Card Shadow**: `shadow-lg`
- **Extra Large Shadow**: `shadow-2xl`

### الحواف المدورة

- **Cards**: `rounded-xl` أو `rounded-2xl`
- **Buttons**: `rounded-lg`
- **Small Elements**: `rounded-lg`

---

## 📊 بنية الصفحة القياسية

```
┌─────────────────────────────────────────────────┐
│         Top Navigation Bar (Sticky)              │
│  Logo | Language | Notifications | User | Logout │
├──────────┬──────────────────────────────────────┤
│          │                                       │
│ Sidebar  │        Main Content                  │
│          │  ┌─────────────────────────────┐    │
│  - Home  │  │  Header (Title + Desc)       │    │
│  - Prof  │  ├─────────────────────────────┤    │
│  - Reg   │  │  Messages (Success/Error)    │    │
│  - Sched │  ├─────────────────────────────┤    │
│  - Grade │  │                              │    │
│  - ...   │  │  Page Content                │    │
│          │  │                              │    │
│          │  └─────────────────────────────┘    │
└──────────┴──────────────────────────────────────┘
```

---

## ✅ الصفحات المحدثة

### تم التحديث ✅
- [x] `student/profile/show.blade.php`
- [x] `student/profile/edit.blade.php`

### قيد الانتظار ⏳
- [ ] جميع صفحات `student/registration/*`
- [ ] جميع صفحات `student/schedule/*`
- [ ] جميع صفحات `student/grades/*`
- [ ] جميع صفحات `student/graduation/*`

---

## 🔧 الصيانة

### إضافة رابط جديد للـ Sidebar

قم بتعديل `resources/views/layouts/student.blade.php`:

```html
<a href="{{ route('student.new-feature.index') }}" 
   class="flex items-center px-4 py-3 text-sm font-medium 
          {{ request()->routeIs('student.new-feature.*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-50' }} 
          rounded-lg">
    <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <!-- أيقونة SVG هنا -->
    </svg>
    اسم الميزة الجديدة
</a>
```

### تحديث User Info في الـ Navigation

يتم جلبها تلقائيًا من:
```php
{{ Auth::user()->name }}
{{ mb_substr(Auth::user()->name, 0, 1) }}
```

---

## 🎯 أفضل الممارسات

### 1. التناسق
✅ استخدم نفس الـ spacing والـ colors في جميع الصفحات
✅ احتفظ بنفس بنية الـ Header في كل صفحة
✅ استخدم نفس أسلوب رسائل Success/Error

### 2. الوضوح
✅ عنوان واضح لكل صفحة
✅ وصف مختصر تحت العنوان
✅ Breadcrumbs إذا لزم الأمر

### 3. Accessibility
✅ استخدم `alt` text للصور
✅ استخدم `aria-labels` للأزرار
✅ تأكد من keyboard navigation

### 4. Performance
✅ استخدم `@push` للـ scripts بدلاً من inline
✅ قلل من استخدام الـ inline styles
✅ استخدم Tailwind classes بدلاً من custom CSS

---

## 📱 Responsive Design

### Breakpoints

| Screen | Size | Tailwind |
|--------|------|----------|
| Small | < 640px | `sm:` |
| Medium | < 768px | `md:` |
| Large | < 1024px | `lg:` |
| XL | < 1280px | `xl:` |
| 2XL | ≥ 1280px | `2xl:` |

### الـ Sidebar على الشاشات الصغيرة

حاليًا: الـ Sidebar ثابت (64 عرض)
مستقبلاً: سيتم إضافة toggle للـ sidebar على الشاشات الصغيرة

---

## 🚀 التوسع المستقبلي

### 1. Mobile Menu
إضافة hamburger menu للشاشات الصغيرة

### 2. Dark Mode
إضافة دعم الوضع الداكن

### 3. Notifications Dropdown
جعل زر الإشعارات يفتح dropdown بالإشعارات الفعلية

### 4. User Dropdown
إضافة dropdown للمستخدم مع روابط سريعة

### 5. Breadcrumbs
إضافة breadcrumbs للتنقل الأفضل

---

## 📞 الدعم

إذا واجهت أي مشاكل أو كان لديك اقتراحات، يمكنك:
1. إضافة issue في repository
2. التواصل مع فريق التطوير
3. مراجعة الوثائق الأخرى في المشروع

---

**تم التوثيق بتاريخ:** نوفمبر 2024  
**الإصدار:** 1.0  
**الحالة:** ✅ Active

