<x-mail::message>
# تم استلام طلبك بنجاح
# Application Received Successfully

مرحباً **{{ $applicant->full_name }}**,  
Hello **{{ $applicant->full_name }}**,

تم استلام طلبك للالتحاق ببرنامج **{{ $applicant->program->name }}** بنجاح.  
Your application for **{{ $applicant->program->name }}** program has been received successfully.

## معلومات الطلب / Application Details

- **رقم الطلب / Application ID:** {{ $applicant->id }}
- **البريد الإلكتروني / Email:** {{ $applicant->email }}
- **البرنامج / Program:** {{ $applicant->program->name }}
- **الفصل الدراسي / Term:** {{ $applicant->term->name }} {{ $applicant->term->year }}
- **تاريخ التقديم / Submission Date:** {{ $applicant->submitted_at->format('Y-m-d') }}

## الخطوات التالية / Next Steps

سيتم مراجعة طلبك من قبل لجنة القبول وسنقوم بإشعارك بالنتيجة عبر البريد الإلكتروني خلال الأيام القادمة.

Your application will be reviewed by our admissions committee, and we will notify you of the decision via email within the coming days.

## تواصل معنا / Contact Us

إذا كان لديك أي استفسارات، يرجى التواصل معنا:  
If you have any questions, please contact us:

- البريد الإلكتروني / Email: admissions@university.edu
- الهاتف / Phone: +249 XX XXX XXXX

شكراً لاختيارك جامعتنا!  
Thank you for choosing our university!

تحياتنا,  
Best regards,  
**{{ config('app.name') }}**
</x-mail::message>
