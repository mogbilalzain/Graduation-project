<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $formTemplate->title }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="max-w-4xl mx-auto mb-8">
            <div class="text-center">
                <img src="{{ asset('build/assets/logo.jpeg') }}" alt="Logo" class="h-20 mx-auto mb-4">
                <h1 class="text-3xl font-bold text-gray-900">{{ $formTemplate->title }}</h1>
                @if($formTemplate->description)
                    <p class="mt-2 text-gray-600">{{ $formTemplate->description }}</p>
                @endif
            </div>
        </div>

        <!-- Instructions -->
        @if($formTemplate->instructions)
            <div class="max-w-4xl mx-auto mb-8">
                <div class="bg-blue-50 border-r-4 border-blue-500 p-4 rounded-lg">
                    <div class="flex">
                        <svg class="h-6 w-6 text-blue-600 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h3 class="text-sm font-bold text-blue-900">تعليمات:</h3>
                            <p class="mt-1 text-sm text-blue-800">{{ $formTemplate->instructions }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form -->
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <form method="POST" action="{{ route('form.store', $formTemplate->slug) }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Personal Information Section -->
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b-2 border-blue-500">
                            المعلومات الشخصية
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- First Name -->
                            <div>
                                <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    الاسم الأول <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="first_name" id="first_name" required
                                       value="{{ old('first_name') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('first_name') border-red-500 @enderror">
                                @error('first_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    اسم العائلة <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="last_name" id="last_name" required
                                       value="{{ old('last_name') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('last_name') border-red-500 @enderror">
                                @error('last_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    البريد الإلكتروني <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" id="email" required
                                       value="{{ old('email') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                    رقم الهاتف <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" name="phone" id="phone" required
                                       value="{{ old('phone') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Date of Birth -->
                            <div>
                                <label for="date_of_birth" class="block text-sm font-semibold text-gray-700 mb-2">
                                    تاريخ الميلاد <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="date_of_birth" id="date_of_birth" required
                                       value="{{ old('date_of_birth') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('date_of_birth') border-red-500 @enderror">
                                @error('date_of_birth')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Gender -->
                            <div>
                                <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">
                                    الجنس <span class="text-red-500">*</span>
                                </label>
                                <select name="gender" id="gender" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('gender') border-red-500 @enderror">
                                    <option value="">اختر الجنس</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                                </select>
                                @error('gender')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Nationality -->
                            <div>
                                <label for="nationality" class="block text-sm font-semibold text-gray-700 mb-2">
                                    الجنسية <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nationality" id="nationality" required
                                       value="{{ old('nationality') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nationality') border-red-500 @enderror">
                                @error('nationality')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                                    العنوان <span class="text-red-500">*</span>
                                </label>
                                <textarea name="address" id="address" rows="3" required
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Academic Information Section -->
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b-2 border-green-500">
                            المعلومات الأكاديمية
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Program -->
                            <div>
                                <label for="program_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                    البرنامج المطلوب <span class="text-red-500">*</span>
                                </label>
                                <select name="program_id" id="program_id" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('program_id') border-red-500 @enderror">
                                    <option value="">اختر البرنامج</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                                            {{ $program->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('program_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Term -->
                            <div>
                                <label for="term_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                    الفصل الدراسي <span class="text-red-500">*</span>
                                </label>
                                <select name="term_id" id="term_id" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('term_id') border-red-500 @enderror">
                                    <option value="">اختر الفصل</option>
                                    @foreach($terms as $term)
                                        <option value="{{ $term->id }}" {{ old('term_id') == $term->id ? 'selected' : '' }}>
                                            {{ $term->name }} {{ $term->year }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('term_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- High School Name -->
                            <div>
                                <label for="high_school_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    اسم الثانوية <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="high_school_name" id="high_school_name" required
                                       value="{{ old('high_school_name') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('high_school_name') border-red-500 @enderror">
                                @error('high_school_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- High School GPA -->
                            <div>
                                <label for="high_school_gpa" class="block text-sm font-semibold text-gray-700 mb-2">
                                    المعدل (من 4.00) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="high_school_gpa" id="high_school_gpa" required
                                       min="0" max="4" step="0.01"
                                       value="{{ old('high_school_gpa') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('high_school_gpa') border-red-500 @enderror">
                                @error('high_school_gpa')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Graduation Year -->
                            <div class="md:col-span-2">
                                <label for="high_school_graduation_year" class="block text-sm font-semibold text-gray-700 mb-2">
                                    سنة التخرج <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="high_school_graduation_year" id="high_school_graduation_year" required
                                       min="1950" max="{{ date('Y') + 1 }}"
                                       value="{{ old('high_school_graduation_year') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('high_school_graduation_year') border-red-500 @enderror">
                                @error('high_school_graduation_year')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Previous Education -->
                            <div class="md:col-span-2">
                                <label for="previous_education" class="block text-sm font-semibold text-gray-700 mb-2">
                                    التعليم السابق (اختياري)
                                </label>
                                <textarea name="previous_education" id="previous_education" rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('previous_education') border-red-500 @enderror">{{ old('previous_education') }}</textarea>
                                @error('previous_education')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Personal Statement -->
                            <div class="md:col-span-2">
                                <label for="personal_statement" class="block text-sm font-semibold text-gray-700 mb-2">
                                    البيان الشخصي <span class="text-red-500">*</span>
                                    <span class="text-xs text-gray-500">(100 حرف على الأقل)</span>
                                </label>
                                <textarea name="personal_statement" id="personal_statement" rows="5" required
                                          minlength="100"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('personal_statement') border-red-500 @enderror">{{ old('personal_statement') }}</textarea>
                                @error('personal_statement')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Documents Section -->
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b-2 border-purple-500">
                            المستندات المطلوبة
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Transcript -->
                            <div>
                                <label for="transcript" class="block text-sm font-semibold text-gray-700 mb-2">
                                    كشف الدرجات
                                    <span class="text-xs text-gray-500">(PDF, JPG, PNG - حد أقصى 5MB)</span>
                                </label>
                                <input type="file" name="transcript" id="transcript"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('transcript') border-red-500 @enderror">
                                @error('transcript')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- ID Document -->
                            <div>
                                <label for="id_document" class="block text-sm font-semibold text-gray-700 mb-2">
                                    صورة الهوية
                                    <span class="text-xs text-gray-500">(PDF, JPG, PNG - حد أقصى 5MB)</span>
                                </label>
                                <input type="file" name="id_document" id="id_document"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('id_document') border-red-500 @enderror">
                                @error('id_document')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Photo -->
                            <div>
                                <label for="photo" class="block text-sm font-semibold text-gray-700 mb-2">
                                    الصورة الشخصية
                                    <span class="text-xs text-gray-500">(JPG, PNG - حد أقصى 2MB)</span>
                                </label>
                                <input type="file" name="photo" id="photo"
                                       accept=".jpg,.jpeg,.png"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('photo') border-red-500 @enderror">
                                @error('photo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Certificate -->
                            <div>
                                <label for="certificate" class="block text-sm font-semibold text-gray-700 mb-2">
                                    شهادة التخرج
                                    <span class="text-xs text-gray-500">(PDF, JPG, PNG - حد أقصى 5MB)</span>
                                </label>
                                <input type="file" name="certificate" id="certificate"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('certificate') border-red-500 @enderror">
                                @error('certificate')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('landing') }}"
                           class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                            إلغاء
                        </a>
                        <button type="submit"
                                class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg font-bold">
                            إرسال الطلب
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <div class="max-w-4xl mx-auto mt-8 text-center text-sm text-gray-600">
            <p>© {{ date('Y') }} {{ config('app.name') }}. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</body>
</html>

