@extends('layouts.student-layout')

@section('title', 'لوحة التحكم الرئيسية')

@section('content')
<!-- Welcome Header -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">لوحة التحكم الرئيسية</h1>
    <p class="text-sm text-gray-600 mt-1">مرحبا بك في لوحة التحكم الخاصة بك، يمكنك الوصول للمعلومات الأساسية الخاصة بك</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <!-- Total Registered Courses -->
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-600">إجمالي المقررات المسجلة</span>
            <div class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900">{{ $stats['current_courses']['count'] ?? 0 }}</p>
    </div>

    <!-- Completed Courses -->
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-600">المقررات المكتملة</span>
            <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900">{{ $student->completedEnrollments()->count() }}</p>
    </div>

    <!-- Pending Assignments -->
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-600">الواجبات المعلقة</span>
            <div class="w-10 h-10 bg-yellow-50 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900">0</p>
    </div>

    <!-- Notifications -->
    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-600">الإشعارات</span>
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900">0</p>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column (2/3 width) -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Academic Information -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">الإحصائيات الأكاديمية</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">الرقم الجامعي</p>
                        <p class="text-lg font-bold text-gray-900">{{ $student->student_id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">البرنامج الأكاديمي</p>
                        <p class="text-lg font-bold text-gray-900">{{ $student->program->name ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">المعدل التراكمي</p>
                        <p class="text-lg font-bold text-green-600">{{ number_format($student->cumulative_gpa, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">الحالة الأكاديمية</p>
                        <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full 
                            @if($student->status === 'active') bg-green-100 text-green-800
                            @elseif($student->status === 'suspended') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            @if($student->status === 'active') نشط
                            @elseif($student->status === 'suspended') موقوف
                            @elseif($student->status === 'graduated') متخرج
                            @else {{ $student->status }}
                            @endif
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">الساعات المكتسبة</p>
                        <p class="text-lg font-bold text-gray-900">{{ $student->total_credits_earned }} / {{ $requiredCredits }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">نسبة الإنجاز</p>
                        <div class="flex items-center">
                            <div class="flex-1 bg-gray-200 rounded-full h-2 mr-2">
                                @php $progressWidth = $degreeProgress . '%'; @endphp
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progressWidth }}"></div>
                            </div>
                            <span class="text-sm font-bold text-gray-900">{{ number_format($degreeProgress, 1) }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Current Courses -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">طلبات التسجيل الأخيرة</h2>
                <a href="{{ route('student.registration.index') }}" class="text-sm text-blue-600 hover:text-blue-700">عرض الكل</a>
            </div>
            <div class="p-6">
                @if($currentEnrollments->count() > 0)
                    <div class="space-y-3">
                        @foreach($currentEnrollments->take(3) as $enrollment)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $enrollment->courseSection->course->name_ar ?? $enrollment->courseSection->course->name_en }}</p>
                                    <p class="text-sm text-gray-600">{{ $enrollment->courseSection->course->code }} - {{ $enrollment->courseSection->section_number }}</p>
                                </div>
                                <span class="px-3 py-1 text-xs font-medium rounded-full
                                    @if($enrollment->status === 'registered') bg-blue-100 text-blue-800
                                    @elseif($enrollment->status === 'completed') bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $enrollment->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="mt-2 text-sm text-gray-600">لا توجد مقررات مسجلة حالياً</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column (1/3 width) -->
    <div class="space-y-6">
        <!-- Student Distribution by Majors -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">توزيع الطلاب حسب التخصصات</h2>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">علوم الحاسب</span>
                        <span class="text-sm font-medium text-gray-900">45%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: 45%"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">الهندسة</span>
                        <span class="text-sm font-medium text-gray-900">30%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" style="width: 30%"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">إدارة الأعمال</span>
                        <span class="text-sm font-medium text-gray-900">25%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-600 h-2 rounded-full" style="width: 25%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Deadlines -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">المواعيد النهائية القادمة</h2>
            </div>
            <div class="p-6">
                @if(count($deadlines) > 0)
                    <div class="space-y-4">
                        @foreach($deadlines as $deadline)
                            <div class="flex items-start space-x-3 space-x-reverse">
                                <div class="flex-shrink-0 w-10 h-10 bg-{{ $deadline['urgent'] ? 'red' : 'blue' }}-50 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-{{ $deadline['urgent'] ? 'red' : 'blue' }}-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $deadline['title'] }}</p>
                                    <p class="text-xs text-gray-600">{{ $deadline['date']->format('Y-m-d') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-600 text-center py-4">لا توجد مواعيد نهائية قادمة</p>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">إجراءات سريعة</h2>
            </div>
            <div class="p-4 space-y-2">
                <a href="{{ route('student.registration.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    تسجيل مقرر جديد
                </a>
                <a href="{{ route('student.schedule.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    عرض الجدول
                </a>
                <a href="{{ route('student.grades.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    مراجعة الدرجات
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
