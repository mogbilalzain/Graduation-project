@extends('layouts.student-layout')

@section('title', 'الدرجات والتقدم الأكاديمي')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">الدرجات والتقدم الأكاديمي</h1>
        <p class="text-sm text-gray-600 mt-1">عرض درجاتك ومعدلك التراكمي</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <!-- Cumulative GPA -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-semibold opacity-90">المعدل التراكمي</h3>
                <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <p class="text-4xl font-bold">{{ number_format($stats['cumulative_gpa'], 2) }}</p>
            <p class="text-sm opacity-80 mt-1">من 4.00</p>
        </div>

        <!-- Credits Earned -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-semibold opacity-90">الوحدات المكتسبة</h3>
                <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-4xl font-bold">{{ $stats['total_credits_earned'] }}</p>
            <p class="text-sm opacity-80 mt-1">وحدة دراسية</p>
        </div>

        <!-- Credits Attempted -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-semibold opacity-90">الوحدات المحاولة</h3>
                <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <p class="text-4xl font-bold">{{ $stats['total_credits_attempted'] }}</p>
            <p class="text-sm opacity-80 mt-1">وحدة دراسية</p>
        </div>

        <!-- Completion Rate -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-semibold opacity-90">نسبة الإنجاز</h3>
                <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <p class="text-4xl font-bold">{{ number_format($stats['completion_rate'], 1) }}%</p>
            <p class="text-sm opacity-80 mt-1">معدل النجاح</p>
        </div>
    </div>

    <!-- Academic Standing -->
    @php
        $standingStyles = [
            'green' => ['bg' => 'bg-green-50', 'border' => 'border-green-500', 'title' => 'text-green-900', 'text' => 'text-green-800'],
            'blue' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-500', 'title' => 'text-blue-900', 'text' => 'text-blue-800'],
            'yellow' => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-500', 'title' => 'text-yellow-900', 'text' => 'text-yellow-800'],
            'orange' => ['bg' => 'bg-orange-50', 'border' => 'border-orange-500', 'title' => 'text-orange-900', 'text' => 'text-orange-800'],
            'red' => ['bg' => 'bg-red-50', 'border' => 'border-red-500', 'title' => 'text-red-900', 'text' => 'text-red-800'],
        ];
        $currentStyle = $standingStyles[$academicStanding['color']] ?? $standingStyles['blue'];
    @endphp
    
    <div class="mb-6 {{ $currentStyle['bg'] }} border-r-4 {{ $currentStyle['border'] }} p-4 rounded-lg">
        <div class="flex items-center">
            <span class="text-2xl ml-3">{{ $academicStanding['icon'] }}</span>
            <div>
                <h3 class="{{ $currentStyle['title'] }} font-bold">
                    الوضع الأكاديمي: {{ $academicStanding['label'] }}
                </h3>
                <p class="{{ $currentStyle['text'] }} text-sm">
                    {{ $academicStanding['description'] }}
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Grades Section -->
        <div class="lg:col-span-2">
            <!-- Filter -->
            <div class="bg-white rounded-xl shadow-md p-4 mb-6">
                <form method="GET" action="{{ route('student.grades.index') }}" class="flex items-center gap-4">
                    <div class="flex-1">
                        <label for="term_id" class="block text-sm font-semibold text-gray-700 mb-2">تصفية حسب الفصل الدراسي:</label>
                        <select name="term_id" id="term_id" onchange="this.form.submit()"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all" {{ request('term_id') == 'all' ? 'selected' : '' }}>جميع الفصول</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                                    {{ $term->name }} - {{ $term->year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>

            @if($enrollments->isEmpty())
                <!-- Empty State -->
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">لا توجد درجات</h3>
                    <p class="text-gray-600">لم تكمل أي مقررات بعد</p>
                </div>
            @else
                <!-- Grades List -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">الدرجات حسب المقرر</h2>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @foreach($enrollments as $enrollment)
                            @php
                                $course = $enrollment->courseSection->course;
                                $term = $enrollment->courseSection->term;
                                
                                // Determine grade color and styles
                                $gradeColor = 'gray';
                                if ($enrollment->grade_points >= 3.70) {
                                    $gradeColor = 'green';
                                    $gradeStyles = ['badge' => 'bg-green-100 text-green-800', 'number' => 'text-green-600'];
                                } elseif ($enrollment->grade_points >= 3.00) {
                                    $gradeColor = 'blue';
                                    $gradeStyles = ['badge' => 'bg-blue-100 text-blue-800', 'number' => 'text-blue-600'];
                                } elseif ($enrollment->grade_points >= 2.00) {
                                    $gradeColor = 'yellow';
                                    $gradeStyles = ['badge' => 'bg-yellow-100 text-yellow-800', 'number' => 'text-yellow-600'];
                                } else {
                                    $gradeColor = 'red';
                                    $gradeStyles = ['badge' => 'bg-red-100 text-red-800', 'number' => 'text-red-600'];
                                }
                            @endphp
                            
                            <div class="p-6 hover:bg-gray-50 transition-colors">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-2">
                                            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full">
                                                {{ $course->code }}
                                            </span>
                                            <span class="mr-2 px-2 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded">
                                                {{ $term->name }} {{ $term->year }}
                                            </span>
                                        </div>
                                        
                                        <h3 class="text-lg font-bold text-gray-900 mb-1">
                                            {{ $course->name }}
                                        </h3>
                                        
                                        <div class="flex items-center gap-4 text-sm text-gray-600">
                                            <span>{{ $course->credits }} وحدات</span>
                                            @if($enrollment->letter_grade)
                                                <span class="px-2 py-1 {{ $gradeStyles['badge'] }} font-bold rounded">
                                                    التقدير: {{ $enrollment->letter_grade }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="text-left">
                                        @if($enrollment->grade !== null)
                                            <div class="text-3xl font-bold {{ $gradeStyles['number'] }}">
                                                {{ number_format($enrollment->grade, 0) }}
                                            </div>
                                            <div class="text-sm text-gray-600">من 100</div>
                                        @else
                                            <div class="text-gray-400">-</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- GPA Trend -->
            @if($termRecords->isNotEmpty())
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
                        <h3 class="text-lg font-bold text-white">تطور المعدل الفصلي</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($termRecords->take(5) as $record)
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $record->term->name }} {{ $record->term->year }}
                                        </p>
                                        <p class="text-xs text-gray-600">
                                            {{ $record->credits_earned }} وحدات
                                        </p>
                                    </div>
                                    <div class="text-lg font-bold text-blue-600">
                                        {{ number_format($record->term_gpa, 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">أدوات سريعة</h3>
                </div>
                <div class="p-4 space-y-3">
                    <a href="{{ route('student.grades.calculator') }}" 
                       class="flex items-center justify-between p-3 bg-blue-50 hover:bg-blue-100 border-2 border-blue-200 rounded-lg transition-colors group">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center ml-3 group-hover:bg-blue-200">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-sm">حاسبة المعدل</p>
                                <p class="text-xs text-gray-600">احسب معدلك المتوقع</p>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>

                    <a href="{{ route('student.grades.degree_audit') }}" 
                       class="flex items-center justify-between p-3 bg-purple-50 hover:bg-purple-100 border-2 border-purple-200 rounded-lg transition-colors group">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center ml-3 group-hover:bg-purple-200">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-sm">مراجعة التخرج</p>
                                <p class="text-xs text-gray-600">تقييم متطلبات التخرج</p>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>

                    <a href="{{ route('student.grades.academic_standing') }}" 
                       class="flex items-center justify-between p-3 bg-green-50 hover:bg-green-100 border-2 border-green-200 rounded-lg transition-colors group">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center ml-3 group-hover:bg-green-200">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-sm">الوضع الأكاديمي</p>
                                <p class="text-xs text-gray-600">تفاصيل حالتك الأكاديمية</p>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

