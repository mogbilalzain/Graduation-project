<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="نظام إدارة القبول والتسجيل الإلكتروني - جامعة النصر التقنية. منصة متكاملة لإدارة العملية الأكاديمية من القبول حتى التخرج">
    <meta name="keywords" content="جامعة النصر, القبول الإلكتروني, التسجيل الأكاديمي, نظام إدارة الطلاب, جامعة تقنية">
    <meta name="author" content="Al-Nasr Technical University">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="نظام إدارة القبول والتسجيل - جامعة النصر التقنية">
    <meta property="og:description" content="منصة متكاملة لإدارة العملية الأكاديمية من القبول حتى التخرج">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url('/') }}">
    <meta property="twitter:title" content="نظام إدارة القبول والتسجيل - جامعة النصر التقنية">
    <meta property="twitter:description" content="منصة متكاملة لإدارة العملية الأكاديمية من القبول حتى التخرج">
    <meta property="twitter:image" content="{{ asset('images/twitter-image.jpg') }}">

    <title>نظام إدارة القبول والتسجيل - جامعة النصر التقنية</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts - Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #1e40af 0%, #0891b2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #0891b2 100%);
        }
        
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        
        .fade-in.active {
            opacity: 1;
            transform: translateY(0);
        }
        
        .hover-scale {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        #scroll-top {
            transition: opacity 0.3s, transform 0.3s;
        }
        
        #scroll-top.show {
            opacity: 1;
            transform: translateY(0);
        }
        
        .loading-spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #1e40af;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .hero-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        /* Mobile Menu Animation */
        #mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        #mobile-menu.open {
            max-height: 500px;
        }
    </style>

    <!-- Google Analytics Placeholder -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GA_MEASUREMENT_ID');
    </script>
