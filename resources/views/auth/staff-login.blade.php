<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ __('auth.staff.login_title') }} - {{ config('app.name') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @if(app()->getLocale() === 'ar')
        <link href="{{ asset('css/rtl.css') }}" rel="stylesheet">
    @endif
</head>
<body class="antialiased bg-gradient-to-br from-slate-50 to-slate-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-16 w-16 rounded-full bg-slate-700 flex items-center justify-center shadow-lg">
                    <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900 dark:text-white">
                    {{ __('auth.staff.login_title') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('auth.staff.login_subtitle') }}
                </p>
            </div>

            <!-- Login Card -->
            <div class="mt-8 bg-white dark:bg-gray-800 shadow-2xl rounded-2xl px-8 py-10">
                <!-- Flash Messages -->
                @include('partials.flash-messages')

                <!-- Login Form -->
                <form method="POST" action="{{ route('staff.login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('auth.staff.email_label') }}
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <input 
                                id="email" 
                                name="email" 
                                type="email" 
                                autocomplete="email"
                                required
                                autofocus
                                value="{{ old('email') }}"
                                class="block w-full appearance-none rounded-lg border @error('email') border-red-300 dark:border-red-600 @else border-gray-300 dark:border-gray-600 @enderror px-4 py-3 placeholder-gray-400 shadow-sm focus:border-slate-500 focus:outline-none focus:ring-slate-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 sm:text-sm transition duration-150"
                                placeholder="{{ __('auth.staff.email_placeholder') }}"
                                aria-label="{{ __('auth.staff.email_label') }}"
                                aria-describedby="email-error"
                            >
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400" id="email-error" role="alert">
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('auth.staff.email_hint') }}
                        </p>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('auth.staff.password_label') }}
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <input 
                                id="password" 
                                name="password" 
                                type="password" 
                                autocomplete="current-password"
                                required
                                class="block w-full appearance-none rounded-lg border @error('password') border-red-300 dark:border-red-600 @else border-gray-300 dark:border-gray-600 @enderror px-4 py-3 placeholder-gray-400 shadow-sm focus:border-slate-500 focus:outline-none focus:ring-slate-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 sm:text-sm transition duration-150"
                                placeholder="{{ __('auth.staff.password_placeholder') }}"
                                aria-label="{{ __('auth.staff.password_label') }}"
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
                                class="h-4 w-4 rounded border-gray-300 text-slate-600 focus:ring-slate-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 transition duration-150"
                                aria-label="{{ __('auth.staff.remember_label') }}"
                            >
                            <label for="remember" class="ms-2 block text-sm text-gray-700 dark:text-gray-300">
                                {{ __('auth.staff.remember_label') }}
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="{{ route('password.request') }}" class="font-medium text-slate-600 hover:text-slate-500 dark:text-slate-400 dark:hover:text-slate-300 transition duration-150">
                                {{ __('auth.staff.forgot_password') }}
                            </a>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button 
                            type="submit"
                            class="flex w-full justify-center rounded-lg bg-slate-700 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition duration-150 ease-in-out transform hover:scale-[1.02] active:scale-[0.98]"
                            aria-label="{{ __('auth.staff.submit_button') }}"
                        >
                            {{ __('auth.staff.submit_button') }}
                        </button>
                    </div>
                </form>

                <!-- Additional Info -->
                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="bg-white dark:bg-gray-800 px-2 text-gray-500 dark:text-gray-400">
                                {{ __('auth.staff.staff_only') }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 text-center">
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ __('auth.staff.security_notice') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer Links -->
            <div class="mt-6 text-center">
                <a href="{{ url('/') }}" class="text-sm font-medium text-slate-600 hover:text-slate-500 dark:text-slate-400 dark:hover:text-slate-300 transition duration-150">
                    ← {{ __('auth.staff.back_home') }}
                </a>
            </div>

            <!-- Language Switcher -->
            <div class="mt-4 text-center">
                <div class="inline-flex rounded-lg shadow-sm" role="group">
                    <a href="{{ route('lang.switch', 'en') }}" 
                       class="px-4 py-2 text-sm font-medium {{ app()->getLocale() === 'en' ? 'bg-slate-700 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600' }} border border-gray-200 dark:border-gray-600 rounded-s-lg transition duration-150">
                        English
                    </a>
                    <a href="{{ route('lang.switch', 'ar') }}" 
                       class="px-4 py-2 text-sm font-medium {{ app()->getLocale() === 'ar' ? 'bg-slate-700 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600' }} border border-gray-200 dark:border-gray-600 rounded-e-lg transition duration-150">
                        العربية
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

