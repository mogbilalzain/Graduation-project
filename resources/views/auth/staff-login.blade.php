<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول - جامعة النصر التقنية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="container max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <!-- قسم المعلومات الجانبي -->
            <div class="bg-white rounded-2xl shadow-xl p-8 order-2 md:order-1">
                <!-- الشعار والعنوان -->
                <div class="text-center mb-8">
                    <div class="flex justify-center mb-4">
                        <div class="w-32 h-32 rounded-full flex items-center justify-center shadow-lg overflow-hidden bg-white p-2">
                            <img src="{{ asset('logo/logo.png') }}" alt="جامعة النصر التقنية" class="w-full h-full object-contain rounded-full">
                        </div>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">جامعة النصر التقنية</h1>
                    <p class="text-gray-600">نظام القبول والتسجيل الإلكتروني</p>
                </div>

                <!-- معلومات النظام -->
                <div class="space-y-4">
                    <!-- تقديم سهل وسريع -->
                    <div class="bg-blue-50 rounded-xl p-4 border-r-4 border-blue-500">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">✓ تقديم سهل وسريع</h3>
                                <p class="text-sm text-gray-600">قدم طلبك للقبول في الجامعة إلكترونياً دون الحاجة للحضور</p>
                            </div>
                        </div>
                    </div>

                    <!-- متابعة مستمرة -->
                    <div class="bg-green-50 rounded-xl p-4 border-r-4 border-green-500">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-600 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">✓ متابعة مستمرة</h3>
                                <p class="text-sm text-gray-600">تابع حالة طلبك ووثائقك من خلال لوحة التحكم الشخصية</p>
                            </div>
                        </div>
                    </div>

                    <!-- كليات متنوعة -->
                    <div class="bg-red-50 rounded-xl p-4 border-r-4 border-red-500">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-red-600 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">✓ كليات متنوعة</h3>
                                <p class="text-sm text-gray-600">اختر من بين 7 كليات متخصصة في مختلف المجالات التقنية</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- قسم تسجيل الدخول -->
            <div class="bg-white rounded-2xl shadow-xl p-8 order-1 md:order-2">
                <div class="mb-6 text-center">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">تسجيل الدخول</h2>
                    <p class="text-gray-600 text-sm">ادخل بيانات الدخول للوصول لحسابك</p>
                </div>

                <!-- Flash Messages -->
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-green-50 p-4 border border-green-200" role="alert">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-green-400 ml-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-lg bg-red-50 p-4 border border-red-200" role="alert">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-red-400 ml-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('staff.login') }}" class="space-y-5">
                    @csrf

                    <!-- البريد الإلكتروني -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="email">
                            البريد الإلكتروني
                        </label>
                        <input 
                            type="email" 
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="staff@university.edu"
                            required
                            autofocus
                            class="w-full px-4 py-3 bg-gray-50 border @error('email') border-red-300 @else border-gray-200 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-600" role="alert">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- كلمة المرور -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="password">
                            كلمة المرور
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password"
                                name="password"
                                placeholder="••••••••"
                                required
                                class="w-full px-4 py-3 pr-12 bg-gray-50 border @error('password') border-red-300 @else border-gray-200 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            >
                            <button 
                                type="button"
                                id="togglePassword"
                                class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none transition"
                                aria-label="إظهار/إخفاء كلمة المرور"
                            >
                                <!-- أيقونة العين (إخفاء) -->
                                <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <!-- أيقونة العين المخفية (إظهار) -->
                                <svg id="eyeSlashIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600" role="alert">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input 
                            id="remember" 
                            name="remember" 
                            type="checkbox" 
                            {{ old('remember') ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        >
                        <label for="remember" class="mr-2 block text-sm text-gray-700">
                            تذكرني
                        </label>
                    </div>

                    <!-- زر تسجيل الدخول -->
                    <button 
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
                    >
                        تسجيل الدخول
                    </button>

                    <!-- رابط العودة للصفحة الرئيسية -->
                    <div class="text-center pt-4">
                        <a href="{{ url('/') }}" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline text-sm">
                            ← العودة للصفحة الرئيسية
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // إظهار/إخفاء كلمة المرور
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeSlashIcon = document.getElementById('eyeSlashIcon');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);

                    // تبديل الأيقونات
                    if (type === 'text') {
                        eyeIcon.classList.add('hidden');
                        eyeSlashIcon.classList.remove('hidden');
                    } else {
                        eyeIcon.classList.remove('hidden');
                        eyeSlashIcon.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>

