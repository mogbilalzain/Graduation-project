@extends('layouts.dashboard')

@section('title', 'بيانات الطالب - ' . $student->full_name)
@section('page-title', 'بيانات الطالب')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Flash Messages -->
    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md" role="alert">
        <div class="flex items-center">
            <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-bold">نجاح!</p>
                <p>{{ session('success') }}</p>
            </div>
        </div>
        @if(session('info'))
        <p class="mt-2 text-sm bg-green-50 p-2 rounded font-mono">{{ session('info') }}</p>
        @endif
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md" role="alert">
        <div class="flex items-center">
            <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p>{{ session('error') }}</p>
        </div>
    </div>
    @endif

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
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400 rotate-180" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="mr-1 text-gray-500">{{ $student->student_id }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Student Header Card -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center text-white text-3xl font-bold ml-6 border-4 border-white/30">
                        {{ mb_substr($student->full_name, 0, 1) }}
                    </div>
                    <div class="text-white">
                        <h2 class="text-2xl font-bold">{{ $student->full_name }}</h2>
                        <p class="text-indigo-200 mt-1">{{ $student->user?->email ?? 'لا يوجد بريد إلكتروني' }}</p>
                        <p class="text-lg font-mono mt-2 bg-white/10 px-3 py-1 rounded-lg inline-block">{{ $student->student_id }}</p>
                    </div>
                </div>
                <div class="flex space-x-3 space-x-reverse">
                    <a href="{{ route('admin.students.edit', $student) }}"
                       class="inline-flex items-center px-4 py-2 bg-white text-indigo-600 rounded-lg hover:bg-indigo-50 transition-colors font-semibold">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        تعديل البيانات
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-x-reverse divide-gray-200 bg-gray-50">
            <div class="p-4 text-center">
                <p class="text-sm text-gray-600">المعدل التراكمي</p>
                @php
                    $gpaColor = $student->cumulative_gpa >= 3.5 ? 'green' : ($student->cumulative_gpa >= 2.5 ? 'blue' : ($student->cumulative_gpa >= 2.0 ? 'yellow' : 'red'));
                @endphp
                <p class="text-2xl font-bold text-{{ $gpaColor }}-600">{{ number_format($student->cumulative_gpa, 2) }}</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-sm text-gray-600">الساعات المكتسبة</p>
                <p class="text-2xl font-bold text-gray-900">{{ $student->total_credits_earned }}</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-sm text-gray-600">الفصل الدراسي</p>
                <p class="text-2xl font-bold text-gray-900">{{ $student->current_semester }}</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-sm text-gray-600">عدد المقررات</p>
                <p class="text-2xl font-bold text-gray-900">{{ $enrollmentStats['total_courses'] }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Academic Information -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">المعلومات الأكاديمية</h3>
                </div>
                <div class="p-6 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">البرنامج الدراسي</p>
                        <p class="mt-1 text-gray-900 font-semibold">{{ $student->program?->name ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">سنة القبول</p>
                        <p class="mt-1 text-gray-900">{{ $student->admission_year }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">فصل القبول</p>
                        <p class="mt-1 text-gray-900">{{ $student->admissionTerm?->name ?? '' }} {{ $student->admissionTerm?->year ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">تاريخ التسجيل</p>
                        <p class="mt-1 text-gray-900">{{ $student->enrollment_date?->format('Y-m-d') ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">تاريخ التخرج المتوقع</p>
                        <p class="mt-1 text-gray-900">{{ $student->expected_graduation_date?->format('Y-m-d') ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">الساعات المحاولة</p>
                        <p class="mt-1 text-gray-900">{{ $student->total_credits_attempted }}</p>
                    </div>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-teal-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">المعلومات الشخصية</h3>
                </div>
                <div class="p-6 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">الرقم الوطني</p>
                        <p class="mt-1 text-gray-900 font-mono">{{ $student->national_id ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">البريد الإلكتروني</p>
                        <p class="mt-1 text-gray-900">{{ $student->user?->email ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">رقم الهاتف</p>
                        <p class="mt-1 text-gray-900 dir-ltr text-right">{{ $student->user?->phone ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">اللغة المفضلة</p>
                        <p class="mt-1 text-gray-900">{{ $student->preferred_language == 'ar' ? 'العربية' : 'English' }}</p>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact -->
            @if($student->emergency_contact_name)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-pink-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">جهة الاتصال في الطوارئ</h3>
                </div>
                <div class="p-6 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">الاسم</p>
                        <p class="mt-1 text-gray-900">{{ $student->emergency_contact_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">العلاقة</p>
                        <p class="mt-1 text-gray-900">{{ $student->emergency_contact_relationship ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">رقم الهاتف</p>
                        <p class="mt-1 text-gray-900 dir-ltr text-right">{{ $student->emergency_contact_phone ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">البريد الإلكتروني</p>
                        <p class="mt-1 text-gray-900">{{ $student->emergency_contact_email ?? 'غير محدد' }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Enrollment Statistics -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">إحصائيات التسجيل</h3>
                </div>
                <div class="p-6 grid grid-cols-4 gap-4 text-center">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-3xl font-bold text-gray-900">{{ $enrollmentStats['total_courses'] }}</p>
                        <p class="text-sm text-gray-600">إجمالي المقررات</p>
                    </div>
                    <div class="bg-green-50 rounded-lg p-4">
                        <p class="text-3xl font-bold text-green-600">{{ $enrollmentStats['completed_courses'] }}</p>
                        <p class="text-sm text-gray-600">مكتملة</p>
                    </div>
                    <div class="bg-blue-50 rounded-lg p-4">
                        <p class="text-3xl font-bold text-blue-600">{{ $enrollmentStats['current_courses'] }}</p>
                        <p class="text-sm text-gray-600">حالية</p>
                    </div>
                    <div class="bg-red-50 rounded-lg p-4">
                        <p class="text-3xl font-bold text-red-600">{{ $enrollmentStats['dropped_courses'] }}</p>
                        <p class="text-sm text-gray-600">منسحب منها</p>
                    </div>
                </div>
            </div>

            <!-- Recent Term Records -->
            @if($student->termRecords->count() > 0)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-orange-600 to-yellow-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">السجل الأكاديمي حسب الفصل</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700">الفصل</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700">المعدل الفصلي</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700">الساعات</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700">الحالة</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($student->termRecords->take(5) as $record)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $record->term?->name ?? '' }} {{ $record->term?->year ?? '' }}
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900">
                                    {{ number_format($record->term_gpa ?? 0, 2) }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $record->credits_attempted ?? 0 }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        {{ $record->academic_standing ?? 'N/A' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">حالة الطالب</h3>
                
                @php
                    $statusConfig = [
                        'active' => ['color' => 'green', 'label' => 'نشط', 'bg' => 'bg-green-100'],
                        'graduated' => ['color' => 'blue', 'label' => 'متخرج', 'bg' => 'bg-blue-100'],
                        'suspended' => ['color' => 'yellow', 'label' => 'موقوف', 'bg' => 'bg-yellow-100'],
                        'withdrawn' => ['color' => 'red', 'label' => 'منسحب', 'bg' => 'bg-red-100'],
                    ];
                    $statusCfg = $statusConfig[$student->status] ?? ['color' => 'gray', 'label' => $student->status, 'bg' => 'bg-gray-100'];
                    
                    $standingConfig = [
                        'deans_list' => ['color' => 'purple', 'label' => 'قائمة الشرف'],
                        'good_standing' => ['color' => 'green', 'label' => 'وضع جيد'],
                        'acceptable' => ['color' => 'blue', 'label' => 'مقبول'],
                        'probation' => ['color' => 'yellow', 'label' => 'إنذار أكاديمي'],
                        'suspension' => ['color' => 'red', 'label' => 'فصل أكاديمي'],
                    ];
                    $standingCfg = $standingConfig[$student->academic_standing] ?? ['color' => 'gray', 'label' => $student->academic_standing ?? 'غير محدد'];
                @endphp

                <div class="space-y-4">
                    <div class="{{ $statusCfg['bg'] }} rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-600">الحالة</p>
                        <p class="text-xl font-bold text-{{ $statusCfg['color'] }}-700">{{ $statusCfg['label'] }}</p>
                    </div>
                    
                    <div class="bg-{{ $standingCfg['color'] }}-50 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-600">الحالة الأكاديمية</p>
                        <p class="text-xl font-bold text-{{ $standingCfg['color'] }}-700">{{ $standingCfg['label'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">إجراءات سريعة</h3>
                
                <div class="space-y-3">
                    <a href="{{ route('admin.students.edit', $student) }}"
                       class="w-full flex items-center justify-center px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        تعديل البيانات
                    </a>
                    
                    <form action="{{ route('admin.students.reset-password', $student) }}" method="POST"
                          onsubmit="return confirm('هل أنت متأكد من إعادة تعيين كلمة المرور؟')">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center justify-center px-4 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors font-semibold">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                            إعادة تعيين كلمة المرور
                        </button>
                    </form>

                    @if($student->status == 'active')
                    <form action="{{ route('admin.students.update-status', $student) }}" method="POST"
                          onsubmit="return confirm('هل أنت متأكد من إيقاف هذا الطالب؟')">
                        @csrf
                        <input type="hidden" name="status" value="suspended">
                        <button type="submit"
                                class="w-full flex items-center justify-center px-4 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors font-semibold">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            إيقاف الطالب
                        </button>
                    </form>
                    @elseif($student->status == 'suspended')
                    <form action="{{ route('admin.students.update-status', $student) }}" method="POST"
                          onsubmit="return confirm('هل أنت متأكد من تفعيل هذا الطالب؟')">
                        @csrf
                        <input type="hidden" name="status" value="active">
                        <button type="submit"
                                class="w-full flex items-center justify-center px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-semibold">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            تفعيل الطالب
                        </button>
                    </form>
                    @endif

                    <!-- Delete Button -->
                    <div class="border-t border-gray-200 pt-3 mt-3">
                        <form action="{{ route('admin.students.destroy', $student) }}" method="POST"
                              onsubmit="return confirm('⚠️ تحذير: سيتم حذف الطالب {{ $student->full_name }} وحسابه نهائياً!\n\nهذا الإجراء لا يمكن التراجع عنه.\n\nهل أنت متأكد من المتابعة؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full flex items-center justify-center px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-semibold">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                حذف الطالب نهائياً
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Account Info -->
            @if($student->user)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-bold text-gray-900 mb-3">معلومات الحساب</h4>
                <div class="space-y-2 text-sm">
                    <div>
                        <span class="text-gray-600">البريد الجامعي:</span>
                        <p class="font-mono text-blue-700 font-semibold">{{ $student->user->email }}</p>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">تاريخ الإنشاء:</span>
                        <span class="font-semibold">{{ $student->user->created_at->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">يجب تغيير كلمة المرور:</span>
                        <span class="font-semibold {{ $student->user->must_change_password ? 'text-red-600' : 'text-green-600' }}">
                            {{ $student->user->must_change_password ? 'نعم' : 'لا' }}
                        </span>
                    </div>
                </div>
            </div>
            @endif

            <!-- Back Button -->
            <a href="{{ route('admin.students.index') }}"
               class="block w-full px-4 py-3 border border-gray-300 text-center text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-semibold">
                العودة إلى قائمة الطلاب
            </a>
        </div>
    </div>
</div>
@endsection
