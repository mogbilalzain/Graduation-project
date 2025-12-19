@extends('layouts.student-layout')

@section('title', 'لا يوجد فصل دراسي نشط')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">الجدول الدراسي</h1>
        <p class="text-sm text-gray-600 mt-1">عرض جدولك الدراسي الأسبوعي</p>
    </div>

    <!-- No Term Message -->
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-gray-600 to-gray-700 p-6 text-center">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-white">لا يوجد فصل دراسي نشط</h2>
            </div>

            <div class="p-8">
                <div class="text-center mb-8">
                    <p class="text-lg text-gray-700 mb-6">
                        لا يمكن عرض الجدول الدراسي في الوقت الحالي
                    </p>
                </div>

                <div class="bg-blue-50 border-r-4 border-blue-500 p-6 rounded-lg mb-6">
                    <h3 class="text-blue-900 font-bold mb-3 flex items-center">
                        <svg class="w-5 h-5 ml-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        ملاحظة
                    </h3>
                    <p class="text-blue-800">
                        الجدول الدراسي يعتمد على وجود فصل دراسي نشط. 
                        سيتم تفعيل الفصل الدراسي قريباً من قبل الإدارة.
                    </p>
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


