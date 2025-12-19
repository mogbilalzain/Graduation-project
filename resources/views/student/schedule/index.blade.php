@extends('layouts.student-layout')

@section('title', 'الجدول الدراسي')

@section('content')
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">الجدول الدراسي</h1>
            <p class="text-sm text-gray-600 mt-1">
                {{ $currentTerm->name }} - {{ $currentTerm->year }}
            </p>
        </div>
        <div class="flex items-center space-x-2 space-x-reverse">
            <a href="{{ route('student.schedule.export-pdf') }}" 
               class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition-colors flex items-center">
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                تصدير PDF
            </a>
            <a href="{{ route('student.schedule.export-ics') }}" 
               class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold rounded-lg transition-colors flex items-center">
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                تصدير للتقويم
            </a>
        </div>
    </div>

    @if($enrollments->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-xl font-bold text-gray-900 mb-2">لا يوجد جدول دراسي</h3>
            <p class="text-gray-600 mb-6">لم تسجل في أي مقررات بعد</p>
            <a href="{{ route('student.registration.index') }}" 
               class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                سجل في المقررات
            </a>
        </div>
    @else
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <!-- Total Credits -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-semibold opacity-90">إجمالي الوحدات</h3>
                    <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ $totalCredits }}</p>
                <p class="text-sm opacity-80 mt-1">وحدة دراسية</p>
            </div>

            <!-- Total Courses -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-semibold opacity-90">عدد المقررات</h3>
                    <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ $enrollments->count() }}</p>
                <p class="text-sm opacity-80 mt-1">مقرر دراسي</p>
            </div>

            <!-- Study Hours -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-semibold opacity-90">ساعات الدراسة</h3>
                    <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ $breakdown['total'] }}</p>
                <p class="text-sm opacity-80 mt-1">
                    نظري: {{ $breakdown['theory'] }} | عملي: {{ $breakdown['lab'] }}
                </p>
            </div>
        </div>

        <!-- Conflicts Warning -->
        @if(count($conflicts) > 0)
            <div class="bg-red-50 border-r-4 border-red-500 p-4 rounded-lg mb-6">
                <div class="flex">
                    <svg class="w-6 h-6 text-red-500 ml-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h4 class="text-red-800 font-bold mb-2">تحذير: يوجد تعارض في الجدول!</h4>
                        @foreach($conflicts as $conflict)
                            <p class="text-red-700 text-sm">
                                • تعارض بين {{ $conflict['course1']->code }} و {{ $conflict['course2']->code }} 
                                يوم {{ ucfirst($conflict['day']) }}
                            </p>
                        @endforeach>
                    </div>
                </div>
            </div>
        @endif

        <!-- Weekly Schedule -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    الجدول الأسبوعي
                </h2>
            </div>

            <div class="p-6">
                @php
                    $arabicDays = [
                        'saturday' => 'السبت',
                        'sunday' => 'الأحد',
                        'monday' => 'الاثنين',
                        'tuesday' => 'الثلاثاء',
                        'wednesday' => 'الأربعاء',
                        'thursday' => 'الخميس',
                        'friday' => 'الجمعة',
                    ];
                    
                    $dayStyles = [
                        'saturday' => [
                            'bg' => 'bg-blue-50',
                            'border' => 'border-blue-200',
                            'text' => 'text-blue-900',
                            'icon' => 'text-blue-600',
                            'secondary' => 'text-blue-700',
                        ],
                        'sunday' => [
                            'bg' => 'bg-green-50',
                            'border' => 'border-green-200',
                            'text' => 'text-green-900',
                            'icon' => 'text-green-600',
                            'secondary' => 'text-green-700',
                        ],
                        'monday' => [
                            'bg' => 'bg-purple-50',
                            'border' => 'border-purple-200',
                            'text' => 'text-purple-900',
                            'icon' => 'text-purple-600',
                            'secondary' => 'text-purple-700',
                        ],
                        'tuesday' => [
                            'bg' => 'bg-orange-50',
                            'border' => 'border-orange-200',
                            'text' => 'text-orange-900',
                            'icon' => 'text-orange-600',
                            'secondary' => 'text-orange-700',
                        ],
                        'wednesday' => [
                            'bg' => 'bg-pink-50',
                            'border' => 'border-pink-200',
                            'text' => 'text-pink-900',
                            'icon' => 'text-pink-600',
                            'secondary' => 'text-pink-700',
                        ],
                        'thursday' => [
                            'bg' => 'bg-indigo-50',
                            'border' => 'border-indigo-200',
                            'text' => 'text-indigo-900',
                            'icon' => 'text-indigo-600',
                            'secondary' => 'text-indigo-700',
                        ],
                        'friday' => [
                            'bg' => 'bg-gray-50',
                            'border' => 'border-gray-200',
                            'text' => 'text-gray-900',
                            'icon' => 'text-gray-600',
                            'secondary' => 'text-gray-700',
                        ],
                    ];
                @endphp

                <div class="space-y-6">
                    @foreach(['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday'] as $day)
                        @if(count($scheduleByDay[$day]) > 0)
                            <div class="border-2 border-gray-200 rounded-xl overflow-hidden">
                                <div class="{{ $dayStyles[$day]['bg'] }} px-4 py-3 border-b-2 {{ $dayStyles[$day]['border'] }}">
                                    <h3 class="font-bold {{ $dayStyles[$day]['text'] }} flex items-center">
                                        <svg class="w-5 h-5 ml-2 {{ $dayStyles[$day]['icon'] }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $arabicDays[$day] }}
                                        <span class="mr-auto text-sm font-normal {{ $dayStyles[$day]['secondary'] }}">
                                            ({{ count($scheduleByDay[$day]) }} محاضرات)
                                        </span>
                                    </h3>
                                </div>
                                
                                <div class="p-4 space-y-3">
                                    @foreach($scheduleByDay[$day] as $item)
                                        @php
                                            $enrollment = $item['enrollment'];
                                            $schedule = $item['schedule'];
                                            $course = $enrollment->courseSection->course;
                                            $section = $enrollment->courseSection;
                                        @endphp
                                        
                                        <div class="bg-gradient-to-r from-gray-50 to-white border-2 border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <div class="flex items-center mb-2">
                                                        <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full">
                                                            {{ $course->code }}
                                                        </span>
                                                        <span class="mr-2 px-2 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded">
                                                            القسم {{ $section->section_number }}
                                                        </span>
                                                        @if($course->type === 'elective')
                                                            <span class="mr-2 px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded">
                                                                اختياري
                                                            </span>
                                                        @endif
                                                    </div>
                                                    
                                                    <h4 class="text-lg font-bold text-gray-900 mb-1">
                                                        {{ $course->name }}
                                                    </h4>
                                                    
                                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm text-gray-600 mt-3">
                                                        <div class="flex items-center">
                                                            <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                            </svg>
                                                            <span class="font-semibold">
                                                                {{ date('H:i', strtotime($schedule->start_time)) }} - 
                                                                {{ date('H:i', strtotime($schedule->end_time)) }}
                                                            </span>
                                                        </div>
                                                        
                                                        <div class="flex items-center">
                                                            <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                            </svg>
                                                            <span>{{ $schedule->room ?? 'غير محدد' }}</span>
                                                        </div>
                                                        
                                                        <div class="flex items-center">
                                                            <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                            </svg>
                                                            <span>{{ $section->instructor->user->name ?? 'غير محدد' }}</span>
                                                        </div>
                                                        
                                                        <div class="flex items-center">
                                                            <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                            </svg>
                                                            <span>{{ $course->credits }} وحدات</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- View Options -->
        <div class="mt-6 bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">خيارات العرض الأخرى</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('student.schedule.calendar') }}" 
                   class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-2 border-blue-200 rounded-lg hover:shadow-md transition-all group">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center ml-4 group-hover:bg-blue-200 transition-colors">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">عرض التقويم</h4>
                            <p class="text-sm text-gray-600">جدول تفاعلي بنمط التقويم</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>

                <a href="{{ route('student.schedule.timeline') }}" 
                   class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-pink-50 border-2 border-purple-200 rounded-lg hover:shadow-md transition-all group">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center ml-4 group-hover:bg-purple-200 transition-colors">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">عرض اليوم</h4>
                            <p class="text-sm text-gray-600">جدول اليوم الحالي فقط</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            </div>
        </div>
    @endif
@endsection

