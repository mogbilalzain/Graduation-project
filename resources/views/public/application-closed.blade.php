<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $formTemplate->title }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full">
            <!-- Logo -->
            <div class="text-center mb-8">
                <img src="{{ asset('build/assets/logo.jpeg') }}" alt="Logo" class="h-20 mx-auto mb-4">
            </div>

            <!-- Message Card -->
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <!-- Icon -->
                <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>

                <!-- Title -->
                <h1 class="text-2xl font-bold text-gray-900 mb-4">
                    {{ $formTemplate->title }}
                </h1>

                <!-- Status Badge -->
                <span class="inline-block px-4 py-2 bg-orange-100 text-orange-800 text-sm font-semibold rounded-full mb-4">
                    {{ $formTemplate->status_label }}
                </span>

                <!-- Message -->
                <div class="text-gray-600 space-y-3 mb-6">
                    @if($formTemplate->status == 'inactive')
                        <p class="font-semibold">عذراً، هذه الاستمارة غير مفعلة حالياً.</p>
                        <p class="text-sm">يرجى التواصل مع الإدارة للحصول على مزيد من المعلومات.</p>
                    
                    @elseif($formTemplate->status == 'upcoming')
                        <p class="font-semibold">هذه الاستمارة ستكون متاحة قريباً.</p>
                        @if($formTemplate->start_date)
                            <p class="text-sm">تاريخ البدء: <strong>{{ $formTemplate->start_date->format('Y-m-d') }}</strong></p>
                        @endif
                        <p class="text-sm">يرجى العودة في الوقت المحدد.</p>
                    
                    @elseif($formTemplate->status == 'closed')
                        <p class="font-semibold">عذراً، انتهت فترة التسجيل.</p>
                        @if($formTemplate->end_date)
                            <p class="text-sm">تاريخ الانتهاء: <strong>{{ $formTemplate->end_date->format('Y-m-d') }}</strong></p>
                        @endif
                        <p class="text-sm">للاستفسار عن المواعيد القادمة، يرجى التواصل معنا.</p>
                    
                    @elseif($formTemplate->status == 'full')
                        <p class="font-semibold">عذراً، تم الوصول للحد الأقصى من الطلبات.</p>
                        @if($formTemplate->max_submissions)
                            <p class="text-sm">الحد الأقصى: <strong>{{ $formTemplate->max_submissions }}</strong> طلب</p>
                        @endif
                        <p class="text-sm">يمكنك التسجيل في الدورة القادمة.</p>
                    
                    @else
                        <p class="font-semibold">عذراً، هذه الاستمارة غير متاحة حالياً.</p>
                        <p class="text-sm">يرجى المحاولة لاحقاً أو التواصل مع الإدارة.</p>
                    @endif
                </div>

                <!-- Contact Info -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-bold text-gray-900 mb-2">للاستفسار:</h3>
                    <div class="space-y-1 text-sm text-gray-600">
                        <p>📧 admissions@university.edu</p>
                        <p>📱 +966 XX XXX XXXX</p>
                    </div>
                </div>

                <!-- Back Button -->
                <a href="{{ route('landing') }}"
                   class="inline-block px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg font-semibold">
                    العودة للصفحة الرئيسية
                </a>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-sm text-gray-600">
                <p>© {{ date('Y') }} {{ config('app.name') }}. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </div>
</body>
</html>

