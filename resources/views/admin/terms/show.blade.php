@extends('layouts.dashboard')

@section('title', $term->year . ' - ' . $term->type . ' - ' . config('app.name'))

@section('page-title', 'الفصل الدراسي: ' . $term->year . ' - ' . $term->type)

@section('content')
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex items-center justify-between">
            <ol class="inline-flex items-center space-x-2 space-x-reverse">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-blue-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <a href="{{ route('admin.terms.index') }}" class="mr-2 text-gray-500 hover:text-blue-600 transition-colors">الفصول الدراسية</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="mr-2 text-gray-700 font-medium">{{ $term->year }} - {{ $term->type }}</span>
                    </div>
                </li>
            </ol>
            
            <a href="{{ route('admin.terms.edit', $term) }}" 
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white font-semibold rounded-xl hover:from-yellow-600 hover:to-orange-600 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                تعديل الفصل الدراسي
            </a>
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Main Info Card -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6">
            <div class="border-b border-gray-200 pb-4 mb-6">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    معلومات الفصل الدراسي
                </h2>
            </div>
            
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            السنة الدراسية
                        </label>
                        <span class="inline-block px-4 py-2 text-lg font-bold text-blue-700 bg-blue-100 rounded-full shadow-sm">
                            {{ $term->year }}
                        </span>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            نوع الفصل
                        </label>
                        @if($term->type == 'Fall')
                        <span class="inline-block px-4 py-2 text-sm font-bold text-orange-700 bg-orange-100 rounded-full shadow-sm">
                            خريف (Fall)
                        </span>
                        @elseif($term->type == 'Spring')
                        <span class="inline-block px-4 py-2 text-sm font-bold text-green-700 bg-green-100 rounded-full shadow-sm">
                            ربيع (Spring)
                        </span>
                        @else
                        <span class="inline-block px-4 py-2 text-sm font-bold text-yellow-700 bg-yellow-100 rounded-full shadow-sm">
                            صيف (Summer)
                        </span>
                        @endif
                    </div>
                </div>

                <div class="bg-gradient-to-r from-blue-50 to-cyan-50 p-4 rounded-xl">
                    <h3 class="text-sm font-bold text-gray-700 mb-3">مواعيد الفصل الدراسي</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-medium text-gray-500">تاريخ البداية</label>
                            <p class="text-base font-bold text-gray-900 mt-1">{{ $term->start_date->format('Y-m-d') }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $term->start_date->diffForHumans() }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-500">تاريخ النهاية</label>
                            <p class="text-base font-bold text-gray-900 mt-1">{{ $term->end_date->format('Y-m-d') }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $term->end_date->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-4 rounded-xl">
                    <h3 class="text-sm font-bold text-gray-700 mb-3">فترة التسجيل</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-medium text-gray-500">بداية التسجيل</label>
                            <p class="text-base font-bold text-gray-900 mt-1">{{ $term->registration_start_date->format('Y-m-d') }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $term->registration_start_date->diffForHumans() }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-500">نهاية التسجيل</label>
                            <p class="text-base font-bold text-gray-900 mt-1">{{ $term->registration_end_date->format('Y-m-d') }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $term->registration_end_date->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        الحالة
                    </label>
                    @if($term->is_active)
                    <span class="inline-flex items-center px-4 py-2 text-sm font-bold text-green-700 bg-green-100 rounded-full shadow-sm">
                        <span class="w-2 h-2 bg-green-500 rounded-full ml-2 animate-pulse"></span>
                        نشط
                    </span>
                    @else
                    <span class="inline-flex items-center px-4 py-2 text-sm font-bold text-red-700 bg-red-100 rounded-full shadow-sm">
                        <span class="w-2 h-2 bg-red-500 rounded-full ml-2"></span>
                        غير نشط
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stats Card -->
        <div class="space-y-6">
            <div class="bg-gradient-to-br from-blue-500 to-cyan-600 rounded-2xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold">أقسام المقررات</h3>
                    <svg class="w-10 h-10 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <p class="text-5xl font-black mb-2">{{ $term->courseSections->count() }}</p>
                <p class="text-sm opacity-90">قسم مقرر دراسي</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-sm font-bold text-gray-700 mb-4">مدة الفصل الدراسي</h3>
                <div class="text-center">
                    <p class="text-4xl font-black text-blue-600">
                        {{ $term->start_date->diffInDays($term->end_date) }}
                    </p>
                    <p class="text-sm text-gray-500 mt-2">يوم</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Sections (if any) -->
    @if($term->courseSections->count() > 0)
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900 flex items-center">
                <svg class="w-6 h-6 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                أقسام المقررات المسجلة
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($term->courseSections->take(12) as $section)
                <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-blue-300 hover:shadow-lg transition-all duration-200 bg-gradient-to-br from-white to-gray-50">
                    <h3 class="font-bold text-gray-900 text-sm mb-2">{{ $section->course->name }}</h3>
                    <p class="text-xs text-gray-500 mb-3">{{ $section->course->code }} - Section {{ $section->section_number }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-600 bg-gray-100 px-2 py-1 rounded">{{ $section->instructor?->name ?? 'لا يوجد' }}</span>
                        <span class="text-xs font-bold text-blue-700 bg-blue-100 px-2 py-1 rounded">
                            {{ $section->enrollments_count ?? 0 }} طالب
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            @if($term->courseSections->count() > 12)
            <div class="text-center mt-6">
                <p class="text-sm text-gray-500">وعدد {{ $term->courseSections->count() - 12 }} قسم آخر...</p>
            </div>
            @endif
        </div>
    </div>
    @endif
@endsection

