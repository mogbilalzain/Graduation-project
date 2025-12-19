@extends('layouts.student-layout')

@section('title', 'تحرير الملف الشخصي')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">تحرير الملف الشخصي</h1>
        <p class="text-sm text-gray-600 mt-1">قم بتحديث معلوماتك الشخصية</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-50 p-4 border border-green-200">
            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-lg bg-red-50 p-4 border border-red-200">
            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Edit Form -->
    <form action="{{ route('student.profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Email Section -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center">
                            <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            معلومات الاتصال
                        </h2>
                    </div>
                    <div class="p-6">
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">البريد الإلكتروني</label>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   value="{{ old('email', $student->user->email) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('email') border-red-500 @enderror"
                                   placeholder="example@alnasr.edu">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-sm text-gray-500">
                                <svg class="w-4 h-4 inline ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                عند تغيير البريد الإلكتروني، ستحتاج إلى التحقق منه مرة أخرى
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact Section -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center">
                            <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            جهة الاتصال في حالة الطوارئ
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Emergency Contact Name -->
                            <div>
                                <label for="emergency_contact_name" class="block text-sm font-semibold text-gray-700 mb-2">الاسم الكامل</label>
                                <input type="text" 
                                       name="emergency_contact_name" 
                                       id="emergency_contact_name" 
                                       value="{{ old('emergency_contact_name', $student->emergency_contact_name) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all @error('emergency_contact_name') border-red-500 @enderror"
                                       placeholder="الاسم الكامل">
                                @error('emergency_contact_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Emergency Contact Relationship -->
                            <div>
                                <label for="emergency_contact_relationship" class="block text-sm font-semibold text-gray-700 mb-2">صلة القرابة</label>
                                <select name="emergency_contact_relationship" 
                                        id="emergency_contact_relationship"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all @error('emergency_contact_relationship') border-red-500 @enderror">
                                    <option value="">اختر صلة القرابة</option>
                                    <option value="father" {{ old('emergency_contact_relationship', $student->emergency_contact_relationship) == 'father' ? 'selected' : '' }}>الأب</option>
                                    <option value="mother" {{ old('emergency_contact_relationship', $student->emergency_contact_relationship) == 'mother' ? 'selected' : '' }}>الأم</option>
                                    <option value="brother" {{ old('emergency_contact_relationship', $student->emergency_contact_relationship) == 'brother' ? 'selected' : '' }}>الأخ</option>
                                    <option value="sister" {{ old('emergency_contact_relationship', $student->emergency_contact_relationship) == 'sister' ? 'selected' : '' }}>الأخت</option>
                                    <option value="spouse" {{ old('emergency_contact_relationship', $student->emergency_contact_relationship) == 'spouse' ? 'selected' : '' }}>الزوج/الزوجة</option>
                                    <option value="other" {{ old('emergency_contact_relationship', $student->emergency_contact_relationship) == 'other' ? 'selected' : '' }}>أخرى</option>
                                </select>
                                @error('emergency_contact_relationship')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Emergency Contact Phone -->
                            <div>
                                <label for="emergency_contact_phone" class="block text-sm font-semibold text-gray-700 mb-2">رقم الهاتف</label>
                                <input type="tel" 
                                       name="emergency_contact_phone" 
                                       id="emergency_contact_phone" 
                                       value="{{ old('emergency_contact_phone', $student->emergency_contact_phone) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all @error('emergency_contact_phone') border-red-500 @enderror"
                                       placeholder="+967 xxx xxx xxx">
                                @error('emergency_contact_phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Emergency Contact Email -->
                            <div>
                                <label for="emergency_contact_email" class="block text-sm font-semibold text-gray-700 mb-2">البريد الإلكتروني</label>
                                <input type="email" 
                                       name="emergency_contact_email" 
                                       id="emergency_contact_email" 
                                       value="{{ old('emergency_contact_email', $student->emergency_contact_email) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all @error('emergency_contact_email') border-red-500 @enderror"
                                       placeholder="example@email.com">
                                @error('emergency_contact_email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preferences Section -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center">
                            <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            التفضيلات
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <!-- Preferred Language -->
                        <div>
                            <label for="preferred_language" class="block text-sm font-semibold text-gray-700 mb-2">اللغة المفضلة</label>
                            <select name="preferred_language" 
                                    id="preferred_language"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all @error('preferred_language') border-red-500 @enderror">
                                <option value="ar" {{ old('preferred_language', $student->preferred_language ?? 'ar') == 'ar' ? 'selected' : '' }}>العربية</option>
                                <option value="en" {{ old('preferred_language', $student->preferred_language ?? 'ar') == 'en' ? 'selected' : '' }}>English</option>
                            </select>
                            @error('preferred_language')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notification Preferences -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">تفضيلات الإشعارات</label>
                            <div class="space-y-3">
                                @php
                                    $notificationPrefs = old('notification_preferences', $student->notification_preferences ?? []);
                                @endphp
                                
                                <label class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                                    <input type="checkbox" 
                                           name="notification_preferences[]" 
                                           value="email"
                                           {{ in_array('email', (array)$notificationPrefs) ? 'checked' : '' }}
                                           class="w-5 h-5 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                    <div class="mr-3">
                                        <span class="font-semibold text-gray-900">إشعارات البريد الإلكتروني</span>
                                        <p class="text-sm text-gray-600">استلام الإشعارات عبر البريد الإلكتروني</p>
                                    </div>
                                </label>

                                <label class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                                    <input type="checkbox" 
                                           name="notification_preferences[]" 
                                           value="sms"
                                           {{ in_array('sms', (array)$notificationPrefs) ? 'checked' : '' }}
                                           class="w-5 h-5 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                    <div class="mr-3">
                                        <span class="font-semibold text-gray-900">إشعارات SMS</span>
                                        <p class="text-sm text-gray-600">استلام الإشعارات عبر الرسائل النصية</p>
                                    </div>
                                </label>

                                <label class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                                    <input type="checkbox" 
                                           name="notification_preferences[]" 
                                           value="push"
                                           {{ in_array('push', (array)$notificationPrefs) ? 'checked' : '' }}
                                           class="w-5 h-5 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                    <div class="mr-3">
                                        <span class="font-semibold text-gray-900">إشعارات المتصفح</span>
                                        <p class="text-sm text-gray-600">استلام الإشعارات الفورية في المتصفح</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between bg-white rounded-xl shadow-md px-6 py-4">
            <a href="{{ route('student.profile.show') }}" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition-colors">
                إلغاء
            </a>
            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-lg shadow-lg transition-all transform hover:scale-105">
                <svg class="w-5 h-5 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                حفظ التغييرات
            </button>
        </div>
    </form>
@endsection

