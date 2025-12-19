<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ __('auth.student.login_title') }} - {{ config('app.name') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @if(app()->getLocale() === 'ar')
        <link href="{{ asset('css/rtl.css') }}" rel="stylesheet">
    @endif
</head>
<body class="antialiased bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-16 w-16 rounded-full bg-indigo-600 flex items-center justify-center shadow-lg">
                    <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900 dark:text-white">
                    {{ __('auth.student.login_title') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('auth.student.login_subtitle') }}
                </p>
            </div>

            <!-- Login Card -->
            <div class="mt-8 bg-white dark:bg-gray-800 shadow-2xl rounded-2xl px-8 py-10">
                <!-- Session Status Messages -->
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-green-50 dark:bg-green-900/20 p-4 border border-green-200 dark:border-green-800" role="alert">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-green-400 {{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-sm font-medium text-green-800 dark:text-green-300">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-lg bg-red-50 dark:bg-red-900/20 p-4 border border-red-200 dark:border-red-800" role="alert">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-red-400 {{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-sm font-medium text-red-800 dark:text-red-300">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Important Notice -->
                <div class="mb-6 rounded-lg bg-blue-50 dark:bg-blue-900/20 p-4 border border-blue-200 dark:border-blue-800">
                    <div class="flex">
                        <svg class="h-5 w-5 text-blue-400 {{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }} flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="text-sm text-blue-800 dark:text-blue-300">
                            <p class="font-semibold mb-1">{{ app()->getLocale() === 'ar' ? 'ملاحظة مهمة:' : 'Important Note:' }}</p>
                            <p>{{ app()->getLocale() === 'ar' ? 'استخدم البريد الجامعي الذي تم إرساله إليك (ينتهي بـ @alnasr.edu) وليس بريدك الشخصي.' : 'Use your university email (ending with @alnasr.edu) that was sent to you, not your personal email.' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('student.login') }}" class="space-y-6">
                    @csrf

                    <!-- Login Field (Email or Student ID) -->
                    <div>
                        <label for="login" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('auth.student.login_label') }}
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <input 
                                id="login" 
                                name="login" 
                                type="text" 
                                autocomplete="username"
                                required
                                autofocus
                                value="{{ old('login') }}"
                                class="block w-full appearance-none rounded-lg border @error('login') border-red-300 dark:border-red-600 @else border-gray-300 dark:border-gray-600 @enderror px-4 py-3 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 sm:text-sm transition duration-150"
                                placeholder="{{ __('auth.student.login_placeholder') }}"
                                aria-label="{{ __('auth.student.login_label') }}"
                                aria-describedby="login-error"
                            >
                        </div>
                        @error('login')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400" id="login-error" role="alert">
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('auth.student.login_hint') }}
                        </p>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('auth.student.password_label') }}
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <input 
                                id="password" 
                                name="password" 
                                type="password" 
                                autocomplete="current-password"
                                required
                                class="block w-full appearance-none rounded-lg border @error('password') border-red-300 dark:border-red-600 @else border-gray-300 dark:border-gray-600 @enderror px-4 py-3 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 sm:text-sm transition duration-150"
                                placeholder="{{ __('auth.student.password_placeholder') }}"
                                aria-label="{{ __('auth.student.password_label') }}"
                                aria-describedby="password-error"
                            >
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400" id="password-error" role="alert">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input 
                                id="remember" 
                                name="remember" 
                                type="checkbox" 
                                {{ old('remember') ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 transition duration-150"
                                aria-label="{{ __('auth.student.remember_label') }}"
                            >
                            <label for="remember" class="ms-2 block text-sm text-gray-700 dark:text-gray-300">
                                {{ __('auth.student.remember_label') }}
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="{{ route('password.request') }}" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition duration-150">
                                {{ __('auth.student.forgot_password') }}
                            </a>
                        </div>
                    </div>

                    <!-- Rate Limit Warning (shown after throttle) -->
                    @if (session('throttle'))
                        <div class="rounded-lg bg-yellow-50 dark:bg-yellow-900/20 p-4 border border-yellow-200 dark:border-yellow-800">
                            <div class="flex items-center">
                                <svg class="h-5 w-5 text-yellow-400 {{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                <p class="text-sm font-medium text-yellow-800 dark:text-yellow-300">
                                    {{ __('auth.student.throttle_warning') }}
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <div>
                        <button 
                            type="submit"
                            class="flex w-full justify-center rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition duration-150 ease-in-out transform hover:scale-[1.02] active:scale-[0.98]"
                            aria-label="{{ __('auth.student.submit_button') }}"
                        >
                            {{ __('auth.student.submit_button') }}
                        </button>
                    </div>
                </form>

                <!-- Social Login Placeholder (UI only) -->
                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="bg-white dark:bg-gray-800 px-2 text-gray-500 dark:text-gray-400">
                                {{ __('auth.student.or_continue_with') }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <button type="button" disabled class="inline-flex w-full justify-center rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 shadow-sm cursor-not-allowed opacity-60">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84"/>
                            </svg>
                            <span class="ms-2 text-xs">{{ __('auth.student.social_placeholder') }}</span>
                        </button>
                        <button type="button" disabled class="inline-flex w-full justify-center rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 shadow-sm cursor-not-allowed opacity-60">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="ms-2 text-xs">{{ __('auth.student.social_placeholder') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Footer Links -->
            <div class="mt-6 text-center">
                <a href="{{ url('/') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition duration-150">
                    ← {{ __('auth.student.back_home') }}
                </a>
            </div>

            <!-- Language Switcher -->
            <div class="mt-4 text-center">
                <div class="inline-flex rounded-lg shadow-sm" role="group">
                    <a href="{{ route('lang.switch', 'en') }}" 
                       class="px-4 py-2 text-sm font-medium {{ app()->getLocale() === 'en' ? 'bg-indigo-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600' }} border border-gray-200 dark:border-gray-600 rounded-s-lg transition duration-150">
                        English
                    </a>
                    <a href="{{ route('lang.switch', 'ar') }}" 
                       class="px-4 py-2 text-sm font-medium {{ app()->getLocale() === 'ar' ? 'bg-indigo-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600' }} border border-gray-200 dark:border-gray-600 rounded-e-lg transition duration-150">
                        العربية
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