</head>
<body class="bg-gray-50 text-gray-800 overflow-x-hidden">

    <!-- Loading Screen -->
    <div id="loading-screen" class="fixed inset-0 bg-white z-50 flex items-center justify-center">
        <div class="text-center">
            <div class="loading-spinner mx-auto mb-4"></div>
            <p class="text-gray-600 text-lg">جاري التحميل...</p>
        </div>
    </div>

    <!-- Header / Navigation -->
    <header id="header" class="fixed w-full top-0 z-40 transition-all duration-300">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-3 space-x-reverse">
                    <img src="{{ asset('logo/logo.png')}}" 
                         alt="جامعة النصر التقنية" 
                         class="h-16 w-auto object-contain">
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">جامعة النصر التقنية</h1>
                        <p class="text-xs text-gray-600">Al-Nasr Technical University</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <ul class="hidden md:flex items-center space-x-8 space-x-reverse">
                    <li><a href="#home" class="text-gray-700 hover:text-blue-600 transition font-semibold">الرئيسية</a></li>
                    <li><a href="#features" class="text-gray-700 hover:text-blue-600 transition font-semibold">المميزات</a></li>
                    <li><a href="#how-it-works" class="text-gray-700 hover:text-blue-600 transition font-semibold">كيف يعمل</a></li>
                    <li><a href="#stats" class="text-gray-700 hover:text-blue-600 transition font-semibold">الإحصائيات</a></li>
                    <li><a href="#contact" class="text-gray-700 hover:text-blue-600 transition font-semibold">اتصل بنا</a></li>
                </ul>

                <!-- CTA Buttons -->
                <div class="hidden md:flex items-center space-x-4 space-x-reverse">
                    <a href="{{ route('staff.login') }}" class="px-6 py-2 border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition font-semibold">
                        تسجيل الدخول
                    </a>
                    <a href="{{ route('applicant.create') }}" class="px-6 py-2 bg-gradient-to-l from-blue-600 to-cyan-600 text-white rounded-lg hover:shadow-lg transition font-semibold">
                        ابدأ الآن
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-700 focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden">
                <ul class="flex flex-col space-y-4 mt-4 pb-4">
                    <li><a href="#home" class="block text-gray-700 hover:text-blue-600 transition font-semibold">الرئيسية</a></li>
                    <li><a href="#features" class="block text-gray-700 hover:text-blue-600 transition font-semibold">المميزات</a></li>
                    <li><a href="#how-it-works" class="block text-gray-700 hover:text-blue-600 transition font-semibold">كيف يعمل</a></li>
                    <li><a href="#stats" class="block text-gray-700 hover:text-blue-600 transition font-semibold">الإحصائيات</a></li>
                    <li><a href="#contact" class="block text-gray-700 hover:text-blue-600 transition font-semibold">اتصل بنا</a></li>
                    <li class="pt-2 space-y-2">
                        <a href="{{ route('staff.login') }}" class="block px-6 py-2 border-2 border-blue-600 text-blue-600 rounded-lg text-center hover:bg-blue-50 transition font-semibold">
                            تسجيل الدخول
                        </a>
                        <a href="{{ route('applicant.create') }}" class="block px-6 py-2 bg-gradient-to-l from-blue-600 to-cyan-600 text-white rounded-lg text-center hover:shadow-lg transition font-semibold">
                            ابدأ الآن
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <!-- Animated Background Shapes -->
        <div class="hero-shape absolute top-20 left-10 w-72 h-72 bg-blue-500" style="animation-delay: 0s;"></div>
        <div class="hero-shape absolute bottom-20 right-10 w-96 h-96 bg-cyan-500" style="animation-delay: 2s;"></div>
        <div class="hero-shape absolute top-1/2 left-1/2 w-64 h-64 bg-purple-500" style="animation-delay: 4s;"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Content -->
                <div class="text-center md:text-right fade-in">
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight">
                        نظام إدارة 
                        <span class="gradient-text">القبول والتسجيل</span>
                        الإلكتروني
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-600 mb-8 leading-relaxed">
                        منصة متكاملة لإدارة العملية الأكاديمية من القبول حتى التخرج
                    </p>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-3 gap-4 mb-8">
                        <div class="bg-white rounded-lg p-4 shadow-md hover-scale">
                            <p class="text-3xl font-bold text-blue-600">90%</p>
                            <p class="text-sm text-gray-600">تقليل الأخطاء</p>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-md hover-scale">
                            <p class="text-3xl font-bold text-green-600">84%</p>
                            <p class="text-sm text-gray-600">توفير الوقت</p>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-md hover-scale">
                            <p class="text-3xl font-bold text-purple-600">100%</p>
                            <p class="text-sm text-gray-600">أتمتة العمليات</p>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="{{ route('applicant.create') }}" class="px-8 py-4 bg-gradient-to-l from-blue-600 to-cyan-600 text-white rounded-lg text-lg font-bold hover:shadow-2xl transition transform hover:scale-105">
                            <i class="fas fa-rocket ml-2"></i>
                            جرّب النظام
                        </a>
                        <button class="px-8 py-4 bg-white border-2 border-gray-300 text-gray-700 rounded-lg text-lg font-bold hover:border-blue-600 hover:text-blue-600 transition">
                            <i class="fas fa-play-circle ml-2"></i>
                            شاهد العرض التوضيحي
                        </button>
                    </div>
                </div>

                <!-- Illustration -->
                <div class="fade-in" style="animation-delay: 0.3s;">
                    <div class="relative">
                        <!--build/assets/img/hero.jpeg https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&h=600&fit -->
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&h=600&fit" 
                             alt="Educational Illustration" 
                             class="rounded-2xl shadow-2xl w-full"
                             loading="lazy">
                        <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-xl shadow-xl">
                            <p class="text-sm text-gray-600 mb-2">تقييم المستخدمين</p>
                            <div class="flex items-center gap-2">
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="text-2xl font-bold">4.9</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="gradient-text">مميزات النظام</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    نظام شامل يغطي جميع احتياجات العملية الأكاديمية بكفاءة وسهولة
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl shadow-lg hover-scale fade-in">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-400 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-file-alt text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">إدارة القبول</h3>
                    <p class="text-gray-600 leading-relaxed">
                        نظام متكامل لإدارة طلبات القبول، المراجعة الآلية، وإشعارات القبول والرفض
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gradient-to-br from-cyan-50 to-white p-8 rounded-2xl shadow-lg hover-scale fade-in" style="animation-delay: 0.1s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-cyan-600 to-cyan-400 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-graduation-cap text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">التسجيل في المقررات</h3>
                    <p class="text-gray-600 leading-relaxed">
                        تسجيل سهل وسريع مع التحقق من المتطلبات السابقة وإدارة قوائم الانتظار
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gradient-to-br from-green-50 to-white p-8 rounded-2xl shadow-lg hover-scale fade-in" style="animation-delay: 0.2s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-600 to-green-400 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-chart-bar text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">إدارة الدرجات</h3>
                    <p class="text-gray-600 leading-relaxed">
                        إدخال الدرجات، حساب المعدلات التراكمية، وإصدار كشوف الدرجات تلقائياً
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gradient-to-br from-purple-50 to-white p-8 rounded-2xl shadow-lg hover-scale fade-in" style="animation-delay: 0.3s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-600 to-purple-400 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">نظام التقارير</h3>
                    <p class="text-gray-600 leading-relaxed">
                        تقارير شاملة عن الأداء الأكاديمي والإحصائيات مع إمكانية التصدير
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-gradient-to-br from-pink-50 to-white p-8 rounded-2xl shadow-lg hover-scale fade-in" style="animation-delay: 0.4s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-pink-600 to-pink-400 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-desktop text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">واجهة عصرية</h3>
                    <p class="text-gray-600 leading-relaxed">
                        تصميم سهل الاستخدام ومتجاوب مع جميع الأجهزة ودعم كامل للغة العربية
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-gradient-to-br from-red-50 to-white p-8 rounded-2xl shadow-lg hover-scale fade-in" style="animation-delay: 0.5s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600 to-red-400 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-lock text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">الأمان والحماية</h3>
                    <p class="text-gray-600 leading-relaxed">
                        تشفير البيانات، صلاحيات متعددة المستويات، وسجل كامل للعمليات
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="gradient-text">كيف يعمل النظام؟</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    أربع خطوات بسيطة للانتقال من التقديم إلى التخرج
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                <!-- Connecting Line (hidden on mobile) -->
                <div class="hidden lg:block absolute top-16 right-0 left-0 h-1 bg-gradient-to-l from-blue-600 via-cyan-600 to-purple-600" style="top: 80px; right: 10%; left: 10%;"></div>

                <!-- Step 1 -->
                <div class="text-center relative fade-in">
                    <div class="w-32 h-32 mx-auto bg-gradient-to-br from-blue-600 to-blue-400 rounded-full flex items-center justify-center mb-6 shadow-xl relative z-10">
                        <i class="fas fa-file-upload text-white text-4xl"></i>
                    </div>
                    <div class="absolute top-12 right-1/2 transform translate-x-1/2 w-16 h-16 bg-white rounded-full flex items-center justify-center border-4 border-blue-600 font-bold text-2xl text-blue-600 z-20">
                        1
                    </div>
                    <h3 class="text-2xl font-bold mb-3">تقديم الطلب</h3>
                    <p class="text-gray-600">
                        املأ استمارة القبول الإلكترونية وارفع المستندات المطلوبة
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center relative fade-in" style="animation-delay: 0.2s;">
                    <div class="w-32 h-32 mx-auto bg-gradient-to-br from-cyan-600 to-cyan-400 rounded-full flex items-center justify-center mb-6 shadow-xl relative z-10">
                        <i class="fas fa-search text-white text-4xl"></i>
                    </div>
                    <div class="absolute top-12 right-1/2 transform translate-x-1/2 w-16 h-16 bg-white rounded-full flex items-center justify-center border-4 border-cyan-600 font-bold text-2xl text-cyan-600 z-20">
                        2
                    </div>
                    <h3 class="text-2xl font-bold mb-3">المراجعة والقبول</h3>
                    <p class="text-gray-600">
                        مراجعة تلقائية للطلبات وإشعارات فورية بقرار القبول
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center relative fade-in" style="animation-delay: 0.4s;">
                    <div class="w-32 h-32 mx-auto bg-gradient-to-br from-purple-600 to-purple-400 rounded-full flex items-center justify-center mb-6 shadow-xl relative z-10">
                        <i class="fas fa-user-graduate text-white text-4xl"></i>
                    </div>
                    <div class="absolute top-12 right-1/2 transform translate-x-1/2 w-16 h-16 bg-white rounded-full flex items-center justify-center border-4 border-purple-600 font-bold text-2xl text-purple-600 z-20">
                        3
                    </div>
                    <h3 class="text-2xl font-bold mb-3">التسجيل الأكاديمي</h3>
                    <p class="text-gray-600">
                        اختر مقرراتك الدراسية وأنشئ جدولك الأكاديمي بسهولة
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="text-center relative fade-in" style="animation-delay: 0.6s;">
                    <div class="w-32 h-32 mx-auto bg-gradient-to-br from-green-600 to-green-400 rounded-full flex items-center justify-center mb-6 shadow-xl relative z-10">
                        <i class="fas fa-chart-line text-white text-4xl"></i>
                    </div>
                    <div class="absolute top-12 right-1/2 transform translate-x-1/2 w-16 h-16 bg-white rounded-full flex items-center justify-center border-4 border-green-600 font-bold text-2xl text-green-600 z-20">
                        4
                    </div>
                    <h3 class="text-2xl font-bold mb-3">المتابعة والتقييم</h3>
                    <p class="text-gray-600">
                        تابع درجاتك، معدلك التراكمي، وسجلك الأكاديمي بشكل مستمر
                    </p>
                </div>
            </div>

            <!-- Workflow Diagram -->
            <div class="mt-16 fade-in">
                <img src="build/assets/img/Al-Nasr-Technical-University.jpg" 
                     alt="Workflow Diagram" 
                     class="rounded-2xl shadow-2xl w-full"
                     loading="lazy">
            </div>
        </div>
    </section>

    <!-- Technologies Section -->
    <section id="technologies" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="gradient-text">التقنيات المستخدمة</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    نستخدم أحدث التقنيات لضمان أداء عالي وموثوقية تامة
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
                <!-- Laravel -->
                <div class="text-center fade-in hover-scale">
                    <div class="w-24 h-24 mx-auto bg-red-100 rounded-2xl flex items-center justify-center mb-4">
                        <i class="fab fa-laravel text-red-600 text-5xl"></i>
                    </div>
                    <p class="font-bold text-gray-800">Laravel</p>
                </div>

                <!-- MySQL -->
                <div class="text-center fade-in hover-scale" style="animation-delay: 0.1s;">
                    <div class="w-24 h-24 mx-auto bg-blue-100 rounded-2xl flex items-center justify-center mb-4">
                        <i class="fas fa-database text-blue-600 text-5xl"></i>
                    </div>
                    <p class="font-bold text-gray-800">MySQL</p>
                </div>

                <!-- Tailwind CSS -->
                <div class="text-center fade-in hover-scale" style="animation-delay: 0.2s;">
                    <div class="w-24 h-24 mx-auto bg-cyan-100 rounded-2xl flex items-center justify-center mb-4">
                        <i class="fas fa-palette text-cyan-600 text-5xl"></i>
                    </div>
                    <p class="font-bold text-gray-800">Tailwind CSS</p>
                </div>

                <!-- JavaScript -->
                <div class="text-center fade-in hover-scale" style="animation-delay: 0.3s;">
                    <div class="w-24 h-24 mx-auto bg-yellow-100 rounded-2xl flex items-center justify-center mb-4">
                        <i class="fab fa-js text-yellow-600 text-5xl"></i>
                    </div>
                    <p class="font-bold text-gray-800">JavaScript</p>
                </div>

                <!-- Apache -->
                <div class="text-center fade-in hover-scale" style="animation-delay: 0.4s;">
                    <div class="w-24 h-24 mx-auto bg-purple-100 rounded-2xl flex items-center justify-center mb-4">
                        <i class="fas fa-server text-purple-600 text-5xl"></i>
                    </div>
                    <p class="font-bold text-gray-800">Apache</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-20 bg-gradient-to-br from-blue-600 to-cyan-600 text-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">ماذا يقول مستخدمونا؟</h2>
                <p class="text-xl opacity-90">آراء الطلاب والإداريين وأعضاء هيئة التدريس</p>
            </div>

            <div class="relative">
                <!-- Testimonials Carousel -->
                <div id="testimonials-carousel" class="overflow-hidden">
                    <div class="flex transition-transform duration-500 ease-in-out" id="testimonials-track">
                        <!-- Testimonial 1 -->
                        <div class="w-full flex-shrink-0 px-4">
                            <div class="bg-white text-gray-800 rounded-2xl p-8 shadow-2xl max-w-4xl mx-auto">
                                <div class="flex items-center gap-4 mb-6">
                                    <img src="https://ui-avatars.com/api/?name=Ahmad+Ali&background=1e40af&color=fff&size=80" 
                                         alt="Student" 
                                         class="w-20 h-20 rounded-full">
                                    <div>
                                        <h4 class="text-2xl font-bold">أحمد علي</h4>
                                        <p class="text-gray-600">طالب - هندسة الحاسوب</p>
                                        <div class="flex text-yellow-400 mt-1">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-xl leading-relaxed text-gray-700">
                                    "النظام سهل الاستخدام جداً! استطعت التسجيل في المقررات والتحقق من درجاتي بكل سهولة. واجهة المستخدم رائعة ومتجاوبة مع الهاتف."
                                </p>
                            </div>
                        </div>

                        <!-- Testimonial 2 -->
                        <div class="w-full flex-shrink-0 px-4">
                            <div class="bg-white text-gray-800 rounded-2xl p-8 shadow-2xl max-w-4xl mx-auto">
                                <div class="flex items-center gap-4 mb-6">
                                    <img src="https://ui-avatars.com/api/?name=Fatima+Hassan&background=0891b2&color=fff&size=80" 
                                         alt="Administrator" 
                                         class="w-20 h-20 rounded-full">
                                    <div>
                                        <h4 class="text-2xl font-bold">فاطمة حسن</h4>
                                        <p class="text-gray-600">موظفة القبول والتسجيل</p>
                                        <div class="flex text-yellow-400 mt-1">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-xl leading-relaxed text-gray-700">
                                    "وفر علينا النظام الكثير من الوقت والجهد. إدارة طلبات القبول أصبحت أسرع بكثير، والتقارير دقيقة وشاملة."
                                </p>
                            </div>
                        </div>

                        <!-- Testimonial 3 -->
                        <div class="w-full flex-shrink-0 px-4">
                            <div class="bg-white text-gray-800 rounded-2xl p-8 shadow-2xl max-w-4xl mx-auto">
                                <div class="flex items-center gap-4 mb-6">
                                    <img src="https://ui-avatars.com/api/?name=Khalid+Omar&background=10b981&color=fff&size=80" 
                                         alt="Faculty" 
                                         class="w-20 h-20 rounded-full">
                                    <div>
                                        <h4 class="text-2xl font-bold">خالد عمر</h4>
                                        <p class="text-gray-600">عضو هيئة تدريس - علوم الحاسب</p>
                                        <div class="flex text-yellow-400 mt-1">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-xl leading-relaxed text-gray-700">
                                    "إدخال الدرجات أصبح سهلاً جداً، وإمكانية استيراد CSV وفرت عليّ الكثير. النظام احترافي وموثوق."
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carousel Navigation -->
                <div class="flex justify-center gap-3 mt-8">
                    <button class="testimonial-dot w-3 h-3 rounded-full bg-white opacity-50 hover:opacity-100 transition" data-index="0"></button>
                    <button class="testimonial-dot w-3 h-3 rounded-full bg-white opacity-50 hover:opacity-100 transition" data-index="1"></button>
                    <button class="testimonial-dot w-3 h-3 rounded-full bg-white opacity-50 hover:opacity-100 transition" data-index="2"></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section id="stats" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="gradient-text">إحصائيات النظام</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    أرقام تعكس نجاح النظام وثقة المستخدمين
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Stat 1 -->
                <div class="text-center p-8 bg-gradient-to-br from-blue-50 to-white rounded-2xl shadow-lg hover-scale fade-in">
                    <i class="fas fa-users text-blue-600 text-5xl mb-4"></i>
                    <p class="text-5xl font-bold mb-2">
                        <span class="counter gradient-text" data-target="5000">0</span>+
                    </p>
                    <p class="text-gray-600 text-lg">طالب مسجل</p>
                </div>

                <!-- Stat 2 -->
                <div class="text-center p-8 bg-gradient-to-br from-green-50 to-white rounded-2xl shadow-lg hover-scale fade-in" style="animation-delay: 0.1s;">
                    <i class="fas fa-smile text-green-600 text-5xl mb-4"></i>
                    <p class="text-5xl font-bold mb-2">
                        <span class="counter gradient-text" data-target="98">0</span>%
                    </p>
                    <p class="text-gray-600 text-lg">نسبة الرضا</p>
                </div>

                <!-- Stat 3 -->
                <div class="text-center p-8 bg-gradient-to-br from-purple-50 to-white rounded-2xl shadow-lg hover-scale fade-in" style="animation-delay: 0.2s;">
                    <i class="fas fa-leaf text-purple-600 text-5xl mb-4"></i>
                    <p class="text-5xl font-bold mb-2">
                        <span class="counter gradient-text" data-target="75">0</span>%
                    </p>
                    <p class="text-gray-600 text-lg">تقليل الأوراق</p>
                </div>

                <!-- Stat 4 -->
                <div class="text-center p-8 bg-gradient-to-br from-cyan-50 to-white rounded-2xl shadow-lg hover-scale fade-in" style="animation-delay: 0.3s;">
                    <i class="fas fa-clipboard-check text-cyan-600 text-5xl mb-4"></i>
                    <p class="text-5xl font-bold mb-2">
                        <span class="counter gradient-text" data-target="1000">0</span>+
                    </p>
                    <p class="text-gray-600 text-lg">تسجيل يومي</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="cta" class="py-20 gradient-bg">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center text-white fade-in">
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6">
                    هل أنت مستعد لتحويل تجربتك الأكاديمية؟
                </h2>
                <p class="text-xl md:text-2xl mb-10 opacity-90">
                    انضم إلى جامعة النصر التقنية واختبر نظام القبول والتسجيل المتطور
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="{{ route('applicant.create') }}" class="px-10 py-5 bg-white text-blue-600 rounded-lg text-xl font-bold hover:shadow-2xl transition transform hover:scale-105">
                        <i class="fas fa-rocket ml-2"></i>
                        قدّم الآن
                    </a>
                    <a href="#contact" class="px-10 py-5 bg-transparent border-2 border-white text-white rounded-lg text-xl font-bold hover:bg-white hover:text-blue-600 transition">
                        <i class="fas fa-phone ml-2"></i>
                        اتصل بنا
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-900 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <!-- University Info -->
                <div>
                    <div class="flex items-center space-x-3 space-x-reverse mb-4">
                        <img src="{{ asset('logo/logo.png') }}" 
                             alt="جامعة النصر التقنية" 
                             class="h-12 w-auto object-contain bg-white rounded-lg p-1">
                        <h3 class="text-xl font-bold">جامعة النصر التقنية</h3>
                    </div>
                    <p class="text-gray-400 mb-6">
                        تعليم متميز، تقنية حديثة، مستقبل مشرق
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-6">روابط سريعة</h4>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition">الرئيسية</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-white transition">المميزات</a></li>
                        <li><a href="#how-it-works" class="text-gray-400 hover:text-white transition">كيف يعمل</a></li>
                        <li><a href="{{ route('staff.login') }}" class="text-gray-400 hover:text-white transition">تسجيل الدخول</a></li>
                        <li><a href="{{ route('applicant.create') }}" class="text-gray-400 hover:text-white transition">التقديم</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-bold mb-6">معلومات الاتصال</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-blue-400 mt-1"></i>
                            <span class="text-gray-400">شارع الجامعة، المدينة<br>الرمز البريدي 12345</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-phone text-blue-400"></i>
                            <span class="text-gray-400" dir="ltr">+249 11 234 5678</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-envelope text-blue-400"></i>
                            <span class="text-gray-400">info@alnasr.edu.sa</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-clock text-blue-400"></i>
                            <span class="text-gray-400">الأحد - الخميس: 8 صباحاً - 4 مساءً</span>
                        </li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h4 class="text-lg font-bold mb-6">اشترك في نشرتنا</h4>
                    <p class="text-gray-400 mb-4">احصل على آخر الأخبار والتحديثات</p>
                    <form class="space-y-3">
                        <input type="email" placeholder="بريدك الإلكتروني" class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:border-blue-600 focus:outline-none">
                        <button type="submit" class="w-full px-4 py-3 bg-gradient-to-l from-blue-600 to-cyan-600 text-white rounded-lg font-bold hover:shadow-lg transition">
                            <i class="fas fa-paper-plane ml-2"></i>
                            اشترك الآن
                        </button>
                    </form>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-400">
                    &copy; 2025 جامعة النصر التقنية - جميع الحقوق محفوظة
                </p>
                <p class="text-gray-500 text-sm mt-2">
                    تم التطوير بواسطة فريق تقنية المعلومات
                </p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button id="scroll-top" class="fixed bottom-8 left-8 w-14 h-14 bg-gradient-to-br from-blue-600 to-cyan-600 text-white rounded-full shadow-2xl opacity-0 transform translate-y-10 hover:scale-110 transition z-50" style="display: none;">
        <i class="fas fa-arrow-up text-xl"></i>
    </button>

    <!-- Scripts -->
    <script>
        // Loading Screen
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('loading-screen').style.display = 'none';
            }, 1000);
        });

        // Header Scroll Effect
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                header.classList.add('bg-white', 'shadow-md');
            } else {
                header.classList.remove('bg-white', 'shadow-md');
            }
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
            const icon = mobileMenuBtn.querySelector('i');
            if (mobileMenu.classList.contains('open')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    // Close mobile menu if open
                    mobileMenu.classList.remove('open');
                    mobileMenuBtn.querySelector('i').classList.remove('fa-times');
                    mobileMenuBtn.querySelector('i').classList.add('fa-bars');
                }
            });
        });

        // Fade In on Scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Counter Animation
        const counters = document.querySelectorAll('.counter');
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target'));
                    const duration = 2000; // 2 seconds
                    const increment = target / (duration / 16); // 60fps
                    let current = 0;

                    const updateCounter = () => {
                        current += increment;
                        if (current < target) {
                            counter.textContent = Math.floor(current);
                            requestAnimationFrame(updateCounter);
                        } else {
                            counter.textContent = target;
                        }
                    };

                    updateCounter();
                    counterObserver.unobserve(counter);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => {
            counterObserver.observe(counter);
        });

        // Testimonials Carousel
        const track = document.getElementById('testimonials-track');
        const dots = document.querySelectorAll('.testimonial-dot');
        let currentIndex = 0;

        function updateCarousel(index) {
            currentIndex = index;
            track.style.transform = `translateX(${index * 100}%)`;
            dots.forEach((dot, i) => {
                if (i === index) {
                    dot.classList.remove('opacity-50');
                    dot.classList.add('opacity-100');
                } else {
                    dot.classList.remove('opacity-100');
                    dot.classList.add('opacity-50');
                }
            });
        }

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                const index = parseInt(dot.getAttribute('data-index'));
                updateCarousel(index);
            });
        });

        // Auto-slide
        setInterval(() => {
            currentIndex = (currentIndex + 1) % 3;
            updateCarousel(currentIndex);
        }, 5000);

        // Initialize first dot
        updateCarousel(0);

        // Scroll to Top Button
        const scrollTopBtn = document.getElementById('scroll-top');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 500) {
                scrollTopBtn.style.display = 'flex';
                setTimeout(() => {
                    scrollTopBtn.classList.add('show');
                }, 10);
            } else {
                scrollTopBtn.classList.remove('show');
                setTimeout(() => {
                    if (!scrollTopBtn.classList.contains('show')) {
                        scrollTopBtn.style.display = 'none';
                    }
                }, 300);
            }
        });

        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Lazy Loading Images
        const images = document.querySelectorAll('img[loading="lazy"]');
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.src; // Trigger loading
                    imageObserver.unobserve(img);
                }
            });
        });

        images.forEach(img => {
            imageObserver.observe(img);
        });
    </script>
</body>
</html>

