<x-mail::message>
# تحديث بشأن طلبك
# Application Update

مرحباً **{{ $applicant->full_name }}**,  
Hello **{{ $applicant->full_name }}**,

شكراً لاهتمامك بالالتحاق ببرنامج **{{ $applicant->program->name }}** في جامعتنا.  
Thank you for your interest in joining **{{ $applicant->program->name }}** program at our university.

## حالة الطلب / Application Status

للأسف، لم يتم قبول طلبك في هذه المرحلة.  
Unfortunately, your application was not accepted at this stage.

@if($rejectionReason)
## السبب / Reason

{{ $rejectionReason }}
@endif

## ماذا الآن؟ / What's Next?

- يمكنك تحسين مؤهلاتك وإعادة التقديم في المستقبل  
  You can improve your qualifications and reapply in the future

- تواصل معنا للحصول على مزيد من التوجيه  
  Contact us for more guidance

- استكشف برامج أخرى قد تناسبك  
  Explore other programs that might suit you

## تواصل معنا / Contact Us

إذا كانت لديك أي أسئلة أو تحتاج إلى مزيد من المعلومات:  
If you have any questions or need more information:

- البريد الإلكتروني / Email: admissions@university.edu
- الهاتف / Phone: +966 XX XXX XXXX

نتمنى لك التوفيق في مسيرتك الأكاديمية!  
We wish you success in your academic journey!

تحياتنا,  
Best regards,  
**{{ config('app.name') }}**
</x-mail::message>
