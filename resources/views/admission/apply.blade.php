<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقديم للجامعة - جامعة النصر التقنية</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-2xl w-full">
            <!-- Success Message -->
            @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-6 h-6 ml-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            </div>
            @endif

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-l from-blue-600 to-cyan-600 px-8 py-12 text-white text-center">
                    <div class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 p-2">
                        <img src="{{ asset('build/assets/img/logo.png') }}" 
                             alt="جامعة النصر التقنية" 
                             class="w-full h-full object-contain">
                    </div>
                    <h1 class="text-4xl font-bold mb-2">التقديم للجامعة</h1>
                    <p class="text-xl opacity-90">ابدأ رحلتك الأكاديمية معنا</p>
                </div>

                <!-- Content -->
                <div class="px-8 py-12">
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">
                            صفحة التقديم قيد الإنشاء 🚧
                        </h2>
                        <p class="text-gray-600 text-lg leading-relaxed">
                            نحن نعمل على إنشاء نظام تقديم متطور وسهل الاستخدام. سيكون متاحاً قريباً!
                        </p>
                    </div>

                    <!-- Features Preview -->
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start gap-4 p-4 bg-blue-50 rounded-lg">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">استمارة إلكترونية سهلة</h3>
                                <p class="text-gray-600">املأ بياناتك بسهولة وسرعة</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-green-50 rounded-lg">
                            <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">رفع المستندات</h3>
                                <p class="text-gray-600">ارفع جميع المستندات المطلوبة بشكل آمن</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-purple-50 rounded-lg">
                            <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">معالجة سريعة</h3>
                                <p class="text-gray-600">سنراجع طلبك ونرد عليك في أقرب وقت</p>
                            </div>
                        </div>
                    </div>

                    <!-- Temporary Contact -->
                    <div class="bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200 rounded-xl p-6">
                        <h3 class="font-bold text-gray-800 mb-3 text-lg">
                            📞 للتقديم حالياً، يرجى التواصل معنا:
                        </h3>
                        <div class="space-y-2 text-gray-700">
                            <p><strong>الهاتف:</strong> <span dir="ltr">+966 11 234 5678</span></p>
                            <p><strong>البريد الإلكتروني:</strong> admission@alnasr.edu.sa</p>
                            <p><strong>الزيارة:</strong> مكتب القبول والتسجيل - المبنى الإداري</p>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="mt-8 text-center">
                        <a href="{{ route('landing') }}" class="inline-flex items-center px-8 py-3 bg-gradient-to-l from-blue-600 to-cyan-600 text-white rounded-lg font-bold hover:shadow-lg transition">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            العودة للصفحة الرئيسية
                        </a>
                    </div>
                </div>
            </div>

            <!-- Footer Note -->
            <p class="text-center text-gray-500 mt-6">
                © 2025 جامعة النصر التقنية - جميع الحقوق محفوظة
            </p>
        </div>
    </div>
</body>
</html>

