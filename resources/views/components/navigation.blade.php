@php
    $user = Auth::user();
    $isRTL = app()->getLocale() === 'ar';
@endphp

<nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50" role="navigation" aria-label="{{ __('Main Navigation') }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left Section: Logo and Main Nav -->
            <div class="flex">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2 {{ $isRTL ? 'space-x-reverse' : '' }}" aria-label="{{ __('Home') }}">
                        <svg class="h-8 w-8 text-indigo-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
                        </svg>
                        <span class="text-xl font-bold text-gray-900 dark:text-white hidden sm:block">
                            {{ __('Al-Nasr University') }}
                        </span>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                @auth
                <div class="hidden sm:{{ $isRTL ? 'mr' : 'ml' }}-10 sm:flex sm:space-x-8 {{ $isRTL ? 'sm:space-x-reverse' : '' }}">
                    @if($user->hasRole('student'))
                        <x-nav-link href="{{ route('student.dashboard') }}" :active="request()->routeIs('student.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('student.registration.index') }}" :active="request()->routeIs('student.registration.*')">
                            {{ __('Registration') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('student.schedule.index') }}" :active="request()->routeIs('student.schedule.*')">
                            {{ __('Schedule') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('student.transcript.show') }}" :active="request()->routeIs('student.transcript.*')">
                            {{ __('Transcript') }}
                        </x-nav-link>
                    @elseif($user->hasRole('admin'))
                        <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.departments.index') }}" :active="request()->routeIs('admin.departments.*')">
                            {{ __('Catalog') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.terms.index') }}" :active="request()->routeIs('admin.terms.*')">
                            {{ __('Terms') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.reports.index') }}" :active="request()->routeIs('admin.reports.*')">
                            {{ __('Reports') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.audit-logs.index') }}" :active="request()->routeIs('admin.audit-logs.*')">
                            {{ __('Audit Logs') }}
                        </x-nav-link>
                    @elseif($user->hasRole('registrar'))
                        <x-nav-link href="{{ route('registrar.dashboard') }}" :active="request()->routeIs('registrar.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('registrar.registrations.index') }}" :active="request()->routeIs('registrar.registrations.*')">
                            {{ __('Registrations') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.audit-logs.index') }}" :active="request()->routeIs('admin.audit-logs.*')">
                            {{ __('Audit Logs') }}
                        </x-nav-link>
                    @elseif($user->hasRole('faculty'))
                        <x-nav-link href="{{ route('instructor.dashboard') }}" :active="request()->routeIs('instructor.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link href="{{ route('instructor.grades.index') }}" :active="request()->routeIs('instructor.grades.*')">
                            {{ __('Grades') }}
                        </x-nav-link>
                    @endif
                </div>
                @endauth
            </div>

            <!-- Right Section: User Menu and Language Switcher -->
            <div class="flex items-center space-x-4 {{ $isRTL ? 'space-x-reverse' : '' }}">
                <!-- Language Switcher -->
                <div class="relative inline-block text-left">
                    <button type="button" 
                            @click="$refs.langMenu.classList.toggle('hidden')"
                            @click.away="$refs.langMenu.classList.add('hidden')"
                            class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 text-sm leading-4 font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition"
                            aria-label="{{ __('Change Language') }}"
                            aria-expanded="false"
                            aria-haspopup="true">
                        <svg class="h-5 w-5 {{ $isRTL ? 'ml-1' : 'mr-1' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                        </svg>
                        {{ app()->getLocale() === 'ar' ? 'عربي' : 'English' }}
                    </button>

                    <div x-ref="langMenu" class="hidden origin-top-{{ $isRTL ? 'left' : 'right' }} absolute {{ $isRTL ? 'left' : 'right' }}-0 mt-2 w-40 rounded-md shadow-lg bg-white dark:bg-gray-700 ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical">
                        <div class="py-1" role="none">
                            <a href="{{ route('lang.switch', 'en') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 {{ app()->getLocale() === 'en' ? 'bg-gray-50 dark:bg-gray-600 font-semibold' : '' }}" 
                               role="menuitem">
                                🇬🇧 English
                            </a>
                            <a href="{{ route('lang.switch', 'ar') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 {{ app()->getLocale() === 'ar' ? 'bg-gray-50 dark:bg-gray-600 font-semibold' : '' }}" 
                               role="menuitem">
                                🇸🇦 العربية
                            </a>
                        </div>
                    </div>
                </div>

                <!-- User Menu -->
                @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" 
                            @click.away="open = false"
                            class="flex items-center space-x-2 {{ $isRTL ? 'space-x-reverse' : '' }} text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            aria-label="{{ __('User Menu') }}"
                            aria-expanded="false"
                            aria-haspopup="true">
                        <div class="h-8 w-8 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span class="hidden md:block text-gray-700 dark:text-gray-300 font-medium">
                            {{ $user->name }}
                        </span>
                        <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="origin-top-{{ $isRTL ? 'left' : 'right' }} absolute {{ $isRTL ? 'left' : 'right' }}-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white dark:bg-gray-700 ring-1 ring-black ring-opacity-5 focus:outline-none"
                         role="menu"
                         style="display: none;">
                        <div class="px-4 py-2 text-xs text-gray-400 dark:text-gray-500 border-b border-gray-200 dark:border-gray-600">
                            {{ $user->email }}
                        </div>
                        
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600" role="menuitem">
                            {{ __('Profile') }}
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600" role="menuitem">
                            {{ __('Settings') }}
                        </a>
                        
                        <form method="POST" action="@if($user->hasRole('student')){{ route('student.logout') }}@elseif($user->hasRole('admin') || $user->hasRole('registrar')){{ route('staff.logout') }}@else{{ route('student.logout') }}@endif">
                            @csrf
                            <button type="submit" class="block w-full text-{{ $isRTL ? 'right' : 'left' }} px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-600" role="menuitem">
                                {{ __('Logout') }}
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('student.login') }}" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium">
                    {{ __('Login') }}
                </a>
                @endauth

                <!-- Mobile menu button -->
                <button @click="sidebarOpen = !sidebarOpen" 
                        class="sm:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500"
                        aria-label="{{ __('Toggle menu') }}"
                        aria-expanded="false">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    @auth
    <div x-show="sidebarOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="sm:hidden border-t border-gray-200 dark:border-gray-700"
         style="display: none;">
        <div class="pt-2 pb-3 space-y-1">
            @if($user->hasRole('student'))
                <x-mobile-nav-link href="{{ route('student.dashboard') }}" :active="request()->routeIs('student.dashboard')">
                    {{ __('Dashboard') }}
                </x-mobile-nav-link>
                <x-mobile-nav-link href="{{ route('student.registration.index') }}" :active="request()->routeIs('student.registration.*')">
                    {{ __('Registration') }}
                </x-mobile-nav-link>
                <x-mobile-nav-link href="{{ route('student.schedule.index') }}" :active="request()->routeIs('student.schedule.*')">
                    {{ __('Schedule') }}
                </x-mobile-nav-link>
                <x-mobile-nav-link href="{{ route('student.transcript.show') }}" :active="request()->routeIs('student.transcript.*')">
                    {{ __('Transcript') }}
                </x-mobile-nav-link>
            @elseif($user->hasRole('admin'))
                <x-mobile-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Dashboard') }}
                </x-mobile-nav-link>
                <x-mobile-nav-link href="{{ route('admin.departments.index') }}" :active="request()->routeIs('admin.departments.*')">
                    {{ __('Catalog') }}
                </x-mobile-nav-link>
                <x-mobile-nav-link href="{{ route('admin.reports.index') }}" :active="request()->routeIs('admin.reports.*')">
                    {{ __('Reports') }}
                </x-mobile-nav-link>
            @elseif($user->hasRole('registrar'))
                <x-mobile-nav-link href="{{ route('registrar.dashboard') }}" :active="request()->routeIs('registrar.dashboard')">
                    {{ __('Dashboard') }}
                </x-mobile-nav-link>
                <x-mobile-nav-link href="{{ route('registrar.registrations.index') }}" :active="request()->routeIs('registrar.registrations.*')">
                    {{ __('Registrations') }}
                </x-mobile-nav-link>
            @elseif($user->hasRole('faculty'))
                <x-mobile-nav-link href="{{ route('instructor.dashboard') }}" :active="request()->routeIs('instructor.dashboard')">
                    {{ __('Dashboard') }}
                </x-mobile-nav-link>
                <x-mobile-nav-link href="{{ route('instructor.grades.index') }}" :active="request()->routeIs('instructor.grades.*')">
                    {{ __('Grades') }}
                </x-mobile-nav-link>
            @endif
        </div>
    </div>
    @endauth
</nav>

