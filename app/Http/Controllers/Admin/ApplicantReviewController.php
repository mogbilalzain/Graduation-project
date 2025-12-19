<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Program;
use App\Models\Term;
use App\Models\FormTemplate;
use App\Services\ApplicantReviewService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ApplicantReviewController extends Controller
{
    protected ApplicantReviewService $reviewService;

    public function __construct(ApplicantReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    /**
     * Display a listing of applicants for review
     */
    public function index(Request $request): View
    {
        $query = Applicant::with(['program', 'term', 'reviewer', 'formTemplate'])
            ->orderBy('submitted_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by program
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        // Filter by term
        if ($request->filled('term_id')) {
            $query->where('term_id', $request->term_id);
        }

        // Filter by form template
        if ($request->filled('form_template_id')) {
            $query->where('form_template_id', $request->form_template_id);
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $applicants = $query->paginate(20);

        // Get filter options
        $programs = Program::orderBy('name')->get();
        $terms = Term::orderBy('year', 'desc')->orderBy('type', 'desc')->get();
        $formTemplates = FormTemplate::orderBy('created_at', 'desc')->get();

        // Get statistics
        $stats = $this->reviewService->getReviewStatistics();

        return view('admin.applicants.index', compact(
            'applicants',
            'programs',
            'terms',
            'formTemplates',
            'stats'
        ));
    }

    /**
     * Display the specified applicant for review
     */
    public function show(Applicant $applicant): View
    {
        $applicant->load(['program', 'term', 'reviewer', 'documents', 'formTemplate', 'user', 'student']);

        return view('admin.applicants.show', compact('applicant'));
    }

    /**
     * Approve an applicant
     */
    public function approve(Request $request, Applicant $applicant): RedirectResponse
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $result = $this->reviewService->approve(
                $applicant,
                auth()->user(),
                $request->notes
            );

            return redirect()->route('admin.applicants.show', $applicant)
                ->with('success', 'تمت الموافقة على الطلب بنجاح! تم إنشاء حساب الطالب وإرسال بيانات الدخول للمتقدم.')
                ->with('info', 'البريد الجامعي: ' . $result['university_email']);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء الموافقة على الطلب: ' . $e->getMessage());
        }
    }

    /**
     * Reject an applicant
     */
    public function reject(Request $request, Applicant $applicant): RedirectResponse
    {
        $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        try {
            $this->reviewService->reject(
                $applicant,
                auth()->user(),
                $request->notes
            );

            return redirect()->route('admin.applicants.index')
                ->with('success', 'تم رفض الطلب وتم إرسال إشعار للمتقدم');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء رفض الطلب: ' . $e->getMessage());
        }
    }

    /**
     * Set applicant to under review
     */
    public function underReview(Applicant $applicant): RedirectResponse
    {
        try {
            $this->reviewService->setUnderReview($applicant, auth()->user());

            return redirect()->back()
                ->with('success', 'تم تحديث حالة الطلب إلى: قيد المراجعة');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * Waitlist an applicant
     */
    public function waitlist(Request $request, Applicant $applicant): RedirectResponse
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $this->reviewService->waitlist(
                $applicant,
                auth()->user(),
                $request->notes
            );

            return redirect()->route('admin.applicants.index')
                ->with('success', 'تم إضافة المتقدم إلى قائمة الانتظار');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }
}
