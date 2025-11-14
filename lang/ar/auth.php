<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines (Arabic)
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user.
    |
    */

    'failed' => 'بيانات الاعتماد هذه غير متطابقة مع سجلاتنا.',
    'password' => 'كلمة المرور المقدمة غير صحيحة.',
    'throttle' => 'محاولات تسجيل دخول كثيرة جداً. يرجى المحاولة مرة أخرى بعد :seconds ثانية.',

    // Staff Login Specific
    'staff' => [
        'login_title' => 'تسجيل دخول الموظفين',
        'login_subtitle' => 'دخول الإداريين وموظفي التسجيل',
        'email_label' => 'البريد الإلكتروني',
        'email_placeholder' => 'أدخل بريدك الإلكتروني الجامعي',
        'email_hint' => 'استخدم بريدك الإلكتروني الجامعي الرسمي',
        'password_label' => 'كلمة المرور',
        'password_placeholder' => 'أدخل كلمة المرور',
        'remember_label' => 'تذكرني',
        'forgot_password' => 'نسيت كلمة المرور؟',
        'submit_button' => 'تسجيل الدخول',
        'back_home' => 'العودة للصفحة الرئيسية',
        'staff_only' => 'للموظفين فقط',
        'security_notice' => 'هذه المنطقة مقتصرة على الموظفين المصرح لهم.',
        
        // Success messages
        'login_success' => 'مرحباً بعودتك! تم تسجيل الدخول بنجاح.',
        'logout_success' => 'تم تسجيل الخروج بنجاح.',
        
        // Error messages
        'failed' => 'بيانات الاعتماد غير صحيحة. يرجى التحقق من البريد الإلكتروني وكلمة المرور.',
        'not_staff_role' => 'تم رفض الوصول. الموظفون فقط يمكنهم تسجيل الدخول هنا.',
        'role_not_supported' => 'دورك غير مصرح له بالوصول إلى هذا النظام.',
        'must_login' => 'يجب عليك تسجيل الدخول للوصول إلى هذه الصفحة.',
        'throttle_warning' => 'محاولات تسجيل دخول كثيرة جداً. يرجى الانتظار قليلاً والمحاولة مرة أخرى.',
        
        // Validation messages
        'email_required' => 'البريد الإلكتروني مطلوب.',
        'email_invalid' => 'الرجاء إدخال بريد إلكتروني صحيح.',
        'email_too_long' => 'يجب ألا يتجاوز البريد الإلكتروني 255 حرفاً.',
        'password_required' => 'كلمة المرور مطلوبة.',
        'password_invalid' => 'الرجاء إدخال كلمة مرور صحيحة.',
        'password_min' => 'يجب أن تكون كلمة المرور 6 أحرف على الأقل.',
        
        // Field labels
        'email_field' => 'البريد الإلكتروني',
        'password_field' => 'كلمة المرور',
        'remember_field' => 'تذكرني',
    ],

    // Student Login Specific
    'student' => [
        'login_title' => 'تسجيل دخول الطالب',
        'login_subtitle' => 'قم بتسجيل الدخول للوصول إلى لوحة تحكم الطالب',
        'login_label' => 'البريد الإلكتروني أو الرقم الجامعي',
        'login_placeholder' => 'أدخل بريدك الإلكتروني أو رقمك الجامعي',
        'login_hint' => 'يمكنك استخدام بريدك الإلكتروني الجامعي أو رقمك الجامعي',
        'password_label' => 'كلمة المرور',
        'password_placeholder' => 'أدخل كلمة المرور',
        'remember_label' => 'تذكرني',
        'forgot_password' => 'نسيت كلمة المرور؟',
        'submit_button' => 'تسجيل الدخول',
        'back_home' => 'العودة للصفحة الرئيسية',
        'or_continue_with' => 'أو تابع باستخدام',
        'social_placeholder' => 'قريباً',
        
        // Success messages
        'login_success' => 'مرحباً بعودتك! تم تسجيل الدخول بنجاح.',
        'logout_success' => 'تم تسجيل الخروج بنجاح.',
        
        // Error messages
        'failed' => 'بيانات الاعتماد غير صحيحة أو أنك لست طالباً.',
        'not_student_role' => 'تم رفض الوصول. الطلاب فقط يمكنهم تسجيل الدخول هنا.',
        'must_login' => 'يجب عليك تسجيل الدخول للوصول إلى هذه الصفحة.',
        'throttle_warning' => 'محاولات تسجيل دخول كثيرة جداً. يرجى الانتظار قليلاً والمحاولة مرة أخرى.',
        
        // Validation messages
        'login_required' => 'البريد الإلكتروني أو الرقم الجامعي مطلوب.',
        'login_invalid' => 'الرجاء إدخال بريد إلكتروني أو رقم جامعي صحيح.',
        'login_too_long' => 'يجب ألا يتجاوز معرف تسجيل الدخول 255 حرفاً.',
        'password_required' => 'كلمة المرور مطلوبة.',
        'password_invalid' => 'الرجاء إدخال كلمة مرور صحيحة.',
        'password_min' => 'يجب أن تكون كلمة المرور 6 أحرف على الأقل.',
        
        // Field labels
        'login_field' => 'البريد الإلكتروني/الرقم الجامعي',
        'password_field' => 'كلمة المرور',
        'remember_field' => 'تذكرني',
    ],
];
