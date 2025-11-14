@extends('layouts.dashboard')

@section('title', $course->name . ' - ' . config('app.name'))

@section('page-title', $course->name)

@section('content')
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex items-center justify-between">
            <ol class="inline-flex items-center space-x-2 space-x-reverse">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-pink-600 transition-colors">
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
                        <a href="{{ route('admin.courses.index') }}" class="mr-2 text-gray-500 hover:text-pink-600 transition-colors">المقررات الدراسية</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="mr-2 text-gray-700 font-medium">{{ $course->code }}</span>
                    </div>
                </li>
            </ol>
            
            <a href="{{ route('admin.courses.edit', $course) }}" 
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white font-semibold rounded-xl hover:from-yellow-600 hover:to-orange-600 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                تعديل المقرر
            </a>
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Main Info Card -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6">
            <div class="border-b border-gray-200 pb-4 mb-6">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 ml-2 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    معلومات المقرر
                </h2>
            </div>
            
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            اسم المقرر
                        </label>
                        <p class="text-lg font-bold text-gray-900">{{ $course->name }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            رمز المقرر
                        </label>
                        <span class="inline-block px-4 py-2 text-sm font-bold text-pink-700 bg-pink-100 rounded-full shadow-sm">
                            {{ $course->code }}
                        </span>
                    </div>
                </div>

                @if($course->description)
                <div>
                    <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        الوصف
                    </label>
                    <p class="text-base text-gray-700 bg-gray-50 p-4 rounded-xl">{{ $course->description }}</p>
                </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                            </svg>
                            القسم
                        </label>
                        <p class="text-base font-semibold text-gray-900">
                            {{ $course->department->name ?? 'غير محدد' }}
                        </p>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            الساعات المعتمدة
                        </label>
                        <span class="inline-block px-4 py-2 text-lg font-bold text-blue-700 bg-blue-100 rounded-full shadow-sm">
                            {{ $course->credits }} ساعة
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            المستوى
                        </label>
                        <span class="inline-block px-4 py-2 text-sm font-bold text-indigo-700 bg-indigo-100 rounded-full shadow-sm">
                            المستوى {{ $course->level }}
                        </span>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            نوع المقرر
                        </label>
                        @if($course->is_elective)
                        <span class="inline-block px-4 py-2 text-sm font-bold text-orange-700 bg-orange-100 rounded-full shadow-sm">
                            اختياري
                        </span>
                        @else
                        <span class="inline-block px-4 py-2 text-sm font-bold text-teal-700 bg-teal-100 rounded-full shadow-sm">
                            إجباري
                        </span>
                        @endif
                    </div>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500 flex items-center mb-2">
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        الحالة
                    </label>
                    @if($course->is_active)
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

        <!-- Side Info -->
        <div class="space-y-6">
            <!-- Creation Date Card -->
            <div class="bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold">تاريخ الإنشاء</h3>
                    <svg class="w-10 h-10 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-3xl font-black mb-2">{{ $course->created_at->format('Y-m-d') }}</p>
                <p class="text-sm opacity-90">{{ $course->created_at->diffForHumans() }}</p>
            </div>
        </div>
    </div>

    <!-- Prerequisites -->
    @if($course->prerequisites->count() > 0)
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
        <div class="px-6 py-4 bg-gradient-to-r from-pink-50 to-rose-50 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900 flex items-center">
                <svg class="w-6 h-6 ml-2 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                المتطلبات السابقة
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($course->prerequisites as $prerequisite)
                <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-pink-300 hover:shadow-lg transition-all duration-200 bg-gradient-to-br from-white to-gray-50">
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-3 py-1 text-xs font-bold text-pink-700 bg-pink-100 rounded-full">
                            {{ $prerequisite->code }}
                        </span>
                        @if($prerequisite->is_active)
                        <span class="px-2 py-1 text-xs font-bold text-green-700 bg-green-100 rounded">نشط</span>
                        @endif
                    </div>
                    <h3 class="font-bold text-gray-900 text-sm">{{ $prerequisite->name }}</h3>
                    <div class="flex items-center justify-between mt-3">
                        <span class="text-xs text-gray-600">المستوى {{ $prerequisite->level }}</span>
                        <span class="text-xs font-bold text-blue-700 bg-blue-100 px-2 py-1 rounded">
                            {{ $prerequisite->credits }} ساعة
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
@endsection

