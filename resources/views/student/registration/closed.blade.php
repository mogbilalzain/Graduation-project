@extends('layouts.student-layout')

@section('title', 'فترة التسجيل مغلقة')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">تسجيل المقررات</h1>
        <p class="text-sm text-gray-600 mt-1">التسجيل في المقررات الدراسية</p>
    </div>

    <!-- Closed Message -->
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-orange-700 p-6 text-center">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-12 h-12 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-white">فترة التسجيل مغلقة</h2>
            </div>

            <div class="p-8">
                <div class="text-center mb-8">
                    <p class="text-lg text-gray-700 mb-6">
                        عذراً، فترة التسجيل في المقررات غير متاحة حالياً
                    </p>
                </div>

                <!-- Term Info -->
                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 border-2 border-blue-200 rounded-xl p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        معلومات الفصل الدراسي
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600 mb-1">الفصل الدراسي</p>
                            <p class="text-lg font-bold text-gray-900">
                                {{ $currentTerm->name }}
                            </p>
                        </div>
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600 mb-1">العام الأكاديمي</p>
                            <p class="text-lg font-bold text-gray-900">
                                {{ $currentTerm->year }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Registration Period Info -->
                <div class="bg-white border-2 border-gray-200 rounded-xl p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 ml-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        فترات التسجيل
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-gray-400 rounded-full mt-2 ml-3"></div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">فترة التسجيل المبكر</p>
                                <p class="text-sm text-gray-600">
                                    من {{ $currentTerm->registration_start_date->format('Y-m-d') }}
                                    إلى {{ $currentTerm->registration_end_date->format('Y-m-d') }}
                                </p>
                                @if(now()->lt($currentTerm->registration_start_date))
                                    <span class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                                        لم تبدأ بعد
                                    </span>
                                @else
                                    <span class="inline-block mt-2 px-3 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full">
                                        انتهت
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-gray-400 rounded-full mt-2 ml-3"></div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">فترة الحذف والإضافة</p>
                                <p class="text-sm text-gray-600">
                                    خلال أسبوعين من بداية الدراسة
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                @if(now()->lt($currentTerm->registration_start_date))
                    <!-- Countdown -->
                    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 rounded-xl p-6 text-white text-center mb-6">
                        <p class="text-sm mb-2">تبدأ فترة التسجيل خلال</p>
                        <p class="text-3xl font-bold">
                            {{ now()->diffInDays($currentTerm->registration_start_date) }} يوم
                        </p>
                    </div>
                @endif

                <!-- Next Steps -->
                <div class="bg-yellow-50 border-r-4 border-yellow-500 p-4 rounded-lg mb-6">
                    <h4 class="text-yellow-900 font-bold mb-2 flex items-center">
                        <svg class="w-5 h-5 ml-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        ماذا يمكنك فعله الآن؟
                    </h4>
                    <ul class="text-yellow-800 space-y-2 mr-6">
                        <li>• راجع الخطة الدراسية لبرنامجك الأكاديمي</li>
                        <li>• تصفح المقررات المتاحة للفصل القادم</li>
                        <li>• تحقق من المتطلبات المسبقة للمقررات</li>
                        <li>• تواصل مع المرشد الأكاديمي إذا كان لديك استفسارات</li>
                    </ul>
                </div>

                <div class="flex justify-center">
                    <a href="{{ route('student.dashboard') }}" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-lg shadow-lg transition-all">
                        العودة للصفحة الرئيسية
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

