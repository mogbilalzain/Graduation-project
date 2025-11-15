@extends('layouts.dashboard')

@section('title', 'تعديل استمارة: ' . $formTemplate->title)
@section('page-title', 'تعديل الاستمارة')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 space-x-reverse">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">
                        الرئيسية
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400 rotate-180" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <a href="{{ route('admin.form-templates.index') }}" class="mr-1 text-gray-600 hover:text-gray-900">
                            إدارة الاستمارات
                        </a>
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
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-600 to-orange-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">تعديل الاستمارة</h2>
            <p class="text-sm text-white opacity-90 mt-1">{{ $formTemplate->title }}</p>
        </div>

        <form action="{{ route('admin.form-templates.update', $formTemplate) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                        عنوان الاستمارة <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" required
                           value="{{ old('title', $formTemplate->title) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('title') border-red-500 @enderror"
                           placeholder="مثال: استمارة القبول 2025">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div>
                    <label for="slug" class="block text-sm font-semibold text-gray-700 mb-2">
                        الرابط (Slug)
                    </label>
                    <div class="flex items-center">
                        <span class="px-3 py-3 bg-gray-100 border border-l-0 border-gray-300 rounded-r-lg text-sm text-gray-600">
                            /form/
                        </span>
                        <input type="text" name="slug" id="slug"
                               value="{{ old('slug', $formTemplate->slug) }}"
                               class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('slug') border-red-500 @enderror"
                               placeholder="admission-2025">
                    </div>
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-yellow-700 font-semibold">⚠️ تغيير الـ slug سيغير رابط الاستمارة العام</p>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        الوصف
                    </label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('description') border-red-500 @enderror"
                              placeholder="وصف مختصر للاستمارة...">{{ old('description', $formTemplate->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Instructions -->
                <div>
                    <label for="instructions" class="block text-sm font-semibold text-gray-700 mb-2">
                        التعليمات
                    </label>
                    <textarea name="instructions" id="instructions" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('instructions') border-red-500 @enderror"
                              placeholder="تعليمات ملء الاستمارة...">{{ old('instructions', $formTemplate->config['instructions'] ?? '') }}</textarea>
                    @error('instructions')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date Range -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Start Date -->
                    <div>
                        <label for="start_date" class="block text-sm font-semibold text-gray-700 mb-2">
                            تاريخ البدء
                        </label>
                        <input type="date" name="start_date" id="start_date"
                               value="{{ old('start_date', $formTemplate->start_date?->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('start_date') border-red-500 @enderror">
                        @error('start_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- End Date -->
                    <div>
                        <label for="end_date" class="block text-sm font-semibold text-gray-700 mb-2">
                            تاريخ الانتهاء
                        </label>
                        <input type="date" name="end_date" id="end_date"
                               value="{{ old('end_date', $formTemplate->end_date?->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('end_date') border-red-500 @enderror">
                        @error('end_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Max Submissions -->
                <div>
                    <label for="max_submissions" class="block text-sm font-semibold text-gray-700 mb-2">
                        الحد الأقصى للطلبات
                    </label>
                    <input type="number" name="max_submissions" id="max_submissions" min="1"
                           value="{{ old('max_submissions', $formTemplate->config['max_submissions'] ?? '') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('max_submissions') border-red-500 @enderror"
                           placeholder="مثال: 100">
                    @error('max_submissions')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Is Active -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <label class="flex items-start cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" 
                               {{ old('is_active', $formTemplate->is_active) ? 'checked' : '' }}
                               class="mt-1 w-5 h-5 text-yellow-600 border-gray-300 rounded focus:ring-yellow-500">
                        <div class="mr-3">
                            <span class="text-sm font-semibold text-gray-900">تفعيل الاستمارة</span>
                            <p class="text-xs text-gray-600 mt-1">
                                إذا تم التفعيل، ستكون الاستمارة متاحة للمستخدمين على الرابط العام
                            </p>
                        </div>
                    </label>
                </div>

                <!-- Stats -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-gray-900 mb-3">إحصائيات الاستمارة</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-600">إجمالي الطلبات</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $formTemplate->applicants->count() }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">تحت المراجعة</p>
                            <p class="text-2xl font-bold text-yellow-600">{{ $formTemplate->applicants->where('status', 'under_review')->count() }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">الموافق عليها</p>
                            <p class="text-2xl font-bold text-green-600">{{ $formTemplate->applicants->where('status', 'accepted')->count() }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">المرفوضة</p>
                            <p class="text-2xl font-bold text-red-600">{{ $formTemplate->applicants->where('status', 'rejected')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.form-templates.index') }}"
                   class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    إلغاء
                </a>
                
                <div class="flex gap-4">
                    <a href="{{ route('form.show', $formTemplate->slug) }}" target="_blank"
                       class="px-6 py-3 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition-colors">
                        معاينة الاستمارة
                    </a>
                    <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-yellow-600 to-orange-600 text-white rounded-lg hover:from-yellow-700 hover:to-orange-700 transition-all shadow-lg font-bold">
                        حفظ التعديلات
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

