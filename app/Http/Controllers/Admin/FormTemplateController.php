<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FormTemplateController extends Controller
{
    /**
     * Display a listing of form templates
     */
    public function index(): View
    {
        $formTemplates = FormTemplate::withCount('applicants')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.form-templates.index', compact('formTemplates'));
    }

    /**
     * Show the form for creating a new form template
     */
    public function create(): View
    {
        return view('admin.form-templates.create');
    }

    /**
     * Store a newly created form template
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:form_templates,slug',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'max_submissions' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        // Auto-generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Set default config for now (can be customized later)
        $validated['config'] = [
            'fields' => [
                ['name' => 'first_name', 'type' => 'text', 'required' => true, 'label' => 'الاسم الأول'],
                ['name' => 'last_name', 'type' => 'text', 'required' => true, 'label' => 'اسم العائلة'],
                ['name' => 'email', 'type' => 'email', 'required' => true, 'label' => 'البريد الإلكتروني'],
                ['name' => 'phone', 'type' => 'tel', 'required' => true, 'label' => 'رقم الهاتف'],
                ['name' => 'date_of_birth', 'type' => 'date', 'required' => true, 'label' => 'تاريخ الميلاد'],
                ['name' => 'gender', 'type' => 'select', 'required' => true, 'label' => 'الجنس', 'options' => ['male' => 'ذكر', 'female' => 'أنثى']],
                ['name' => 'nationality', 'type' => 'text', 'required' => true, 'label' => 'الجنسية'],
                ['name' => 'address', 'type' => 'textarea', 'required' => true, 'label' => 'العنوان'],
                ['name' => 'high_school_name', 'type' => 'text', 'required' => true, 'label' => 'اسم الثانوية'],
                ['name' => 'high_school_gpa', 'type' => 'number', 'required' => true, 'label' => 'المعدل', 'min' => 0, 'max' => 4, 'step' => 0.01],
                ['name' => 'high_school_graduation_year', 'type' => 'number', 'required' => true, 'label' => 'سنة التخرج', 'min' => 1950],
                ['name' => 'personal_statement', 'type' => 'textarea', 'required' => true, 'label' => 'البيان الشخصي', 'min_length' => 100],
            ],
        ];

        $formTemplate = FormTemplate::create($validated);

        return redirect()->route('admin.form-templates.index')
            ->with('success', 'تم إنشاء الاستمارة بنجاح');
    }

    /**
     * Display the specified form template
     */
    public function show(FormTemplate $formTemplate): View
    {
        $formTemplate->load(['applicants' => function($query) {
            $query->latest()->limit(10);
        }]);

        $stats = [
            'total_submissions' => $formTemplate->applicants()->count(),
            'pending' => $formTemplate->applicants()->where('status', 'pending')->count(),
            'under_review' => $formTemplate->applicants()->where('status', 'under_review')->count(),
            'accepted' => $formTemplate->applicants()->where('status', 'accepted')->count(),
            'rejected' => $formTemplate->applicants()->where('status', 'rejected')->count(),
        ];

        return view('admin.form-templates.show', compact('formTemplate', 'stats'));
    }

    /**
     * Show the form for editing the form template
     */
    public function edit(FormTemplate $formTemplate): View
    {
        return view('admin.form-templates.edit', compact('formTemplate'));
    }

    /**
     * Update the specified form template
     */
    public function update(Request $request, FormTemplate $formTemplate): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:form_templates,slug,' . $formTemplate->id,
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'max_submissions' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        // Update slug if title changed and slug not provided
        if ($request->filled('title') && !$request->filled('slug')) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $formTemplate->update($validated);

        return redirect()->route('admin.form-templates.index')
            ->with('success', 'تم تحديث الاستمارة بنجاح');
    }

    /**
     * Remove the specified form template
     */
    public function destroy(FormTemplate $formTemplate): RedirectResponse
    {
        // Check if there are any applicants
        if ($formTemplate->applicants()->exists()) {
            return redirect()->route('admin.form-templates.index')
                ->with('error', 'لا يمكن حذف الاستمارة لأنها تحتوي على طلبات');
        }

        $formTemplate->delete();

        return redirect()->route('admin.form-templates.index')
            ->with('success', 'تم حذف الاستمارة بنجاح');
    }

    /**
     * Toggle the active status of the form template
     */
    public function toggle(FormTemplate $formTemplate): RedirectResponse
    {
        $formTemplate->update([
            'is_active' => !$formTemplate->is_active,
        ]);

        $status = $formTemplate->is_active ? 'مفعلة' : 'معطلة';

        return redirect()->back()
            ->with('success', "تم تحديث حالة الاستمارة إلى: {$status}");
    }

    /**
     * Change the status of the form template
     */
    public function changeStatus(Request $request, FormTemplate $formTemplate): RedirectResponse
    {
        $validated = $request->validate([
            'status_action' => 'required|in:activate,deactivate,schedule_start,schedule_end,remove_schedule',
        ]);

        switch ($validated['status_action']) {
            case 'activate':
                // تفعيل فوري - إزالة التواريخ
                $formTemplate->update([
                    'is_active' => true,
                    'start_date' => null,
                    'end_date' => null,
                ]);
                $message = 'تم تفعيل الاستمارة بنجاح (متاحة فوراً)';
                break;

            case 'deactivate':
                // تعطيل
                $formTemplate->update([
                    'is_active' => false,
                ]);
                $message = 'تم تعطيل الاستمارة بنجاح';
                break;

            case 'schedule_start':
                // جدولة من تاريخ معين
                $request->validate([
                    'start_date' => 'required|date',
                ]);
                $formTemplate->update([
                    'is_active' => true,
                    'start_date' => $request->start_date,
                ]);
                $message = 'تم جدولة الاستمارة - ستبدأ في: ' . $request->start_date;
                break;

            case 'schedule_end':
                // جدولة حتى تاريخ معين
                $request->validate([
                    'end_date' => 'required|date|after_or_equal:today',
                ]);
                $formTemplate->update([
                    'is_active' => true,
                    'end_date' => $request->end_date,
                ]);
                $message = 'تم جدولة الاستمارة - ستنتهي في: ' . $request->end_date;
                break;

            case 'remove_schedule':
                // إزالة الجدولة
                $formTemplate->update([
                    'start_date' => null,
                    'end_date' => null,
                ]);
                $message = 'تم إزالة الجدولة من الاستمارة';
                break;

            default:
                return redirect()->back()->with('error', 'إجراء غير صالح');
        }

        return redirect()->back()->with('success', $message);
    }
}
