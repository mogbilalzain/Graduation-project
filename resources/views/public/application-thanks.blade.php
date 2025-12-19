<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تم إرسال طلبك - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl w-full">
            <!-- Logo -->
            <div class="text-center mb-8">
                <img src="{{ asset('build/assets/logo.jpeg') }}" alt="Logo" class="h-20 mx-auto mb-4">
            </div>

            <!-- Success Card -->
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <!-- Success Icon -->
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <!-- Title -->
                <h1 class="text-3xl font-bold text-gray-900 mb-4">
                    تم إرسال طلبك بنجاح! 🎉
                </h1>

                <!-- Success Message -->
                <p class="text-lg text-gray-600 mb-6">
                    شكراً لك على تقديم طلبك. سيتم مراجعته قريباً وسنقوم بإشعارك بالنتيجة.
                </p>

                @if($applicant)
                    <!-- Application Details -->
                    <div class="bg-blue-50 rounded-lg p-6 mb-6 text-right">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">معلومات الطلب:</h2>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">رقم الطلب:</span>
                                <span class="font-bold text-blue-600">#{{ $applicant->id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">الاسم:</span>
                                <span class="font-semibold text-gray-900">{{ $applicant->full_name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">البريد الإلكتروني:</span>
                                <span class="font-semibold text-gray-900">{{ $applicant->email }}</span>
                            </div>
                            @if($applicant->program)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">البرنامج:</span>
                                    <span class="font-semibold text-gray-900">{{ $applicant->program->name }}</span>
                                </div>
                            @endif
                            @if($applicant->term)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">الفصل الدراسي:</span>
                                    <span class="font-semibold text-gray-900">{{ $applicant->term->name }} {{ $applicant->term->year }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <span class="text-gray-600">تاريخ التقديم:</span>
                                <span class="font-semibold text-gray-900">{{ $applicant->submitted_at ? $applicant->submitted_at->format('Y-m-d H:i') : now()->format('Y-m-d H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">الحالة:</span>
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">
                                    قيد المراجعة
                                </span>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Next Steps -->
                <div class="bg-gray-50 rounded-lg p-6 mb-6 text-right">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">الخطوات التالية:</h2>
                    <ol class="space-y-3 text-sm text-gray-700">
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold ml-3">1</span>
                            <span>تم إرسال رسالة تأكيد إلى بريدك الإلكتروني</span>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold ml-3">2</span>
                            <span>سيتم مراجعة طلبك من قبل لجنة القبول</span>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold ml-3">3</span>
                            <span>سنقوم بإشعارك بالنتيجة عبر البريد الإلكتروني خلال الأيام القادمة</span>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold ml-3">4</span>
                            <span>في حالة القبول، ستستلم بيانات الدخول للنظام</span>
                        </li>
                    </ol>
                </div>

                <!-- Important Note -->
                <div class="bg-yellow-50 border-r-4 border-yellow-500 p-4 rounded-lg mb-6 text-right">
                    <div class="flex items-start">
                        <svg class="h-6 w-6 text-yellow-600 ml-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div class="text-sm text-yellow-800">
                            <p class="font-bold mb-1">تنبيه مهم:</p>
                            <p>يرجى التحقق من بريدك الإلكتروني بانتظام (بما في ذلك مجلد الرسائل غير المرغوب فيها)</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="border-t border-gray-200 pt-6 mb-6">
                    <h3 class="text-sm font-bold text-gray-900 mb-3">هل لديك استفسارات؟</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <p>📧 <a href="mailto:admissions@university.edu" class="text-blue-600 hover:underline">admissions@university.edu</a></p>
                        <p>📱 +249 XX XXX XXXX</p>
                        <p>🕐 ساعات العمل: الأحد - الخميس (8:00 ص - 4:00 م)</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('landing') }}"
                       class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg font-semibold">
                        العودة للصفحة الرئيسية
                    </a>
                    @if($applicant)
                        <button onclick="window.print()"
                                class="px-6 py-3 border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition-colors font-semibold">
                            طباعة التفاصيل
                        </button>
                    @endif
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-sm text-gray-600">
                <p>© {{ date('Y') }} {{ config('app.name') }}. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </div>

    <!-- Print Styles -->
    <style>
        @media print {
            body {
                background: white;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</body>
</html>

