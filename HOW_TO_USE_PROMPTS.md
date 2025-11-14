# 🚀 دليل استخدام Prompts لإنشاء Landing Page

---

## 📁 **الملفات المتوفرة:**

لديك الآن **3 ملفات** جاهزة للاستخدام:

| الملف | الوصف | الحجم | اللغة | الاستخدام |
|------|------|------|-------|----------|
| `LANDING_PAGE_PROMPT.md` | Prompt شامل مفصّل | طويل | إنجليزي | للحصول على أقصى تفاصيل |
| `COPY_PASTE_PROMPT.txt` | نسخة مختصرة | متوسط | إنجليزي | سريع وفعال |
| `PROMPT_ARABIC_VERSION.txt` | نسخة عربية | متوسط | عربي | للراحة بالعربية |

---

## 🎯 **أيّ ملف تستخدم؟**

### **✅ استخدم `LANDING_PAGE_PROMPT.md` إذا:**
- تريد **تفاصيل دقيقة جداً**
- تريد **أمثلة وشروحات**
- تريد **مرجع كامل** للتصميم
- هذه أول مرة تطلب landing page من AI

**الوقت المتوقع:** 3-5 دقائق للقراءة + 2-3 دقائق للتنفيذ

---

### **⚡ استخدم `COPY_PASTE_PROMPT.txt` إذا:**
- تريد **نتيجة سريعة**
- تثق في قدرة Cursor AI
- لا تحتاج شروحات مطولة
- تريد البدء فوراً

**الوقت المتوقع:** 30 ثانية للنسخ + 2-3 دقائق للتنفيذ

---

### **🇸🇦 استخدم `PROMPT_ARABIC_VERSION.txt` إذا:**
- تفضل **القراءة بالعربية**
- تريد **فهم المطلوب بوضوح**
- تريد **مشاركته مع فريقك العربي**

**ملاحظة:** Cursor AI يفهم العربية لكن الإنجليزية أفضل قليلاً

---

## 📋 **خطوات الاستخدام:**

### **الطريقة 1️⃣: Cursor Composer (موصى به)** ⭐

```bash
الخطوات:
1. افتح Cursor AI
2. اضغط Ctrl + Shift + K (أو Cmd + Shift + K على Mac)
3. افتح أحد ملفات الـ Prompt
4. انسخ المحتوى كاملاً (Ctrl + A ثم Ctrl + C)
5. الصق في Cursor Composer
6. اضغط Enter
7. انتظر 2-3 دقائق
8. ✅ تم! ستحصل على ملف welcome.blade.php كامل
```

**المزايا:**
- ✅ ينشئ الملف تلقائياً
- ✅ يضيف التعليقات
- ✅ يعالج الأخطاء تلقائياً
- ✅ يمكنك طلب تعديلات مباشرة

---

### **الطريقة 2️⃣: Cursor Chat**

```bash
الخطوات:
1. افتح Cursor Chat (أيقونة الدردشة)
2. انسخ الـ Prompt والصقه
3. اضغط Enter
4. سيرسل لك الكود جزء جزء
5. انسخه ولصقه في welcome.blade.php
```

**المزايا:**
- ✅ تفاعل مباشر
- ✅ يمكنك طرح الأسئلة
- ✅ تعديلات فورية

**العيوب:**
- ⚠️ قد يرسل الكود على دفعات
- ⚠️ تحتاج نسخ يدوي

---

### **الطريقة 3️⃣: Cmd + K (سريعة)**

```bash
الخطوات:
1. افتح ملف resources/views/welcome.blade.php
2. حدد كل المحتوى (Ctrl + A)
3. اضغط Ctrl + K (أو Cmd + K)
4. الصق الـ Prompt المختصر
5. اضغط Enter
6. ✅ سيستبدل المحتوى بالكود الجديد
```

**المزايا:**
- ⚡ أسرع طريقة
- ✅ يستبدل مباشرة

**العيوب:**
- ⚠️ قد لا يعطي نفس التفاصيل
- ⚠️ أفضل للتعديلات الصغيرة

---

## 🎨 **بعد الحصول على الكود:**

### **1. تثبيت الخطوط:**

أضف في `resources/views/layouts/app.blade.php` (في قسم `<head>`):

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
```

---

### **2. إضافة Alpine.js:**

أضف قبل `</body>`:

```html
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

---

### **3. تخصيص الخطوط في Tailwind:**

في `tailwind.config.js`:

```javascript
module.exports = {
  theme: {
    extend: {
      fontFamily: {
        'arabic': ['Cairo', 'Tajawal', 'sans-serif'],
      },
    },
  },
}
```

---

### **4. استبدال الصور:**

الكود سيستخدم صور placeholder من Unsplash. استبدل:

```html
<!-- من: -->
<img src="https://source.unsplash.com/800x600/?university" alt="...">

<!-- إلى: -->
<img src="{{ asset('images/hero-bg.jpg') }}" alt="...">
```

