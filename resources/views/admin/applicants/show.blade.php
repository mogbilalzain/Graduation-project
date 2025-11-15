@extends('layouts.dashboard')

@section('title', 'مراجعة طلب #' . $applicant->id)
@section('page-title', 'مراجعة طلب التسجيل')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <div class="mb-6">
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
                        <a href="{{ route('admin.applicants.index') }}" class="mr-1 text-gray-600 hover:text-gray-900">
                            الطلبات
                        </a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400 rotate-180" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="mr-1 text-gray-500">طلب #{{ $applicant->id }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Status and Actions Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">طلب #{{ $applicant->id }}</h2>
                <p class="mt-1 text-sm text-gray-600">تم التقديم في {{ $applicant->created_at->format('Y-m-d H:i') }}</p>
                @if($applicant->formTemplate)
                    <p class="mt-1 text-sm text-blue-600 font-semibold">{{ $applicant->formTemplate->title }}</p>
                @endif
            </div>
            <div>
                @php
                    $statusConfig = [
                        'submitted' => ['color' => 'blue', 'label' => 'جديد'],
                        'under_review' => ['color' => 'yellow', 'label' => 'تحت المراجعة'],
                        'approved' => ['color' => 'green', 'label' => 'موافق عليه'],
                        'rejected' => ['color' => 'red', 'label' => 'مرفوض'],
                        'waitlisted' => ['color' => 'purple', 'label' => 'قائمة الانتظار'],
                    ];
                    $config = $statusConfig[$applicant->status] ?? ['color' => 'gray', 'label' => $applicant->status];
                @endphp
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-800">
                    {{ $config['label'] }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">المعلومات الشخصية</h3>
                </div>
                <div class="p-6 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">الاسم الأول</p>
                        <p class="mt-1 text-gray-900 font-semibold">{{ $applicant->first_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">الاسم الأخير</p>
                        <p class="mt-1 text-gray-900 font-semibold">{{ $applicant->last_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">البريد الإلكتروني</p>
                        <p class="mt-1 text-gray-900">{{ $applicant->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">رقم الهاتف</p>
                        <p class="mt-1 text-gray-900 dir-ltr text-right">{{ $applicant->phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">تاريخ الميلاد</p>
                        <p class="mt-1 text-gray-900">{{ $applicant->date_of_birth ? $applicant->date_of_birth->format('Y-m-d') : 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">الجنس</p>
                        <p class="mt-1 text-gray-900">
                            @if($applicant->gender == 'male') ذكر
                            @elseif($applicant->gender == 'female') أنثى
                            @else آخر
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">الجنسية</p>
                        <p class="mt-1 text-gray-900">{{ $applicant->nationality ?? 'غير محدد' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">العنوان</p>
                        <p class="mt-1 text-gray-900">{{ $applicant->address ?? 'غير محدد' }}</p>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-teal-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">المعلومات الأكاديمية</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-600 font-semibold uppercase">البرنامج المطلوب</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $applicant->program->name ?? 'غير محدد' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 font-semibold uppercase">الفصل الدراسي</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $applicant->term->name ?? '' }} {{ $applicant->term->year ?? '' }}</p>
                        </div>
                    </div>
                    
                    <div class="border-t pt-4">
                        <h4 class="text-sm font-bold text-gray-900 mb-3">معلومات الثانوية</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase">اسم المدرسة</p>
                                <p class="mt-1 text-gray-900">{{ $applicant->high_school_name ?? 'غير محدد' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase">سنة التخرج</p>
                                <p class="mt-1 text-gray-900">{{ $applicant->high_school_graduation_year ?? 'غير محدد' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase">المعدل (GPA)</p>
                                <p class="mt-1 text-gray-900 font-bold text-lg">{{ $applicant->high_school_gpa ?? 'غير محدد' }}</p>
                            </div>
                        </div>
                    </div>

                    @if($applicant->previous_education)
                    <div class="border-t pt-4">
                        <p class="text-xs text-gray-600 font-semibold uppercase">التعليم السابق</p>
                        <p class="mt-2 text-gray-900 text-sm bg-gray-50 p-3 rounded-lg">{{ $applicant->previous_education }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Personal Statement -->
            @if($applicant->personal_statement)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">البيان الشخصي</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-800 leading-relaxed whitespace-pre-line">{{ $applicant->personal_statement }}</p>
                </div>
            </div>
            @endif

            <!-- Documents -->
            @if($applicant->documents && $applicant->documents->count() > 0)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-600 to-orange-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">المستندات المرفقة</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($applicant->documents as $document)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex items-center">
                                <svg class="w-10 h-10 text-blue-500 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900">{{ $document->document_type }}</p>
                                    <p class="text-xs text-gray-500">{{ basename($document->path) }}</p>
                                </div>
                                <a href="{{ Storage::url($document->path) }}" target="_blank"
                                   class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Review History -->
            @if($applicant->reviewed_at)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-gray-600 to-gray-800 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">سجل المراجعة</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-gray-500 ml-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600">تمت المراجعة بواسطة: 
                                <span class="font-semibold text-gray-900">{{ $applicant->reviewer->name ?? 'غير معروف' }}</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-1">في {{ $applicant->reviewed_at->format('Y-m-d H:i') }}</p>
                            @if($applicant->reviewer_notes)
                            <div class="mt-3 bg-gray-50 p-4 rounded-lg">
                                <p class="text-xs text-gray-600 font-semibold uppercase mb-1">ملاحظات المراجع:</p>
                                <p class="text-sm text-gray-800">{{ $applicant->reviewer_notes }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar Actions -->
        <div class="space-y-6">
            <!-- Action Buttons -->
            @if(in_array($applicant->status, ['pending', 'under_review']))
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">إجراءات المراجعة</h3>
                
                <!-- Under Review -->
                @if($applicant->status == 'pending')
                <form action="{{ route('admin.applicants.under-review', $applicant) }}" method="POST" class="mb-3">
                    @csrf
                    <button type="submit"
                            class="w-full px-4 py-3 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors font-bold flex items-center justify-center">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        ضع تحت المراجعة
                    </button>
                </form>
                @endif

                <!-- Approve -->
                <button onclick="document.getElementById('approve-modal').classList.remove('hidden')"
                        class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-bold mb-3 flex items-center justify-center">
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    الموافقة على الطلب
                </button>

                <!-- Reject -->
                <button onclick="document.getElementById('reject-modal').classList.remove('hidden')"
                        class="w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-bold mb-3 flex items-center justify-center">
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    رفض الطلب
                </button>

                <!-- Waitlist -->
                <form action="{{ route('admin.applicants.waitlist', $applicant) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-bold flex items-center justify-center">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        وضع في قائمة الانتظار
                    </button>
                </form>
            </div>
            @endif

            <!-- Quick Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-bold text-gray-900 mb-3">معلومات سريعة</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">رقم الطلب:</span>
                        <span class="font-bold text-gray-900">#{{ $applicant->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">تاريخ التقديم:</span>
                        <span class="font-bold text-gray-900">{{ $applicant->created_at->format('Y-m-d') }}</span>
                    </div>
                    @if($applicant->formTemplate)
                    <div class="flex justify-between">
                        <span class="text-gray-600">الاستمارة:</span>
                        <span class="font-bold text-blue-600">{{ $applicant->formTemplate->title }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Back Button -->
            <a href="{{ route('admin.applicants.index') }}"
               class="block w-full px-4 py-3 border border-gray-300 text-center text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-semibold">
                العودة إلى القائمة
            </a>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div id="approve-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="bg-green-600 px-6 py-4 rounded-t-lg">
            <h3 class="text-lg font-bold text-white">الموافقة على الطلب</h3>
        </div>
        <form action="{{ route('admin.applicants.approve', $applicant) }}" method="POST" class="p-6">
            @csrf
            <p class="text-gray-700 mb-4">
                هل أنت متأكد من الموافقة على طلب <strong>{{ $applicant->full_name }}</strong>؟
            </p>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">ملاحظات (اختياري)</label>
                <textarea name="notes" rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                          placeholder="أضف ملاحظات للمتقدم..."></textarea>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                <p class="text-xs text-green-800">
                    <strong>ملاحظة:</strong> سيتم إنشاء حساب للمستخدم (إن لم يكن موجوداً) وإرسال كلمة مرور مؤقتة عبر البريد الإلكتروني.
                </p>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('approve-modal').classList.add('hidden')"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    إلغاء
                </button>
                <button type="submit"
                        class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-bold">
                    تأكيد الموافقة
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="reject-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="bg-red-600 px-6 py-4 rounded-t-lg">
            <h3 class="text-lg font-bold text-white">رفض الطلب</h3>
        </div>
        <form action="{{ route('admin.applicants.reject', $applicant) }}" method="POST" class="p-6">
            @csrf
            <p class="text-gray-700 mb-4">
                هل أنت متأكد من رفض طلب <strong>{{ $applicant->full_name }}</strong>؟
            </p>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">سبب الرفض <span class="text-red-500">*</span></label>
                <textarea name="notes" rows="4" required
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"
                          placeholder="يرجى ذكر سبب الرفض بوضوح..."></textarea>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                <p class="text-xs text-red-800">
                    <strong>ملاحظة:</strong> سيتم إرسال إيميل للمتقدم يحتوي على سبب الرفض.
                </p>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    إلغاء
                </button>
                <button type="submit"
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold">
                    تأكيد الرفض
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

