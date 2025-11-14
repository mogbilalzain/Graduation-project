@extends('layouts.dashboard')

@section('title', 'تفاصيل سجل التدقيق #' . $log->id . ' - ' . config('app.name'))

@section('page-title', 'تفاصيل سجل التدقيق #' . $log->id)

@section('content')
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex items-center justify-between">
            <ol class="inline-flex items-center space-x-2 space-x-reverse">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-blue-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <a href="{{ route('admin.audit-logs.index') }}" class="mr-2 text-gray-500 hover:text-blue-600 transition-colors">سجلات التدقيق</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="mr-2 text-gray-700 font-medium">#{{ $log->id }}</span>
                    </div>
                </li>
            </ol>
            
            <a href="{{ route('admin.audit-logs.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-colors">
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                رجوع
            </a>
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info Card -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Action Info -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="border-b border-gray-200 pb-4 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center">
                        <svg class="w-6 h-6 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        معلومات الإجراء
                    </h2>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-semibold text-gray-500 mb-2 block">الإجراء</label>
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
                        <span class="inline-block px-4 py-2 text-sm font-bold {{ $colors['bg'] }} {{ $colors['text'] }} rounded-full shadow-sm">
                            {{ ucfirst($log->action) }}
                        </span>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-500 mb-2 block">التاريخ والوقت</label>
                        <p class="text-base font-bold text-gray-900">{{ $log->created_at->format('Y-m-d H:i:s') }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $log->created_at->diffForHumans() }}</p>
                    </div>

                    @if($log->auditable_type)
                    <div>
                        <label class="text-sm font-semibold text-gray-500 mb-2 block">نوع الكيان</label>
                        <p class="text-base font-bold text-gray-900">{{ class_basename($log->auditable_type) }}</p>
                    </div>
                    @endif

                    @if($log->auditable_id)
                    <div>
                        <label class="text-sm font-semibold text-gray-500 mb-2 block">معرّف الكيان</label>
                        <p class="text-base font-bold text-gray-900">#{{ $log->auditable_id }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Changes -->
            @if(!empty($oldValues) || !empty($newValues))
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="border-b border-gray-200 pb-4 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center">
                        <svg class="w-6 h-6 ml-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        التغييرات
                    </h2>
                </div>

                <div class="space-y-4">
                    @if(!empty($oldValues) && !empty($newValues))
                        @foreach($newValues as $key => $newValue)
                            @if(isset($oldValues[$key]) && $oldValues[$key] != $newValue)
                            <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-blue-300 transition-all">
                                <h3 class="text-sm font-bold text-gray-700 mb-3">{{ ucfirst(str_replace('_', ' ', $key)) }}</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-red-50 p-3 rounded-lg">
                                        <p class="text-xs font-semibold text-red-600 mb-1">القيمة القديمة:</p>
                                        <p class="text-sm text-gray-900 font-medium break-words">{{ $oldValues[$key] ?? 'null' }}</p>
                                    </div>
                                    <div class="bg-green-50 p-3 rounded-lg">
                                        <p class="text-xs font-semibold text-green-600 mb-1">القيمة الجديدة:</p>
                                        <p class="text-sm text-gray-900 font-medium break-words">{{ $newValue ?? 'null' }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    @elseif(!empty($newValues))
                        <div class="bg-green-50 p-4 rounded-xl">
                            <h3 class="text-sm font-bold text-green-700 mb-3">القيم الجديدة:</h3>
                            <div class="space-y-2">
                                @foreach($newValues as $key => $value)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-semibold text-gray-700">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
                                    <span class="text-sm text-gray-900">{{ $value }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif(!empty($oldValues))
                        <div class="bg-red-50 p-4 rounded-xl">
                            <h3 class="text-sm font-bold text-red-700 mb-3">القيم المحذوفة:</h3>
                            <div class="space-y-2">
                                @foreach($oldValues as $key => $value)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-semibold text-gray-700">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
                                    <span class="text-sm text-gray-900">{{ $value }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- User Info Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">معلومات المستخدم</h3>
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0 h-16 w-16 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                        {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                    </div>
                    <div class="mr-4">
                        <p class="text-base font-bold text-gray-900">{{ $log->user->name ?? 'النظام' }}</p>
                        <p class="text-sm text-gray-500">{{ $log->user->email ?? 'system@alnasr.edu' }}</p>
                    </div>
                </div>
                @if($log->user)
                <div class="space-y-3 mt-4 pt-4 border-t border-gray-200">
                    <div>
                        <label class="text-xs font-semibold text-gray-500">معرّف المستخدم</label>
                        <p class="text-sm font-bold text-gray-900">#{{ $log->user->id }}</p>
                    </div>
                    @if($log->user->roles->isNotEmpty())
                    <div>
                        <label class="text-xs font-semibold text-gray-500">الدور</label>
                        @foreach($log->user->roles as $role)
                        <span class="inline-block px-2 py-1 text-xs font-bold bg-purple-100 text-purple-700 rounded-full mt-1">
                            {{ $role->name }}
                        </span>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif
            </div>

            <!-- Technical Info Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">معلومات تقنية</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-500">عنوان IP</label>
                        <p class="text-sm font-mono font-bold text-gray-900">{{ $log->ip_address ?? '-' }}</p>
                    </div>
                    @if($log->user_agent)
                    <div>
                        <label class="text-xs font-semibold text-gray-500">User Agent</label>
                        <p class="text-xs text-gray-600 break-all">{{ $log->user_agent }}</p>
                    </div>
                    @endif
                    <div>
                        <label class="text-xs font-semibold text-gray-500">معرّف السجل</label>
                        <p class="text-sm font-bold text-gray-900">#{{ $log->id }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

