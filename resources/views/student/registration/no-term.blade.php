@extends('layouts.student-layout')

@section('title', 'لا يوجد فصل دراسي نشط')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">تسجيل المقررات</h1>
        <p class="text-sm text-gray-600 mt-1">التسجيل في المقررات الدراسية</p>
    </div>

    <!-- No Term Message -->
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-gray-600 to-gray-700 p-6 text-center">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-white">لا يوجد فصل دراسي نشط</h2>
            </div>

            <div class="p-8">
                <div class="text-center mb-8">
                    <p class="text-lg text-gray-700 mb-6">
                        لا يوجد فصل دراسي نشط حالياً للتسجيل في المقررات
                    </p>
                </div>

                <div class="bg-gray-50 border-2 border-gray-200 rounded-xl p-6 mb-6">
                    <div class="text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-gray-600">
                            لم يتم تفعيل أي فصل دراسي من قبل الإدارة حتى الآن
                        </p>
                    </div>
                </div>

                <div class="bg-blue-50 border-r-4 border-blue-500 p-6 rounded-lg mb-6">
                    <h3 class="text-blue-900 font-bold mb-3 flex items-center">
                        <svg class="w-5 h-5 ml-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        ماذا يحدث؟
                    </h3>
                    <p class="text-blue-800 mb-3">
                        عادةً ما تكون هذه الفترة بين الفصول الدراسية أو قبل بداية العام الدراسي. 
                        سيتم تفعيل الفصل الدراسي الجديد قريباً.
                    </p>
                    <p class="text-blue-800">
                        يرجى متابعة الإعلانات والإشعارات لمعرفة موعد فتح التسجيل.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-white border-2 border-gray-200 rounded-lg p-4 hover:border-blue-500 transition-colors">
                        <div class="flex items-center mb-2">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center ml-3">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">تفعيل الإشعارات</h4>
                                <p class="text-gray-600 text-sm">احصل على إشعار عند فتح التسجيل</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border-2 border-gray-200 rounded-lg p-4 hover:border-blue-500 transition-colors">
                        <div class="flex items-center mb-2">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center ml-3">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">راجع الخطة الدراسية</h4>
                                <p class="text-gray-600 text-sm">خطط لمقرراتك القادمة</p>
                            </div>
                        </div>
                    </div>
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


