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

                <!-- تبويبات اختيار نوع المستخدم -->
                <div class="mb-6 flex gap-2 bg-gray-100 p-1 rounded-lg">
                    <button 
                        type="button"
                        id="studentTab"
                        class="flex-1 py-2 px-4 rounded-md font-semibold text-sm transition-all duration-200 bg-blue-600 text-white shadow-md"
                        onclick="switchUserType('student')"
                    >
                        <svg class="w-5 h-5 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        طالب
                    </button>
                    <button 
                        type="button"
                        id="staffTab"
                        class="flex-1 py-2 px-4 rounded-md font-semibold text-sm transition-all duration-200 text-gray-700 hover:bg-gray-200"
                        onclick="switchUserType('staff')"
                    >
                        <svg class="w-5 h-5 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        استاف / إدمن
                    </button>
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

                <form id="loginForm" method="POST" action="{{ route('student.login') }}" class="space-y-5">
                    @csrf

                    <!-- حقل تسجيل الدخول (يتغير حسب نوع المستخدم) -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="loginField" id="loginLabel">
                            البريد الإلكتروني أو رقم الطالب
                        </label>
                        <input 
                            type="text" 
                            id="loginField"
                            name="login"
                            value="{{ old('login') ?: old('email') }}"
                            placeholder="student@university.edu أو رقم الطالب"
                            required
                            autofocus
                            class="w-full px-4 py-3 bg-gray-50 border {{ $errors->has('login') || $errors->has('email') ? 'border-red-300' : 'border-gray-200' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        >
                        @error('login')
                            <p class="mt-2 text-sm text-red-600" role="alert">
                                {{ $message }}
                            </p>
                        @enderror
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
        let currentUserType = 'student'; // القيمة الافتراضية

        // تبديل نوع المستخدم
        function switchUserType(type) {
            currentUserType = type;
            const form = document.getElementById('loginForm');
            const loginField = document.getElementById('loginField');
            const loginLabel = document.getElementById('loginLabel');
            const studentTab = document.getElementById('studentTab');
            const staffTab = document.getElementById('staffTab');

            if (type === 'student') {
                // تحديث التبويبات
                studentTab.classList.add('bg-blue-600', 'text-white', 'shadow-md');
                studentTab.classList.remove('text-gray-700', 'hover:bg-gray-200');
                staffTab.classList.remove('bg-blue-600', 'text-white', 'shadow-md');
                staffTab.classList.add('text-gray-700', 'hover:bg-gray-200');

                // تحديث النموذج
                form.action = '{{ route("student.login") }}';
                form.method = 'POST';
                
                // تحديث الحقل
                loginField.name = 'login';
                loginField.type = 'text';
                loginField.placeholder = 'student@university.edu أو رقم الطالب';
                loginLabel.textContent = 'البريد الإلكتروني أو رقم الطالب';
                
            } else if (type === 'staff') {
                // تحديث التبويبات
                staffTab.classList.add('bg-blue-600', 'text-white', 'shadow-md');
                staffTab.classList.remove('text-gray-700', 'hover:bg-gray-200');
                studentTab.classList.remove('bg-blue-600', 'text-white', 'shadow-md');
                studentTab.classList.add('text-gray-700', 'hover:bg-gray-200');

                // تحديث النموذج
                form.action = '{{ route("staff.login") }}';
                form.method = 'POST';
                
                // تحديث الحقل
                loginField.name = 'email';
                loginField.type = 'email';
                loginField.placeholder = 'staff@university.edu';
                loginLabel.textContent = 'البريد الإلكتروني';
            }

            // إعادة تعيين قيمة الحقل
            loginField.value = '';
            loginField.focus();
        }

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

