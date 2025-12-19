<x-mail::message>
# 🎉 تهانينا! تمت الموافقة على طلبك
# 🎉 Congratulations! Your Application Has Been Approved

---

مرحباً **{{ $applicant->full_name }}**,  
Hello **{{ $applicant->full_name }}**,

يسعدنا إبلاغك أنه تمت الموافقة على طلب التحاقك ببرنامج **{{ $applicant->program->name }}** في جامعة النصر!  
We are pleased to inform you that your application for **{{ $applicant->program->name }}** program at Al-Nasr University has been approved!

---

## 📧 بيانات الدخول للنظام الأكاديمي
## 📧 Academic System Login Credentials

تم إنشاء حساب جامعي لك. يمكنك الآن تسجيل الدخول باستخدام البيانات التالية:  
A university account has been created for you. You can now log in using the following credentials:

<x-mail::panel>
### البريد الجامعي / University Email
**{{ $universityEmail }}**

---

### كلمة المرور المؤقتة / Temporary Password
`{{ $temporaryPassword }}`
</x-mail::panel>

<x-mail::button :url="route('student.login')" color="success">
🔐 تسجيل الدخول الآن / Login Now
</x-mail::button>

---

## ⚠️ تعليمات أمنية مهمة جداً
## ⚠️ Very Important Security Instructions

<x-mail::panel>
**يجب عليك تغيير كلمة المرور المؤقتة فوراً بعد تسجيل الدخول للمرة الأولى!**  
**You must change your temporary password immediately after your first login!**

- 🔒 لن تتمكن من الوصول إلى خدمات الطالب حتى تغيّر كلمة المرور
- 🚫 لا تشارك كلمة المرور أو بريدك الجامعي مع أي شخص
- 💾 احفظ كلمة المرور الجديدة في مكان آمن
- 📧 استخدم بريدك الجامعي للتواصل الرسمي

---

- 🔒 You will not be able to access student services until you change your password
- 🚫 Do not share your password or university email with anyone
- 💾 Keep your new password in a safe place
- 📧 Use your university email for official communication
</x-mail::panel>

---

## 📋 الخطوات التالية
## 📋 Next Steps

| الخطوة | التفاصيل |
|--------|----------|
| 1️⃣ | سجّل الدخول إلى النظام الأكاديمي باستخدام بريدك الجامعي |
| 2️⃣ | غيّر كلمة المرور المؤقتة إلى كلمة مرور قوية خاصة بك |
| 3️⃣ | أكمل بياناتك الشخصية والأكاديمية |
| 4️⃣ | تصفّح المقررات المتاحة للفصل الدراسي |
| 5️⃣ | سجّل في المقررات الدراسية المطلوبة |

| Step | Details |
|------|---------|
| 1️⃣ | Log in to the academic system using your university email |
| 2️⃣ | Change temporary password to your own strong password |
| 3️⃣ | Complete your personal and academic information |
| 4️⃣ | Browse available courses for the semester |
| 5️⃣ | Register for required courses |

---

## 📞 التواصل معنا / Contact Us

إذا واجهت أي مشاكل في تسجيل الدخول أو لديك أي استفسارات:  
If you encounter any problems logging in or have any questions:

- 📧 **البريد الإلكتروني / Email:** support@alnasr.edu
- 📞 **الهاتف / Phone:** +249 XX XXX XXXX
- 🏢 **مكتب القبول والتسجيل / Admissions Office:** الأحد - الخميس (8:00 ص - 4:00 م)

---

## 🎓 مرحباً بك في جامعة النصر!
## 🎓 Welcome to Al-Nasr University!

نتمنى لك رحلة أكاديمية موفقة ومليئة بالنجاح والتميز.  
We wish you a successful academic journey full of achievements and excellence.

مع أطيب التحيات,  
Best regards,  
**فريق القبول والتسجيل**  
**Admissions & Registration Team**  
**{{ config('app.name') }}**
</x-mail::message>