---

### **5. ربط الأزرار:**

الأزرار حالياً تشير إلى `#`. استبدل:

```html
<!-- من: -->
<a href="#" class="...">قدّم الآن</a>

<!-- إلى: -->
<a href="{{ route('applicant.create') }}" class="...">قدّم الآن</a>
```

---

## 🔧 **تخصيصات إضافية:**

### **تغيير الألوان:**

إذا أردت ألوان مختلفة، اطلب من Cursor:

```
"Change the color scheme from blue to:
- Primary: #047857 (Green)
- Secondary: #ea580c (Orange)
- Accent: #fbbf24 (Yellow)"
```

---

### **إضافة قسم جديد:**

```
"Add a new section after the programs section:
Title: شركاؤنا (Our Partners)
Content: Grid of 6 partner company logos with hover effects"
```

---

### **تعديل المحتوى:**

```
"Change all program names to:
- هندسة البرمجيات
- الأمن السيبراني
- الذكاء الاصطناعي
- تحليل البيانات
- هندسة الشبكات
- أنظمة المعلومات"
```

---

## 🐛 **حل المشاكل الشائعة:**

### **المشكلة 1: الخط لا يظهر بالعربية**
**الحل:**
```bash
# تأكد من إضافة Google Fonts في <head>
# تأكد من استخدام font-arabic في Tailwind classes
```

---

### **المشكلة 2: الاتجاه ليس RTL**
**الحل:**
```html
<!-- أضف في <html> tag -->
<html dir="rtl" lang="ar">
```

---

### **المشكلة 3: الحركات لا تعمل**
**الحل:**
```bash
# تأكد من تحميل Alpine.js
# افتح Console في المتصفح وتأكد من عدم وجود أخطاء JavaScript
```

---

### **المشكلة 4: Tailwind classes لا تعمل**
**الحل:**
```bash
# قم بتشغيل:
npm run dev
# أو
npm run build
```

---

### **المشكلة 5: الصور لا تظهر**
**الحل:**
```bash
# تأكد من وجود الصور في public/images/
# أو استخدم placeholder URLs مؤقتاً
```

---

## 🎯 **Prompts سريعة للتحسين:**

بعد الحصول على الصفحة، يمكنك طلب:

### **1. تحسين الأداء:**
```
"Optimize the landing page for performance:
- Lazy load images
- Minimize animations
- Add loading skeleton"
```

### **2. إضافة Dark Mode:**
```
"Add dark mode toggle to the landing page with smooth transition"
```

### **3. تحسين SEO:**
```
"Add proper meta tags, Open Graph tags, and structured data for SEO"
```

### **4. إضافة رسوم متحركة:**
```
"Add more sophisticated animations:
- Parallax scrolling
- Scroll-triggered animations
- Animated gradient backgrounds"
```

### **5. نسخة إنجليزية:**
```
"Create an English version of this landing page (LTR layout)"
```

---

## ✅ **Checklist النهائي:**

قبل النشر، تأكد من:

- [ ] جميع الخطوط تعمل ✓
- [ ] الاتجاه RTL صحيح ✓
- [ ] الصور محملة ✓
- [ ] الروابط تعمل ✓
- [ ] الحركات سلسة ✓
- [ ] متجاوب على الموبايل ✓
- [ ] متجاوب على التابلت ✓
- [ ] يعمل على جميع المتصفحات ✓
- [ ] سرعة التحميل جيدة ✓
- [ ] لا توجد أخطاء في Console ✓

---

## 📞 **إذا واجهت مشكلة:**

### **خيار 1: اسأل Cursor مباشرة**
```
"I'm getting this error: [paste error]
How do I fix it?"
```

### **خيار 2: تعديل الـ Prompt**
- أضف تفاصيل أكثر
- حدد ما تريده بوضوح
- أرفق أمثلة

### **خيار 3: جرّب Prompt آخر**
- جرّب النسخة المختصرة
- أو النسخة الطويلة
- قسّم الطلب لأجزاء صغيرة

---

## 🎉 **نتيجة نهائية متوقعة:**

بعد اتباع الخطوات، ستحصل على:

✅ صفحة هبوط **احترافية**  
✅ تصميم **عصري وجميل**  
✅ محتوى **بالعربية**  
✅ متجاوب **100%**  
✅ حركات **سلسة**  
✅ أداء **ممتاز**  
✅ جاهز **للنشر**  

**الوقت الكلي:** 5-10 دقائق فقط! ⚡

---

## 🚀 **ابدأ الآن!**

1. اختر الـ Prompt المناسب
2. افتح Cursor AI
3. انسخ والصق
4. انتظر النتيجة
5. استمتع بصفحة هبوط رائعة! 🎨

---

**بالتوفيق! 🌟**

إذا كان لديك أي سؤال، اطلب من Cursor مباشرة أو ارجع لهذا الدليل.

