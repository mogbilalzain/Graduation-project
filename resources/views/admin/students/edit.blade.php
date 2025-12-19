@extends('layouts.dashboard')

@section('title', 'تعديل بيانات الطالب - ' . $student->full_name)
@section('page-title', 'تعديل بيانات الطالب')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3 space-x-reverse">
            <li class="inline-flex items-center">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">الرئيسية</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400 rotate-180" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <a href="{{ route('admin.students.index') }}" class="mr-1 text-gray-600 hover:text-gray-900">الطلاب</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400 rotate-180" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <a href="{{ route('admin.students.show', $student) }}" class="mr-1 text-gray-600 hover:text-gray-900">{{ $student->student_id }}</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400 rotate-180" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="mr-1 text-gray-500">تعديل</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-2xl font-bold ml-4">
                {{ mb_substr($student->full_name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">تعديل بيانات الطالب</h2>
                <p class="mt-1 text-gray-600">{{ $student->full_name }} - <span class="font-mono">{{ $student->student_id }}</span></p>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <form action="{{ route('admin.students.update', $student) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Validation Errors -->
        @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md" role="alert">
            <p class="font-bold">يرجى تصحيح الأخطاء التالية:</p>
            <ul class="list-disc list-inside mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Personal Information -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-6 py-4">
                <h3 class="text-lg font-bold text-white">المعلومات الشخصية</h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">الاسم الكامل <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('full_name') border-red-500 @enderror"
                           required>
                    @error('full_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">الرقم الوطني</label>
                    <input type="text" name="national_id" value="{{ old('national_id', $student->national_id) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('national_id') border-red-500 @enderror">
                    @error('national_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">الرقم الجامعي</label>
                    <input type="text" value="{{ $student->student_id }}"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-gray-50 font-mono" disabled>
                    <p class="text-xs text-gray-500 mt-1">لا يمكن تغيير الرقم الجامعي</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">البريد الإلكتروني</label>
                    <input type="email" value="{{ $student->user?->email ?? 'لا يوجد' }}"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-gray-50" disabled>
                    <p class="text-xs text-gray-500 mt-1">لتغيير البريد، استخدم إعدادات الحساب</p>
                </div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-green-600 to-teal-600 px-6 py-4">
                <h3 class="text-lg font-bold text-white">المعلومات الأكاديمية</h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">البرنامج الدراسي <span class="text-red-500">*</span></label>
                    <select name="program_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('program_id') border-red-500 @enderror"
                            required>
                        @foreach($programs as $program)
                        <option value="{{ $program->id }}" {{ old('program_id', $student->program_id) == $program->id ? 'selected' : '' }}>
                            {{ $program->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('program_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">الفصل الدراسي الحالي <span class="text-red-500">*</span></label>
                    <input type="number" name="current_semester" value="{{ old('current_semester', $student->current_semester) }}"
                           min="1" max="12"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('current_semester') border-red-500 @enderror"
                           required>
                    @error('current_semester')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">المعدل التراكمي <span class="text-red-500">*</span></label>
                    <input type="number" name="cumulative_gpa" value="{{ old('cumulative_gpa', $student->cumulative_gpa) }}"
                           step="0.01" min="0" max="4"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('cumulative_gpa') border-red-500 @enderror"
                           required>
                    @error('cumulative_gpa')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">الساعات المكتسبة <span class="text-red-500">*</span></label>
                    <input type="number" name="total_credits_earned" value="{{ old('total_credits_earned', $student->total_credits_earned) }}"
                           min="0"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('total_credits_earned') border-red-500 @enderror"
                           required>
                    @error('total_credits_earned')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">الساعات المحاولة <span class="text-red-500">*</span></label>
                    <input type="number" name="total_credits_attempted" value="{{ old('total_credits_attempted', $student->total_credits_attempted) }}"
                           min="0"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('total_credits_attempted') border-red-500 @enderror"
                           required>
                    @error('total_credits_attempted')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">الحالة <span class="text-red-500">*</span></label>
                    <select name="status"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('status') border-red-500 @enderror"
                            required>
                        <option value="active" {{ old('status', $student->status) == 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="graduated" {{ old('status', $student->status) == 'graduated' ? 'selected' : '' }}>متخرج</option>
                        <option value="suspended" {{ old('status', $student->status) == 'suspended' ? 'selected' : '' }}>موقوف</option>
                        <option value="withdrawn" {{ old('status', $student->status) == 'withdrawn' ? 'selected' : '' }}>منسحب</option>
                    </select>
                    @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">الحالة الأكاديمية <span class="text-red-500">*</span></label>
                    <select name="academic_standing"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('academic_standing') border-red-500 @enderror"
                            required>
                        <option value="deans_list" {{ old('academic_standing', $student->academic_standing) == 'deans_list' ? 'selected' : '' }}>قائمة الشرف</option>
                        <option value="good_standing" {{ old('academic_standing', $student->academic_standing) == 'good_standing' ? 'selected' : '' }}>وضع جيد</option>
                        <option value="acceptable" {{ old('academic_standing', $student->academic_standing) == 'acceptable' ? 'selected' : '' }}>مقبول</option>
                        <option value="probation" {{ old('academic_standing', $student->academic_standing) == 'probation' ? 'selected' : '' }}>إنذار أكاديمي</option>
                        <option value="suspension" {{ old('academic_standing', $student->academic_standing) == 'suspension' ? 'selected' : '' }}>فصل أكاديمي</option>
                    </select>
                    @error('academic_standing')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Emergency Contact -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-red-600 to-pink-600 px-6 py-4">
                <h3 class="text-lg font-bold text-white">جهة الاتصال في الطوارئ</h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">اسم جهة الاتصال</label>
                    <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $student->emergency_contact_name) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">العلاقة</label>
                    <input type="text" name="emergency_contact_relationship" value="{{ old('emergency_contact_relationship', $student->emergency_contact_relationship) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                           placeholder="مثال: الأب، الأم، الأخ">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">رقم الهاتف</label>
                    <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $student->emergency_contact_phone) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent dir-ltr text-right">
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between items-center bg-white rounded-lg shadow-md p-6">
            <a href="{{ route('admin.students.show', $student) }}"
               class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-semibold">
                إلغاء
            </a>
            <button type="submit"
                    class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all font-bold shadow-lg">
                <svg class="w-5 h-5 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                حفظ التغييرات
            </button>
        </div>
    </form>
</div>
@endsection
