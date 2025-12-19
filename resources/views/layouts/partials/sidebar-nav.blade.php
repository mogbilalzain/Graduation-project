<!-- Dashboard -->
<a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} group flex items-center px-4 py-3.5 text-sm font-bold {{ request()->routeIs('admin.dashboard') ? 'text-white gradient-blue' : 'text-slate-300 hover:text-white hover:bg-slate-800/50' }} rounded-2xl shadow-lg transform hover:scale-105 transition-all duration-300">
    <div class="w-10 h-10 {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : 'bg-indigo-500/10' }} rounded-xl flex items-center justify-center ml-3 group-hover:bg-white/30 transition-all duration-300">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
        </svg>
    </div>
    <span>الرئيسية</span>
    @if(request()->routeIs('admin.dashboard'))
    <svg class="w-4 h-4 mr-auto opacity-0 group-hover:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
    </svg>
    @endif
</a>

<!-- Section: الإدارة الأكاديمية -->
<div class="pt-4 pb-2">
    <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">الإدارة الأكاديمية</p>
</div>

<a href="{{ route('admin.departments.index') }}" class="sidebar-link {{ request()->routeIs('admin.departments.*') ? 'active bg-slate-800/70' : '' }} group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
    <div class="w-10 h-10 bg-indigo-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-indigo-500/20 group-hover:scale-110 transition-all duration-300">
        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
    </div>
    <span>الأقسام</span>
    @php
        $departmentsCount = \App\Models\Department::count();
    @endphp
    <span class="mr-auto bg-indigo-500/20 text-indigo-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $departmentsCount }}</span>
</a>

<a href="{{ route('admin.programs.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
    <div class="w-10 h-10 bg-purple-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-purple-500/20 group-hover:scale-110 transition-all duration-300">
        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
    </div>
    <span>البرامج الأكاديمية</span>
    @php
        $programsCount = \App\Models\Program::count();
    @endphp
    <span class="mr-auto bg-purple-500/20 text-purple-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $programsCount }}</span>
</a>

<a href="{{ route('admin.courses.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
    <div class="w-10 h-10 bg-pink-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-pink-500/20 group-hover:scale-110 transition-all duration-300">
        <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
    </div>
    <span>المقررات الدراسية</span>
    @php
        $coursesCount = \App\Models\Course::count();
    @endphp
    <span class="mr-auto bg-pink-500/20 text-pink-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $coursesCount }}</span>
</a>

<a href="{{ route('admin.terms.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
    <div class="w-10 h-10 bg-blue-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-blue-500/20 group-hover:scale-110 transition-all duration-300">
        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
    </div>
    <span>الفصول الدراسية</span>
    @php
        $termsCount = \App\Models\Term::count();
    @endphp
    <span class="mr-auto bg-blue-500/20 text-blue-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $termsCount }}</span>
</a>

<!-- Section: القبول والتسجيل -->
<div class="pt-4 pb-2">
    <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">القبول والتسجيل</p>
</div>

<a href="{{ route('admin.form-templates.index') }}" class="sidebar-link {{ request()->routeIs('admin.form-templates.*') ? 'active bg-slate-800/70' : '' }} group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
    <div class="w-10 h-10 bg-orange-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-orange-500/20 group-hover:scale-110 transition-all duration-300">
        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
    </div>
    <span>الاستمارات</span>
    @php
        $formTemplatesCount = \App\Models\FormTemplate::count();
    @endphp
    <span class="mr-auto bg-orange-500/20 text-orange-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $formTemplatesCount }}</span>
</a>

<a href="{{ route('admin.applicants.index') }}" class="sidebar-link {{ request()->routeIs('admin.applicants.*') ? 'active bg-slate-800/70' : '' }} group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
    <div class="w-10 h-10 bg-teal-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-teal-500/20 group-hover:scale-110 transition-all duration-300">
        <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
    </div>
    <span>الطلبات المقدمة</span>
    @php
        $pendingCount = \App\Models\Applicant::where('status', 'pending')->count();
    @endphp
    @if($pendingCount > 0)
    <span class="mr-auto bg-red-500/20 text-red-300 text-xs font-bold px-2.5 py-1 rounded-lg animate-pulse">{{ $pendingCount }}</span>
    @endif
</a>

<a href="{{ route('admin.students.index') }}" class="sidebar-link {{ request()->routeIs('admin.students.*') ? 'active bg-slate-800/70' : '' }} group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
    <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-emerald-500/20 group-hover:scale-110 transition-all duration-300">
        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
    </div>
    <span>إدارة الطلاب</span>
    @php
        $studentsCount = \App\Models\Student::count();
    @endphp
    <span class="mr-auto bg-emerald-500/20 text-emerald-300 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $studentsCount }}</span>
</a>

<!-- Section: التقارير والإحصائيات -->
<div class="pt-4 pb-2">
    <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">التقارير والإحصائيات</p>
</div>

<a href="{{ route('admin.reports.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
    <div class="w-10 h-10 bg-green-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-green-500/20 group-hover:scale-110 transition-all duration-300">
        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
    </div>
    <span>التقارير</span>
</a>

<a href="{{ route('admin.audit-logs.index') }}" class="sidebar-link group flex items-center px-4 py-3.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/50 rounded-2xl transition-all duration-300">
    <div class="w-10 h-10 bg-yellow-500/10 rounded-xl flex items-center justify-center ml-3 group-hover:bg-yellow-500/20 group-hover:scale-110 transition-all duration-300">
        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>
    <span>سجل الأنشطة</span>
</a>

