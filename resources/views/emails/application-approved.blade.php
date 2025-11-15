<x-mail::message>
# 🎉 تمت الموافقة على طلبك!
# 🎉 Your Application Has Been Approved!

مرحباً **{{ $applicant->full_name }}**,  
Hello **{{ $applicant->full_name }}**,

نسعد بإبلاغك أنه تمت الموافقة على طلبك للالتحاق ببرنامج **{{ $applicant->program->name }}**!  
We are pleased to inform you that your application for **{{ $applicant->program->name }}** program has been approved!

## بيانات الدخول للنظام / Login Credentials

تم إنشاء حساب لك في نظام الجامعة. يمكنك الآن تسجيل الدخول باستخدام البيانات التالية:  
An account has been created for you in the university system. You can now log in using the following credentials:

- **البريد الإلكتروني / Email:** {{ $user->email }}
- **كلمة المرور المؤقتة / Temporary Password:** `{{ $temporaryPassword }}`

<x-mail::button :url="route('student.login')" color="success">
تسجيل الدخول / Login Now
</x-mail::button>

## ⚠️ مهم جداً / Very Important

**يجب عليك تغيير كلمة المرور المؤقتة فوراً بعد تسجيل الدخول للمرة الأولى.**  
**You must change your temporary password immediately after your first login.**

- لن تتمكن من الوصول إلى أي خدمات حتى تقوم بتغيير كلمة المرور
- لا تشارك كلمة المرور مع أي شخص
- احفظ كلمة المرور الجديدة في مكان آمن

- You will not be able to access any services until you change your password
- Do not share your password with anyone
- Keep your new password in a safe place

## الخطوات التالية / Next Steps

1. سجل الدخول إلى النظام / Log in to the system
2. غيّر كلمة المرور المؤقتة / Change your temporary password
3. أكمل بياناتك الشخصية / Complete your personal information
4. سجّل في المقررات الدراسية / Register for courses

## تواصل معنا / Contact Us

إذا واجهت أي مشاكل في تسجيل الدخول، يرجى التواصل معنا:  
If you encounter any problems logging in, please contact us:

- البريد الإلكتروني / Email: support@university.edu
- الهاتف / Phone: +966 XX XXX XXXX

مرحباً بك في جامعتنا!  
Welcome to our university!

تحياتنا,  
Best regards,  
**{{ config('app.name') }}**
</x-mail::message>
