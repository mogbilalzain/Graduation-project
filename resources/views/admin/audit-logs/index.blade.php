@extends('layouts.dashboard')

@section('title', 'سجلات التدقيق - ' . config('app.name'))

@section('page-title', 'سجلات التدقيق')

@section('content')
    <!-- Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-700">سجل الأنشطة والتدقيق</h3>
            <p class="text-sm text-gray-500 mt-1">تتبع جميع الأنشطة والتغييرات في النظام</p>
        </div>
        <a href="{{ route('admin.audit-logs.export') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-xl hover:from-green-700 hover:to-emerald-700 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            تصدير CSV
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">فلترة السجلات</h3>
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
            <!-- User Filter -->
            <div class="lg:col-span-2">
                <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-2">المستخدم</label>
                <select name="user_id" id="user_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- جميع المستخدمين --</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Filter -->
            <div>
                <label for="action" class="block text-sm font-semibold text-gray-700 mb-2">الإجراء</label>
                <select name="action" id="action" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- جميع الإجراءات --</option>
                    @foreach($actions as $action)
                    <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                        {{ ucfirst($action) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Model Type Filter -->
            <div>
                <label for="model_type" class="block text-sm font-semibold text-gray-700 mb-2">نوع الكيان</label>
                <select name="model_type" id="model_type" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- جميع الأنواع --</option>
                    @foreach($modelTypes as $type)
                    <option value="{{ $type }}" {{ request('model_type') == $type ? 'selected' : '' }}>
                        {{ class_basename($type) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- From Date -->
            <div>
                <label for="from_date" class="block text-sm font-semibold text-gray-700 mb-2">من تاريخ</label>
                <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- To Date -->
            <div>
                <label for="to_date" class="block text-sm font-semibold text-gray-700 mb-2">إلى تاريخ</label>
                <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Search -->
            <div class="lg:col-span-3">
                <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">البحث</label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                        placeholder="البحث في الإجراءات والتغييرات..."
                        class="w-full pr-10 px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <!-- Buttons -->
            <div class="lg:col-span-3 flex items-end space-x-2 space-x-reverse">
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                    فلترة
                </button>
                @if(request()->hasAny(['user_id', 'action', 'model_type', 'from_date', 'to_date', 'search']))
                <a href="{{ route('admin.audit-logs.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-300 transition-colors">
                    إلغاء
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">المستخدم</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">الإجراء</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">الكيان</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">عنوان IP</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">التاريخ</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($logs as $log)
                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-cyan-50 transition-all duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                        #{{ $log->id }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-full flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                            </div>
                            <div class="mr-3">
                                <p class="text-sm font-medium text-gray-900">{{ $log->user->name ?? 'النظام' }}</p>
                                <p class="text-xs text-gray-500">{{ $log->user->email ?? 'system@alnasr.edu' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $actionColors = [
                                'created' => ['bg' => 'bg-green-100', 'text' => 'text-green-700'],
                                'updated' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700'],
                                'deleted' => ['bg' => 'bg-red-100', 'text' => 'text-red-700'],
                                'login' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
                                'logout' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'],
                            ];
                            $colors = $actionColors[$log->action] ?? ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'];
                        @endphp
                        <span class="px-3 py-1.5 text-xs font-bold {{ $colors['bg'] }} {{ $colors['text'] }} rounded-full shadow-sm">
                            {{ ucfirst($log->action) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($log->auditable_type)
                        <div class="text-sm">
                            <p class="font-medium text-gray-900">{{ class_basename($log->auditable_type) }}</p>
                            @if($log->auditable_id)
                            <p class="text-xs text-gray-500">ID: {{ $log->auditable_id }}</p>
                            @endif
                        </div>
                        @else
                        <span class="text-sm text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-mono">
                        {{ $log->ip_address ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm">
                            <p class="font-medium text-gray-900">{{ $log->created_at->format('Y-m-d') }}</p>
                            <p class="text-xs text-gray-500">{{ $log->created_at->format('H:i:s') }}</p>
                            <p class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.audit-logs.show', $log) }}" class="text-blue-600 hover:text-blue-900 hover:bg-blue-50 p-2 rounded-lg transition-all inline-flex items-center" title="عرض التفاصيل">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="text-gray-500 text-lg font-semibold">لا توجد سجلات</p>
                        <p class="text-gray-400 text-sm mt-2">لم يتم العثور على أي سجلات تدقيق</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($logs->hasPages())
    <div class="mt-6">
        {{ $logs->links() }}
    </div>
    @endif
@endsection

@push('styles')
<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    tbody tr {
        animation: fadeIn 0.3s ease-out;
    }
</style>
@endpush

