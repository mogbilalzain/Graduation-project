@extends('layouts.dashboard')

@section('title', 'التقارير والإحصائيات - ' . config('app.name'))

@section('page-title', 'التقارير والإحصائيات')

@section('content')
    <!-- Filters Section -->
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">فلترة التقارير</h3>
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="term_id" class="block text-sm font-semibold text-gray-700 mb-2">الفصل الدراسي</label>
                <select name="term_id" id="term_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- جميع الفصول --</option>
                    @foreach($terms as $term)
                    <option value="{{ $term->id }}" {{ $termId == $term->id ? 'selected' : '' }}>
                        {{ $term->year }} - {{ $term->type }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="program_id" class="block text-sm font-semibold text-gray-700 mb-2">البرنامج الأكاديمي</label>
                <select name="program_id" id="program_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- جميع البرامج --</option>
                    @foreach($programs as $program)
                    <option value="{{ $program->id }}" {{ $programId == $program->id ? 'selected' : '' }}>
                        {{ $program->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="year" class="block text-sm font-semibold text-gray-700 mb-2">السنة</label>
                <input type="number" name="year" id="year" value="{{ $year }}" min="2020" max="2100" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-cyan-700 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                    <span class="flex items-center justify-center">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        عرض التقارير
                    </span>
                </button>
            </div>
        </form>
    </div>

    <!-- Reports Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 1. Admissions Report -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold mb-2">تقرير القبول</h3>
                        <p class="text-sm opacity-90">إحصائيات القبول للعام {{ $reports['admissions']['year'] }}</p>
                    </div>
                    <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            
            <div class="p-6">
                <!-- Key Metrics -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-4 rounded-xl">
                        <p class="text-sm text-gray-600 mb-1">إجمالي الطلبات</p>
                        <p class="text-3xl font-black text-purple-700">{{ number_format($reports['admissions']['total_applications']) }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-4 rounded-xl">
                        <p class="text-sm text-gray-600 mb-1">معدل القبول</p>
                        <p class="text-3xl font-black text-green-700">{{ $reports['admissions']['acceptance_rate'] }}%</p>
                    </div>
                </div>

                <!-- Status Breakdown -->
                <div class="mb-6">
                    <h4 class="text-sm font-bold text-gray-700 mb-3">حسب الحالة</h4>
                    <div class="space-y-2">
                        @foreach($reports['admissions']['by_status'] as $status => $count)
                        @php
                            $statusColors = [
                                'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'bar' => 'bg-yellow-500'],
                                'under_review' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'bar' => 'bg-blue-500'],
                                'accepted' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'bar' => 'bg-green-500'],
                                'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'bar' => 'bg-red-500'],
                                'waitlisted' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'bar' => 'bg-gray-500'],
                            ];
                            $colors = $statusColors[$status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'bar' => 'bg-gray-500'];
                            $percentage = $reports['admissions']['total_applications'] > 0 ? ($count / $reports['admissions']['total_applications']) * 100 : 0;
                        @endphp
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">{{ ucfirst($status) }}</span>
                            <span class="text-sm font-bold {{ $colors['text'] }}">{{ $count }}</span>
                        </div>
                        @php $widthStyle = $percentage . '%'; @endphp
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="{{ $colors['bar'] }} h-2 rounded-full transition-all duration-300" style="width: {{ $widthStyle }}"></div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Export Buttons -->
                <div class="flex space-x-2 space-x-reverse">
                    <a href="{{ route('admin.reports.export-csv', ['type' => 'admissions', 'year' => $year]) }}" 
                        class="flex-1 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors text-center">
                        CSV
                    </a>
                    <a href="{{ route('admin.reports.export-pdf', ['type' => 'admissions', 'year' => $year]) }}" 
                        class="flex-1 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition-colors text-center">
                        PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. Enrollment Report -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-cyan-600 p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold mb-2">تقرير التسجيل</h3>
                        <p class="text-sm opacity-90">إحصائيات الطلاب المسجلين</p>
                    </div>
                    <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
            
            <div class="p-6">
                <!-- Key Metrics -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-4 rounded-xl">
                        <p class="text-sm text-gray-600 mb-1">إجمالي الطلاب</p>
                        <p class="text-3xl font-black text-blue-700">{{ number_format($reports['enrollment']['total_students']) }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-4 rounded-xl">
                        <p class="text-sm text-gray-600 mb-1">طلاب جدد</p>
                        <p class="text-3xl font-black text-green-700">{{ number_format($reports['enrollment']['new_students']) }}</p>
                    </div>
                </div>

                <!-- By Program -->
                <div class="mb-6">
                    <h4 class="text-sm font-bold text-gray-700 mb-3">حسب البرنامج</h4>
                    <div class="space-y-3">
                        @foreach($reports['enrollment']['by_program'] as $item)
                        @php
                            $percentage = $reports['enrollment']['total_students'] > 0 ? ($item['count'] / $reports['enrollment']['total_students']) * 100 : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700">{{ $item['program'] }}</span>
                                <span class="text-sm font-bold text-blue-700">{{ $item['count'] }}</span>
                            </div>
                            @php $widthStyle = $percentage . '%'; @endphp
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-blue-500 to-cyan-600 h-2 rounded-full transition-all duration-300" style="width: {{ $widthStyle }}"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Export Buttons -->
                <div class="flex space-x-2 space-x-reverse">
                    <a href="{{ route('admin.reports.export-csv', ['type' => 'enrollment', 'term_id' => $termId]) }}" 
                        class="flex-1 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors text-center">
                        CSV
                    </a>
                    <a href="{{ route('admin.reports.export-pdf', ['type' => 'enrollment', 'term_id' => $termId]) }}" 
                        class="flex-1 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition-colors text-center">
                        PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- 3. Academic Performance Report -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold mb-2">تقرير الأداء الأكاديمي</h3>
                        <p class="text-sm opacity-90">معدلات النجاح والتقديرات</p>
                    </div>
                    <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
            
            <div class="p-6">
                <!-- Key Metrics -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-4 rounded-xl text-center">
                        <p class="text-xs text-gray-600 mb-1">المعدل العام</p>
                        <p class="text-2xl font-black text-green-700">{{ $reports['academic_performance']['average_gpa'] }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-4 rounded-xl text-center">
                        <p class="text-xs text-gray-600 mb-1">نسبة النجاح</p>
                        <p class="text-2xl font-black text-blue-700">{{ $reports['academic_performance']['pass_rate'] }}%</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-50 to-pink-50 p-4 rounded-xl text-center">
                        <p class="text-xs text-gray-600 mb-1">نسبة الرسوب</p>
                        <p class="text-2xl font-black text-red-700">{{ $reports['academic_performance']['fail_rate'] }}%</p>
                    </div>
                </div>

                <!-- Grade Distribution -->
                <div class="mb-6">
                    <h4 class="text-sm font-bold text-gray-700 mb-3">توزيع التقديرات</h4>
                    @if(count($reports['academic_performance']['grade_distribution']) > 0)
                    <div class="space-y-3">
                        @foreach(['A', 'B', 'C', 'D', 'F'] as $grade)
                        @php
                            $count = $reports['academic_performance']['grade_distribution'][$grade] ?? 0;
                            $total = $reports['academic_performance']['total_enrollments'] ?? 1;
                            $percentage = ($count / $total) * 100;
                            $gradeColors = [
                                'A' => ['bg' => 'bg-green-500', 'text' => 'text-green-700'],
                                'B' => ['bg' => 'bg-blue-500', 'text' => 'text-blue-700'],
                                'C' => ['bg' => 'bg-yellow-500', 'text' => 'text-yellow-700'],
                                'D' => ['bg' => 'bg-orange-500', 'text' => 'text-orange-700'],
                                'F' => ['bg' => 'bg-red-500', 'text' => 'text-red-700'],
                            ];
                            $colors = $gradeColors[$grade];
                        @endphp
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-bold {{ $colors['text'] }}">{{ $grade }}</span>
                                <span class="text-sm font-bold text-gray-700">{{ $count }} ({{ number_format($percentage, 1) }}%)</span>
                            </div>
                            @php $widthStyle = $percentage . '%'; @endphp
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="{{ $colors['bg'] }} h-2 rounded-full transition-all duration-300" style="width: {{ $widthStyle }}"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-500 text-center py-4">لا توجد بيانات متاحة</p>
                    @endif
                </div>

                <!-- Export Buttons -->
                <div class="flex space-x-2 space-x-reverse">
                    <a href="{{ route('admin.reports.export-csv', ['type' => 'performance', 'term_id' => $termId]) }}" 
                        class="flex-1 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors text-center">
                        CSV
                    </a>
                    <a href="{{ route('admin.reports.export-pdf', ['type' => 'performance', 'term_id' => $termId]) }}" 
                        class="flex-1 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition-colors text-center">
                        PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- 4. Course Utilization Report -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500 to-red-600 p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold mb-2">تقرير استغلال المقررات</h3>
                        <p class="text-sm opacity-90">نسب ملء الأقسام الدراسية</p>
                    </div>
                    <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>
            
            <div class="p-6">
                <!-- Key Metrics -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-gradient-to-br from-orange-50 to-red-50 p-4 rounded-xl text-center">
                        <p class="text-xs text-gray-600 mb-1">إجمالي الأقسام</p>
                        <p class="text-2xl font-black text-orange-700">{{ $reports['course_utilization']['total_sections'] }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-4 rounded-xl text-center">
                        <p class="text-xs text-gray-600 mb-1">متوسط الاستغلال</p>
                        <p class="text-2xl font-black text-green-700">{{ $reports['course_utilization']['average_capacity_utilization'] }}%</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-50 to-pink-50 p-4 rounded-xl text-center">
                        <p class="text-xs text-gray-600 mb-1">أقسام ممتلئة</p>
                        <p class="text-2xl font-black text-red-700">{{ $reports['course_utilization']['full_sections'] }}</p>
                    </div>
                </div>

                <!-- Top Sections -->
                <div class="mb-6">
                    <h4 class="text-sm font-bold text-gray-700 mb-3">أعلى الأقسام استغلالاً</h4>
                    @if(count($reports['course_utilization']['sections']) > 0)
                    <div class="space-y-2 max-h-64 overflow-y-auto custom-scrollbar">
                        @foreach(array_slice($reports['course_utilization']['sections'], 0, 5) as $section)
                        <div class="border-2 border-gray-200 rounded-lg p-3 hover:border-orange-300 transition-all">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-bold text-gray-900">{{ $section['course_code'] }}</span>
                                <span class="text-xs font-bold {{ $section['utilization'] >= 100 ? 'text-red-700 bg-red-100' : ($section['utilization'] >= 80 ? 'text-orange-700 bg-orange-100' : 'text-green-700 bg-green-100') }} px-2 py-1 rounded">
                                    {{ $section['utilization'] }}%
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>{{ $section['enrolled'] }} / {{ $section['capacity'] }}</span>
                                <span>القسم {{ $section['section'] }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-500 text-center py-4">لا توجد بيانات متاحة</p>
                    @endif
                </div>

                <!-- Export Buttons -->
                <div class="flex space-x-2 space-x-reverse">
                    <a href="{{ route('admin.reports.export-csv', ['type' => 'utilization', 'term_id' => $termId]) }}" 
                        class="flex-1 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors text-center">
                        CSV
                    </a>
                    <a href="{{ route('admin.reports.export-pdf', ['type' => 'utilization', 'term_id' => $termId]) }}" 
                        class="flex-1 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition-colors text-center">
                        PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #3b82f6, #06b6d4);
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #2563eb, #0891b2);
    }
</style>
@endpush

