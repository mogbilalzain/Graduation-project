@extends('layouts.dashboard')

@section('title', 'إدارة الاستمارات')
@section('page-title', 'إدارة الاستمارات')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">الاستمارات الديناميكية</h2>
            <p class="mt-1 text-sm text-gray-600">إدارة استمارات التسجيل وتفعيلها/تعطيلها</p>
        </div>
        <a href="{{ route('admin.form-templates.create') }}"
           class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg font-bold inline-flex items-center">
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            إنشاء استمارة جديدة
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="mr-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $formTemplates->where('is_active', true)->count() }}</p>
                    <p class="text-sm text-gray-600">نشطة</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gray-100 rounded-lg">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div class="mr-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $formTemplates->where('is_active', false)->count() }}</p>
                    <p class="text-sm text-gray-600">غير نشطة</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="mr-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $formTemplates->total() }}</p>
                    <p class="text-sm text-gray-600">إجمالي</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="mr-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $formTemplates->sum(fn($t) => $t->applicants_count) }}</p>
                    <p class="text-sm text-gray-600">الطلبات</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Templates List -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4">
            <h3 class="text-lg font-bold text-white">قائمة الاستمارات</h3>
        </div>

        @if($formTemplates->isEmpty())
            <div class="text-center py-12">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">لا توجد استمارات</h3>
                <p class="mt-2 text-sm text-gray-600">ابدأ بإنشاء استمارة تسجيل جديدة</p>
                <a href="{{ route('admin.form-templates.create') }}"
                   class="mt-6 inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    إنشاء استمارة
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                الاستمارة
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                الحالة
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                الفترة
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                الطلبات
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                الإجراءات
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($formTemplates as $template)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $template->title }}</div>
                                <div class="text-sm text-gray-600">/form/{{ $template->slug }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="relative inline-block text-right">
                                    <!-- Current Status Badge (Clickable) -->
                                    <button onclick="toggleStatusDropdown({{ $template->id }})" 
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold transition-all hover:shadow-md cursor-pointer
                                                   @if($template->is_active && $template->isAvailable())
                                                       bg-green-100 text-green-800 hover:bg-green-200
                                                   @elseif($template->is_active && !$template->isAvailable())
                                                       bg-yellow-100 text-yellow-800 hover:bg-yellow-200
                                                   @else
                                                       bg-gray-100 text-gray-800 hover:bg-gray-200
                                                   @endif">
                                        <span class="w-2 h-2 rounded-full ml-2
                                              @if($template->is_active && $template->isAvailable())
                                                  bg-green-500
                                              @elseif($template->is_active && !$template->isAvailable())
                                                  bg-yellow-500
                                              @else
                                                  bg-gray-500
                                              @endif"></span>
                                        <span>
                                            @if($template->is_active && $template->isAvailable())
                                                نشطة
                                            @elseif($template->is_active && !$template->isAvailable())
                                                مجدولة
                                            @else
                                                غير نشطة
                                            @endif
                                        </span>
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>

                                    <!-- Status Dropdown Menu -->
                                    <div id="status-dropdown-{{ $template->id }}" 
                                         class="hidden absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-2xl border border-gray-200 z-50">
                                        
                                        <!-- Activate -->
                                        <form action="{{ route('admin.form-templates.change-status', $template) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status_action" value="activate">
                                            <button type="submit" 
                                                    class="w-full flex items-center px-4 py-3 text-sm hover:bg-green-50 transition-colors border-b border-gray-100">
                                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center ml-3">
                                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                </div>
                                                <div class="text-right flex-1">
                                                    <p class="font-semibold text-gray-900">تفعيل فوري</p>
                                                    <p class="text-xs text-gray-500">متاحة للجميع الآن</p>
                                                </div>
                                            </button>
                                        </form>

                                        <!-- Deactivate -->
                                        <form action="{{ route('admin.form-templates.change-status', $template) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status_action" value="deactivate">
                                            <button type="submit" 
                                                    class="w-full flex items-center px-4 py-3 text-sm hover:bg-gray-50 transition-colors border-b border-gray-100">
                                                <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center ml-3">
                                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </div>
                                                <div class="text-right flex-1">
                                                    <p class="font-semibold text-gray-900">تعطيل</p>
                                                    <p class="text-xs text-gray-500">إيقاف الاستمارة</p>
                                                </div>
                                            </button>
                                        </form>

                                        <!-- Schedule Start -->
                                        <button onclick="openScheduleModal({{ $template->id }}, 'start')" 
                                                class="w-full flex items-center px-4 py-3 text-sm hover:bg-blue-50 transition-colors border-b border-gray-100">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center ml-3">
                                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <div class="text-right flex-1">
                                                <p class="font-semibold text-gray-900">جدولة البداية</p>
                                                <p class="text-xs text-gray-500">تحديد تاريخ البدء</p>
                                            </div>
                                        </button>

                                        <!-- Schedule End -->
                                        <button onclick="openScheduleModal({{ $template->id }}, 'end')" 
                                                class="w-full flex items-center px-4 py-3 text-sm hover:bg-orange-50 transition-colors border-b border-gray-100">
                                            <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center ml-3">
                                                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <div class="text-right flex-1">
                                                <p class="font-semibold text-gray-900">جدولة النهاية</p>
                                                <p class="text-xs text-gray-500">تحديد تاريخ الانتهاء</p>
                                            </div>
                                        </button>

                                        <!-- Remove Schedule -->
                                        @if($template->start_date || $template->end_date)
                                        <form action="{{ route('admin.form-templates.change-status', $template) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status_action" value="remove_schedule">
                                            <button type="submit" 
                                                    class="w-full flex items-center px-4 py-3 text-sm hover:bg-purple-50 transition-colors rounded-b-lg">
                                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center ml-3">
                                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </div>
                                                <div class="text-right flex-1">
                                                    <p class="font-semibold text-gray-900">إزالة الجدولة</p>
                                                    <p class="text-xs text-gray-500">حذف التواريخ المحددة</p>
                                                </div>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                @if($template->start_date || $template->end_date)
                                    <div class="space-y-1">
                                        @if($template->start_date)
                                            <div>من: {{ $template->start_date->format('Y-m-d') }}</div>
                                        @endif
                                        @if($template->end_date)
                                            <div>إلى: {{ $template->end_date->format('Y-m-d') }}</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400">غير محدد</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-gray-400 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <span class="text-lg font-bold text-gray-900">{{ $template->applicants_count }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <!-- View -->
                                    <a href="{{ route('form.show', $template->slug) }}" target="_blank"
                                       class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                       title="عرض الاستمارة">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('admin.form-templates.edit', $template) }}"
                                       class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors"
                                       title="تعديل">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    <!-- Toggle Active -->
                                    <form action="{{ route('admin.form-templates.toggle', $template) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="p-2 {{ $template->is_active ? 'text-red-600 hover:bg-red-50' : 'text-green-600 hover:bg-green-50' }} rounded-lg transition-colors"
                                                title="{{ $template->is_active ? 'تعطيل' : 'تفعيل' }}">
                                            @if($template->is_active)
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            @endif
                                        </button>
                                    </form>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.form-templates.destroy', $template) }}" method="POST" 
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذه الاستمارة؟')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                title="حذف">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Schedule Modal -->
<div id="schedule-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4 rounded-t-xl">
            <h3 class="text-lg font-bold text-white" id="modal-title">جدولة الاستمارة</h3>
        </div>
        <form id="schedule-form" method="POST" class="p-6">
            @csrf
            <input type="hidden" name="status_action" id="schedule-action">
            
            <div class="mb-4">
                <label for="schedule-date" class="block text-sm font-semibold text-gray-700 mb-2" id="date-label">
                    التاريخ
                </label>
                <input type="date" 
                       name="start_date" 
                       id="schedule-date" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       required>
                <p class="mt-2 text-xs text-gray-500" id="date-help">
                    اختر التاريخ المناسب
                </p>
            </div>

            <div class="flex gap-3">
                <button type="button" 
                        onclick="closeScheduleModal()"
                        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 font-semibold transition-colors">
                    إلغاء
                </button>
                <button type="submit"
                        class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 font-bold transition-all shadow-lg">
                    حفظ
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentTemplateId = null;

    // Toggle status dropdown
    function toggleStatusDropdown(id) {
        const dropdown = document.getElementById('status-dropdown-' + id);
        const allDropdowns = document.querySelectorAll('[id^="status-dropdown-"]');
        
        // Close all other dropdowns
        allDropdowns.forEach(d => {
            if (d.id !== 'status-dropdown-' + id) {
                d.classList.add('hidden');
            }
        });
        
        // Toggle current dropdown
        dropdown.classList.toggle('hidden');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdowns = document.querySelectorAll('[id^="status-dropdown-"]');
        const buttons = document.querySelectorAll('[onclick^="toggleStatusDropdown"]');
        
        let clickedInside = false;
        buttons.forEach(button => {
            if (button.contains(event.target)) {
                clickedInside = true;
            }
        });
        
        dropdowns.forEach(dropdown => {
            if (!dropdown.contains(event.target) && !clickedInside) {
                dropdown.classList.add('hidden');
            }
        });
    });

    // Open schedule modal
    function openScheduleModal(templateId, type) {
        currentTemplateId = templateId;
        const modal = document.getElementById('schedule-modal');
        const form = document.getElementById('schedule-form');
        const action = document.getElementById('schedule-action');
        const title = document.getElementById('modal-title');
        const label = document.getElementById('date-label');
        const help = document.getElementById('date-help');
        const dateInput = document.getElementById('schedule-date');
        
        // Set form action
        form.action = `/admin/form-templates/${templateId}/change-status`;
        
        // Configure based on type
        if (type === 'start') {
            action.value = 'schedule_start';
            dateInput.name = 'start_date';
            title.textContent = 'جدولة تاريخ البداية';
            label.textContent = 'تاريخ البدء';
            help.textContent = 'الاستمارة ستصبح متاحة من هذا التاريخ';
        } else {
            action.value = 'schedule_end';
            dateInput.name = 'end_date';
            title.textContent = 'جدولة تاريخ الانتهاء';
            label.textContent = 'تاريخ الانتهاء';
            help.textContent = 'الاستمارة ستتوقف عن العمل في هذا التاريخ';
        }
        
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
        dateInput.value = '';
        
        // Close status dropdown
        const statusDropdown = document.getElementById('status-dropdown-' + templateId);
        if (statusDropdown) {
            statusDropdown.classList.add('hidden');
        }
        
        // Show modal
        modal.classList.remove('hidden');
    }

    // Close schedule modal
    function closeScheduleModal() {
        const modal = document.getElementById('schedule-modal');
        modal.classList.add('hidden');
        currentTemplateId = null;
    }

    // Close modal on outside click
    document.getElementById('schedule-modal')?.addEventListener('click', function(event) {
        if (event.target === this) {
            closeScheduleModal();
        }
    });

    // Close modal on ESC key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeScheduleModal();
        }
    });
</script>
@endsection
