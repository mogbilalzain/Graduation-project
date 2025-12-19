@extends('layouts.student-layout')

@section('title', 'الملف الشخصي')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">الملف الشخصي</h1>
        <p class="text-sm text-gray-600 mt-1">عرض وإدارة معلوماتك الشخصية والأكاديمية</p>
    </div>

    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="mb-6 rounded-lg bg-green-50 p-4 border border-green-200">
            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-lg bg-red-50 p-4 border border-red-200">
            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Profile Card -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 p-6 text-white">
                        <div class="flex flex-col items-center">
                            <!-- Profile Photo -->
                            <div class="relative mb-4">
                                @if($student->photo_path)
                                <img src="{{ Storage::url($student->photo_path) }}" alt="{{ $student->user->name }}" 
                                    class="w-32 h-32 rounded-full border-4 border-white shadow-xl object-cover">
                                @else
                                <div class="w-32 h-32 rounded-full border-4 border-white shadow-xl bg-white flex items-center justify-center">
                                    <span class="text-5xl font-bold text-blue-600">{{ strtoupper(substr($student->user->name, 0, 1)) }}</span>
                                </div>
                                @endif
                                <button onclick="document.getElementById('photoInput').click()" 
                                    class="absolute bottom-0 right-0 bg-white text-blue-600 rounded-full p-2 shadow-lg hover:bg-blue-50 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Upload Photo Form -->
                            <form action="{{ route('student.profile.photo') }}" method="POST" enctype="multipart/form-data" id="photoForm" class="hidden">
                                @csrf
                                <input type="file" name="photo" id="photoInput" accept="image/*" onchange="document.getElementById('photoForm').submit()">
                            </form>

                            <h2 class="text-2xl font-bold text-center mb-1">{{ $student->user->name }}</h2>
                            <p class="text-blue-100 text-sm mb-1">{{ $student->student_id }}</p>
                            <p class="text-blue-100 text-sm">{{ $student->program->name }}</p>
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <!-- Quick Stats -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-3 bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl">
                                <p class="text-2xl font-black text-blue-600">{{ number_format($student->gpa, 2) }}</p>
                                <p class="text-xs text-gray-600 font-semibold">{{ __('ui.gpa') }}</p>
                            </div>
                            <div class="text-center p-3 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl">
                                <p class="text-2xl font-black text-green-600">{{ $student->earned_credit_hours }}</p>
                                <p class="text-xs text-gray-600 font-semibold">{{ __('ui.credits') }}</p>
                            </div>
                        </div>

                        <!-- Academic Standing -->
                        <div class="p-4 rounded-xl {{ 'bg-' . $standingDetails['color'] . '-50' }}">
                            <div class="flex items-center">
                                <span class="text-2xl ml-2">{{ $standingDetails['icon'] }}</span>
                                <div>
                                    <p class="text-sm font-bold {{ 'text-' . $standingDetails['color'] . '-700' }}">{{ __('ui.academic_standing') }}</p>
                                    <p class="text-xs {{ 'text-' . $standingDetails['color'] . '-600' }}">{{ $standingDetails['label'] }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-2 pt-4 border-t border-gray-200">
                            <a href="{{ route('student.profile.edit') }}" 
                                class="w-full flex items-center justify-center px-4 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-cyan-700 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                {{ __('ui.edit_profile') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Personal Information -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="border-b border-gray-200 pb-4 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            {{ __('ui.personal_information') }}
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.full_name') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->user->name }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.student_id') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->student_id }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.email') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->user->email }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.date_of_birth') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '-' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.gender') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->gender ? __('ui.' . $student->gender) : '-' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.nationality') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->nationality ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.national_id') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->national_id ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.phone') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->phone ?? '-' }}</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.address') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->address ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Academic Information -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="border-b border-gray-200 pb-4 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 ml-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            {{ __('ui.academic_information') }}
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.program') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->program->name }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.department') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->program->department->name }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.admission_term') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->admissionTerm->year }} - {{ $student->admissionTerm->type }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.admission_year') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->admission_year }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.current_level') }}</label>
                            <p class="text-base font-bold text-gray-900">{{ $student->current_level }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">{{ __('ui.status') }}</label>
                            @php
                                $statusColors = [
                                    'active' => ['bg' => 'bg-green-100', 'text' => 'text-green-700'],
                                    'suspended' => ['bg' => 'bg-red-100', 'text' => 'text-red-700'],
                                    'graduated' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700'],
                                    'withdrawn' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'],
                                ];
                                $colors = $statusColors[$student->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
                            @endphp
                            <span class="inline-block px-3 py-1 text-sm font-bold {{ $colors['bg'] }} {{ $colors['text'] }} rounded-full">
                                {{ __('ui.' . $student->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Documents -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="border-b border-gray-200 pb-4 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 ml-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            {{ __('ui.documents') }}
                        </h3>
                    </div>

                    <div class="space-y-4">
                        @foreach($documents as $doc)
                        <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-blue-300 transition-all">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-blue-100 to-cyan-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div class="mr-4">
                                        <p class="text-sm font-bold text-gray-900">{{ $doc['name'] }}</p>
                                        @if($doc['path'])
                                        <p class="text-xs text-gray-500">{{ number_format($doc['size'] / 1024, 2) }} KB</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2 space-x-reverse">
                                    @if($doc['status'] === 'approved')
                                    <span class="px-3 py-1 text-xs font-bold bg-green-100 text-green-700 rounded-full">
                                        ✓ {{ __('ui.uploaded') }}
                                    </span>
                                    @else
                                    <span class="px-3 py-1 text-xs font-bold bg-red-100 text-red-700 rounded-full">
                                        ✗ {{ __('ui.missing') }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

