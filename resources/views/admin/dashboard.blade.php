<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>لوحة التحكم - {{ config('app.name') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        .gradient-blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .gradient-green {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .gradient-orange {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .gradient-purple {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        
        .gradient-pink {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .stat-card {
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
            pointer-events: none;
        }
        
        .icon-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .icon-wrapper::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: inherit;
            border-radius: inherit;
            opacity: 0.3;
            filter: blur(10px);
            z-index: -1;
        }
        
        .sidebar-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .sidebar-link::before {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 0;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            border-radius: 0 4px 4px 0;
            transition: height 0.3s ease;
        }
        
        .sidebar-link:hover::before,
        .sidebar-link.active::before {
            height: 70%;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .animate-slide {
            animation: slideInRight 0.5s ease-out;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .sidebar-dark .sidebar-link {
            position: relative;
        }
        
        .sidebar-dark .sidebar-link::before {
            display: none;
        }
        
        /* Sidebar Responsive */
        .sidebar {
            transition: transform 0.3s ease-in-out;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                right: 0;
                height: 100vh;
                transform: translateX(100%);
                z-index: 50;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
        }
        
        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 40;
            transition: opacity 0.3s ease-in-out;
        }
        
        .overlay.active {
            display: block;
        }
        
        @media (min-width: 769px) {
            .sidebar {
                position: relative;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50">
    <!-- Overlay for mobile -->
    <div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar sidebar-dark w-80 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 shadow-2xl flex flex-col overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 40px 40px;"></div>
            </div>
            
            <!-- Logo -->
            <div class="relative p-6 border-b border-slate-700/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4 space-x-reverse">
                        <div class="relative">
                            <div class="w-14 h-14 gradient-blue rounded-2xl flex items-center justify-center shadow-2xl icon-wrapper transform hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                                </svg>
                            </div>
                            <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 rounded-full border-2 border-slate-900 animate-pulse"></div>
                        </div>
                        <div>
                            <h1 class="text-2xl font-black text-white tracking-tight">جامعة النصر</h1>
                            <p class="text-xs text-slate-400 font-medium mt-0.5">لوحة التحكم الإدارية</p>
                        </div>
                    </div>
                    
                    <!-- Close button for mobile -->
                    <button onclick="toggleSidebar()" class="md:hidden text-white hover:bg-slate-700/50 p-2 rounded-lg transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

        <!-- Navigation -->
            <nav class="relative flex-1 p-4 space-y-1.5 overflow-y-auto custom-scrollbar">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link active group flex items-center px-4 py-3.5 text-sm font-bold text-white gradient-blue rounded-2xl shadow-lg transform hover:scale-105 transition-all duration-300">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center ml-3 group-hover:bg-white/30 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                    </div>
                    <span>الرئيسية</span>
                    <svg class="w-4 h-4 mr-auto opacity-0 group-hover:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </a>

                <!-- Section: الإدارة الأكاديمية -->
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">الإدارة الأكاديمية</p>
                </div>

                <a href="{{ route('admin.departments.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
                    <div class="w-10 h-10 bg-indigo-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-indigo-500/20 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <span>الأقسام</span>
                    @php
                        $departmentsCount = \App\Models\Department::count();
                    @endphp
                    <span class="mr-auto bg-indigo-500/20 text-indigo-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $departmentsCount }}</span>
                </a>

                <a href="{{ route('admin.programs.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
                    <div class="w-10 h-10 bg-purple-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-purple-500/20 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span>البرامج الأكاديمية</span>
                    @php
                        $programsCount = \App\Models\Program::count();
                    @endphp
                    <span class="mr-auto bg-purple-500/20 text-purple-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $programsCount }}</span>
                </a>

                <a href="{{ route('admin.courses.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
                    <div class="w-10 h-10 bg-pink-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-pink-500/20 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span>المقررات الدراسية</span>
                    @php
                        $coursesCount = \App\Models\Course::count();
                    @endphp
                    <span class="mr-auto bg-pink-500/20 text-pink-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $coursesCount }}</span>
                </a>

                <a href="{{ route('admin.terms.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
                    <div class="w-10 h-10 bg-blue-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-blue-500/20 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span>الفصول الدراسية</span>
                    @php
                        $termsCount = \App\Models\Term::count();
                    @endphp
                    <span class="mr-auto bg-blue-500/20 text-blue-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $termsCount }}</span>
                </a>

                <!-- Section: التقارير والإحصائيات -->
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">التقارير والإحصائيات</p>
                </div>

                <a href="{{ route('admin.reports.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
                    <div class="w-10 h-10 bg-green-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-green-500/20 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span>التقارير</span>
                </a>

                <a href="{{ route('admin.audit-logs.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
                    <div class="w-10 h-10 bg-orange-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-orange-500/20 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    <span>سجل العمليات</span>
                </a>
        </nav>

            <!-- User Profile -->
            <div class="relative p-4 border-t border-slate-700/50">
                <div class="flex items-center space-x-3 space-x-reverse p-4 rounded-2xl bg-gradient-to-r from-indigo-600/20 to-purple-600/20 backdrop-blur-sm border border-indigo-500/20 hover:border-indigo-500/40 transition-all duration-300 group">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center text-white font-black text-lg shadow-xl group-hover:scale-110 transition-transform duration-300">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="absolute -bottom-0.5 -right-0.5 w-4 h-4 bg-green-500 rounded-full border-2 border-slate-900 animate-pulse"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 font-medium">مدير النظام</p>
                    </div>
                        <form method="POST" action="{{ route('staff.logout') }}">
                            @csrf
                        <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-500/10 text-red-400 hover:bg-red-500/20 hover:text-red-300 transition-all duration-300 group/btn">
                            <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            </button>
                        </form>
                    </div>
                </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="glass-effect shadow-sm px-6 py-4 sticky top-0 z-40">
                <div class="flex items-center justify-between">
                    <!-- Hamburger Menu Button -->
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-gray-900 p-2 rounded-lg hover:bg-gray-100 transition-colors ml-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    
                    <div class="flex-1 max-w-md">
                        <div class="relative">
                            <input type="text" placeholder="ابحث عن أي شيء..." class="w-full pr-12 pl-4 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm">
                            <svg class="w-5 h-5 text-gray-400 absolute right-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
            </div>

                    <div class="flex items-center space-x-4 space-x-reverse mr-6">
                        <button class="relative p-2.5 text-gray-600 hover:bg-white rounded-xl transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-red-500 rounded-full ring-2 ring-white"></span>
                        </button>

                        <div class="flex items-center space-x-3 space-x-reverse bg-white px-4 py-2 rounded-xl shadow-sm">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=667eea&color=fff&bold=true" alt="User" class="w-10 h-10 rounded-full ring-2 ring-indigo-100">
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">مدير النظام</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <div class="max-w-7xl mx-auto">
                    <!-- Welcome Section -->
                    <div class="mb-8 animate-slide">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">مرحباً بك، {{ Auth::user()->name }} 👋</h1>
                        <p class="text-gray-600">إليك نظرة سريعة على أداء النظام اليوم</p>
                </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Card 1 -->
                        <div class="stat-card gradient-blue rounded-2xl p-6 text-white shadow-xl card-hover animate-slide">
                            <div class="flex items-center justify-between mb-4">
                                <div class="icon-wrapper w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium opacity-90">إجمالي الطلاب</p>
                                    <p class="text-3xl font-bold mt-1">{{ $todayStats['total_sales'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                                </svg>
                                <span class="opacity-90">{{ abs($todayStats['sales_trend']) }}% من الأمس</span>
                            </div>
            </div>

                        <!-- Card 2 -->
                        <div class="stat-card gradient-green rounded-2xl p-6 text-white shadow-xl card-hover animate-slide" style="animation-delay: 0.1s">
                            <div class="flex items-center justify-between mb-4">
                                <div class="icon-wrapper w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                                    </svg>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium opacity-90">التسجيلات</p>
                                    <p class="text-3xl font-bold mt-1">{{ $todayStats['total_orders'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                                </svg>
                                <span class="opacity-90">{{ abs($todayStats['orders_trend']) }}% من الأمس</span>
                    </div>
                </div>

                        <!-- Card 3 -->
                        <div class="stat-card gradient-orange rounded-2xl p-6 text-white shadow-xl card-hover animate-slide" style="animation-delay: 0.2s">
                            <div class="flex items-center justify-between mb-4">
                                <div class="icon-wrapper w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium opacity-90">المقررات النشطة</p>
                                    <p class="text-3xl font-bold mt-1">{{ $todayStats['products_sold'] }}</p>
                            </div>
                        </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="opacity-90">جميع المقررات نشطة</span>
                            </div>
                    </div>

                        <!-- Card 4 -->
                        <div class="stat-card gradient-purple rounded-2xl p-6 text-white shadow-xl card-hover animate-slide" style="animation-delay: 0.3s">
                            <div class="flex items-center justify-between mb-4">
                                <div class="icon-wrapper w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                </svg>
                            </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium opacity-90">مستخدمون جدد</p>
                                    <p class="text-3xl font-bold mt-1">{{ $todayStats['new_customers'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                                </svg>
                                <span class="opacity-90">نمو مستمر</span>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <!-- Revenue Chart -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">التسجيلات الأسبوعية</h3>
                                    <p class="text-sm text-gray-500 mt-1">إحصائيات هذا الأسبوع</p>
                                </div>
                                <button class="px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-xl hover:bg-indigo-100 transition-all">
                                    تصدير
                                </button>
                            </div>
                            <div class="chart-container">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>

                        <!-- Satisfaction Chart -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">أداء الطلاب</h3>
                                    <p class="text-sm text-gray-500 mt-1">المعدلات الأكاديمية</p>
                                </div>
                                <div class="flex items-center space-x-2 space-x-reverse text-xs">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-blue-500 rounded-full ml-1"></div>
                                        <span class="text-gray-600">ممتاز</span>
                                    </div>
                        <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full ml-1"></div>
                                        <span class="text-gray-600">جيد جداً</span>
                                    </div>
                                </div>
                            </div>
                            <div class="chart-container">
                                <canvas id="satisfactionChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Top Courses -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">أفضل المقررات</h3>
                            <div class="space-y-4">
                                @forelse($topProducts as $product)
                                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-gray-50 to-transparent rounded-xl hover:from-indigo-50 transition-all">
                                    <div class="flex items-center flex-1">
                                        <div class="w-10 h-10 gradient-blue rounded-xl flex items-center justify-center text-white font-bold ml-3">
                                            {{ $product['rank'] }}
                            </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold text-gray-900">{{ $product['name'] }}</p>
                                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                                @php $width = min(100, $product['popularity']) . '%'; @endphp
                                                <div class="gradient-blue h-2 rounded-full transition-all" style="width: {{ $width }}"></div>
                            </div>
                        </div>
                    </div>
                                    <span class="text-sm font-bold text-indigo-600 mr-3">{{ $product['sales'] }}</span>
                                </div>
                                @empty
                                <div class="text-center py-8">
                                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                    <p class="text-gray-500 text-sm">لا توجد بيانات متاحة</p>
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Departments Distribution -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">توزيع الأقسام</h3>
                            <div class="space-y-4">
                                @forelse($salesByCountry as $dept)
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-gray-700">{{ $dept['name'] }}</span>
                                        <span class="text-sm font-bold text-gray-900">{{ $dept['count'] }} طالب</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        @php 
                                            $maxCount = $salesByCountry->max('count');
                                            $percentage = $maxCount > 0 ? ($dept['count'] / $maxCount * 100) : 0;
                                            $widthPercent = $percentage . '%';
                                        @endphp
                                        <div class="gradient-blue h-2.5 rounded-full transition-all" style="width: {{ $widthPercent }}"></div>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-8">
                                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <p class="text-gray-500 text-sm">لا توجد أقسام</p>
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">إحصائيات سريعة</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-transparent rounded-xl">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center ml-3">
                                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">إجمالي الطلاب</span>
                    </div>
                                    <span class="text-lg font-bold text-gray-900">{{ \App\Models\Student::count() }}</span>
                </div>

                                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-transparent rounded-xl">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center ml-3">
                                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                                </svg>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">إجمالي المقررات</span>
                                    </div>
                                    <span class="text-lg font-bold text-gray-900">{{ \App\Models\Course::count() }}</span>
                                </div>

                                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-transparent rounded-xl">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center ml-3">
                                            <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                                <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"/>
                                </svg>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">أعضاء هيئة التدريس</span>
                                    </div>
                                    <span class="text-lg font-bold text-gray-900">{{ \App\Models\Faculty::count() }}</span>
                                </div>

                                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-pink-50 to-transparent rounded-xl">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center ml-3">
                                            <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">الفصول الدراسية</span>
                                    </div>
                                    <span class="text-lg font-bold text-gray-900">{{ \App\Models\Term::count() }}</span>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    </div>

    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueGradient1 = revenueCtx.createLinearGradient(0, 0, 0, 300);
        revenueGradient1.addColorStop(0, 'rgba(102, 126, 234, 0.8)');
        revenueGradient1.addColorStop(1, 'rgba(118, 75, 162, 0.8)');
        
        const revenueGradient2 = revenueCtx.createLinearGradient(0, 0, 0, 300);
        revenueGradient2.addColorStop(0, 'rgba(67, 233, 123, 0.8)');
        revenueGradient2.addColorStop(1, 'rgba(56, 249, 215, 0.8)');

        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت', 'الأحد'],
                datasets: [{
                    label: 'تسجيلات مكتملة',
                    data: [12, 19, 15, 25, 22, 30, 28],
                    backgroundColor: revenueGradient1,
                    borderRadius: 10,
                    borderSkipped: false,
                }, {
                    label: 'تسجيلات قيد المعالجة',
                    data: [8, 11, 13, 15, 12, 18, 16],
                    backgroundColor: revenueGradient2,
                    borderRadius: 10,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: {
                                family: 'Cairo',
                                size: 12
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                family: 'Cairo'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Cairo'
                            }
                        }
                    }
                }
            }
        });

        // Satisfaction Chart
        const satisfactionCtx = document.getElementById('satisfactionChart').getContext('2d');
        const satisfactionGradient1 = satisfactionCtx.createLinearGradient(0, 0, 0, 300);
        satisfactionGradient1.addColorStop(0, 'rgba(102, 126, 234, 0.2)');
        satisfactionGradient1.addColorStop(1, 'rgba(102, 126, 234, 0)');
        
        const satisfactionGradient2 = satisfactionCtx.createLinearGradient(0, 0, 0, 300);
        satisfactionGradient2.addColorStop(0, 'rgba(67, 233, 123, 0.2)');
        satisfactionGradient2.addColorStop(1, 'rgba(67, 233, 123, 0)');

        new Chart(satisfactionCtx, {
            type: 'line',
            data: {
                labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو'],
                datasets: [{
                    label: 'معدل ممتاز (3.5+)',
                    data: [30, 35, 32, 38, 42, 45],
                    borderColor: '#667eea',
                    backgroundColor: satisfactionGradient1,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                }, {
                    label: 'معدل جيد جداً (3.0+)',
                    data: [35, 40, 38, 45, 50, 55],
                    borderColor: '#43e97b',
                    backgroundColor: satisfactionGradient2,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#43e97b',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: {
                                family: 'Cairo',
                                size: 12
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                family: 'Cairo'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Cairo'
                            }
                        }
                    }
                }
            }
        });
        
        // Sidebar Toggle Function
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            
            // Prevent body scroll when sidebar is open on mobile
            if (sidebar.classList.contains('open')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }
        
        // Close sidebar when clicking on a link (mobile only)
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        setTimeout(() => {
                            toggleSidebar();
                        }, 200);
                    }
                });
            });
            
            // Close sidebar on window resize if it's open
            window.addEventListener('resize', function() {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });
    </script>
</body>
</html>
