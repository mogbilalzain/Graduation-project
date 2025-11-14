<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\GraduationApplicationRequest;
use App\Models\GraduationApplication;
use App\Services\GraduationService;
use App\Services\DegreeAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Phase 9: Graduation Module Controller
 * Handles graduation eligibility, application, and transcript
 */
class GraduationController extends Controller
{
    protected $graduationService;
    protected $degreeAuditService;

    public function __construct(GraduationService $graduationService, DegreeAuditService $degreeAuditService)
    {
        $this->graduationService = $graduationService;
        $this->degreeAuditService = $degreeAuditService;
    }

    /**
     * Check graduation eligibility (requirements)
     */
    public function checkEligibility()
    {
        $student = auth()->user()->student;

        // Check complete eligibility
        $eligibility = $this->graduationService->checkEligibility($student);

        // Get degree audit for detailed view
        $audit = $this->degreeAuditService->checkRequirements($student);

        // Calculate honors
        $honors = $this->graduationService->calculateHonors($student);

        // Check if already applied
        $existingApplication = GraduationApplication::where('student_id', $student->id)
            ->whereIn('status', ['submitted', 'under_review', 'approved'])
            ->first();

        return view('student.graduation.check-eligibility', compact(
            'student',
            'eligibility',
            'audit',
            'honors',
            'existingApplication'
        ));
    }

    /**
     * Show graduation application form
     */
    public function createApplication()
    {
        $student = auth()->user()->student;

        // Check eligibility first
        $eligibility = $this->graduationService->checkEligibility($student);

        if (!$eligibility['eligible']) {
            return redirect()->route('student.graduation.check-eligibility')
                ->with('error', __('ui.not_eligible_for_graduation'));
        }

        // Check if already applied
        $existingApplication = GraduationApplication::where('student_id', $student->id)
            ->whereIn('status', ['submitted', 'under_review', 'approved'])
            ->first();

        if ($existingApplication) {
            return redirect()->route('student.graduation.show-application', $existingApplication->id)
                ->with('warning', __('ui.already_applied_for_graduation'));
        }

        // Get or create draft
        $draft = GraduationApplication::where('student_id', $student->id)
            ->where('status', 'draft')
            ->first();

        return view('student.graduation.application-form', compact('student', 'draft'));
    }

    /**
     * Store graduation application
     */
    public function storeApplication(GraduationApplicationRequest $request)
    {
        $student = auth()->user()->student;

        try {
            DB::beginTransaction();

            $application = $this->graduationService->processApplication($student, $request->all());

            // Mark as submitted
            $application->submit();

            // Log activity
            activity()
                ->performedOn($application)
                ->causedBy(auth()->user())
                ->log('graduation_application_submitted');

            // Send notification to registrar
            // Notification::send(User::role('registrar')->get(), new GraduationApplicationSubmitted($application));

            DB::commit();

            return redirect()->route('student.graduation.show-application', $application->id)
                ->with('success', __('ui.graduation_application_submitted_successfully'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('ui.graduation_application_error') . ': ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show graduation application details
     */
    public function showApplication($id)
    {
        $student = auth()->user()->student;
        $application = GraduationApplication::where('student_id', $student->id)
            ->findOrFail($id);

        // Get timeline
        $timeline = $this->getApplicationTimeline($application);

        return view('student.graduation.show-application', compact('student', 'application', 'timeline'));
    }

    /**
     * View/Download unofficial transcript
     */
    public function transcript()
    {
        $student = auth()->user()->student;

        // Get all completed enrollments
        $enrollments = $student->enrollments()
            ->where('status', 'completed')
            ->with(['courseSection.course', 'courseSection.term'])
            ->orderBy('created_at')
            ->get();

        // Group by term
        $enrollmentsByTerm = $enrollments->groupBy(function ($enrollment) {
            return $enrollment->courseSection->term_id;
        });

        // Get term records
        $termRecords = $student->termRecords()
            ->with('term')
            ->orderBy('term_id')
            ->get();

        // Get degree audit
        $audit = $this->degreeAuditService->checkRequirements($student);

        // Calculate honors
        $honors = $this->graduationService->calculateHonors($student);

        return view('student.graduation.transcript', compact(
            'student',
            'enrollments',
            'enrollmentsByTerm',
            'termRecords',
            'audit',
            'honors'
        ));
    }

    /**
     * Download official transcript (PDF)
     */
    public function downloadTranscript(Request $request)
    {
        $student = auth()->user()->student;
        $official = $request->get('official', false);

        // For official transcript, verify graduation or special permission
        if ($official) {
            $graduationApp = GraduationApplication::where('student_id', $student->id)
                ->where('status', 'approved')
                ->first();

            if (!$graduationApp && $student->status !== 'graduated') {
                return back()->with('error', __('ui.official_transcript_not_available'));
            }
        }

        // Generate transcript using service
        $transcriptData = $this->graduationService->generateTranscript($student, $official);

        // In real implementation, this would be a proper PDF
        // For now, render a view
        $enrollments = $student->enrollments()
            ->where('status', 'completed')
            ->with(['courseSection.course', 'courseSection.term'])
            ->orderBy('created_at')
            ->get();

        $enrollmentsByTerm = $enrollments->groupBy(function ($enrollment) {
            return $enrollment->courseSection->term_id;
        });

        $termRecords = $student->termRecords()
            ->with('term')
            ->orderBy('term_id')
            ->get();

        $pdf = Pdf::loadView('student.graduation.transcript-pdf', compact(
            'student',
            'enrollments',
            'enrollmentsByTerm',
            'termRecords',
            'official'
        ));

        $filename = sprintf(
            'transcript_%s_%s_%s.pdf',
            $official ? 'official' : 'unofficial',
            $student->student_id,
            now()->format('Ymd')
        );

        return $pdf->download($filename);
    }

    /**
     * Download diploma (for graduated students only)
     */
    public function downloadDiploma()
    {
        $student = auth()->user()->student;

        // Verify graduated
        if ($student->status !== 'graduated') {
            return back()->with('error', __('ui.diploma_not_available'));
        }

        // Verify fees paid
        $graduationApp = GraduationApplication::where('student_id', $student->id)
            ->where('status', 'approved')
            ->first();

        if (!$graduationApp || !$graduationApp->isFeesPaid()) {
            return back()->with('error', __('ui.graduation_fees_not_paid'));
        }

        // Generate diploma PDF
        $honors = $this->graduationService->calculateHonors($student);

        $pdf = Pdf::loadView('student.graduation.diploma-pdf', compact('student', 'honors'))
            ->setPaper('a4', 'landscape');

        $filename = sprintf('diploma_%s.pdf', $student->student_id);

        return $pdf->download($filename);
    }

    /**
     * Alumni services page
     */
    public function alumni()
    {
        $student = auth()->user()->student;

        // Check if graduated
        if ($student->status !== 'graduated') {
            return redirect()->route('student.dashboard')
                ->with('warning', __('ui.alumni_services_for_graduates_only'));
        }

        $graduationApp = GraduationApplication::where('student_id', $student->id)
            ->where('status', 'approved')
            ->first();

        return view('student.graduation.alumni', compact('student', 'graduationApp'));
    }

    /**
     * Request document (for alumni)
     */
    public function requestDocument(Request $request)
    {
        $student = auth()->user()->student;

        $request->validate([
            'document_type' => 'required|in:transcript,diploma,verification_letter,experience_letter',
            'purpose' => 'required|string|max:500',
            'delivery_method' => 'required|in:pickup,mail,email',
            'delivery_address' => 'required_if:delivery_method,mail|nullable|string|max:500',
        ]);

        // Create document request
        // DocumentRequest::create([...]);

        return back()->with('success', __('ui.document_request_submitted'));
    }

    /**
     * Get application timeline
     */
    protected function getApplicationTimeline($application): array
    {
        $timeline = [
            [
                'status' => 'draft',
                'label' => __('ui.application_draft'),
                'completed' => true,
                'active' => $application->status === 'draft',
                'date' => $application->created_at,
            ],
        ];

        if (in_array($application->status, ['submitted', 'under_review', 'approved', 'rejected'])) {
            $timeline[] = [
                'status' => 'submitted',
                'label' => __('ui.application_submitted'),
                'completed' => true,
                'active' => $application->status === 'submitted',
                'date' => $application->submitted_at,
            ];
        }

        if (in_array($application->status, ['under_review', 'approved', 'rejected'])) {
            $timeline[] = [
                'status' => 'under_review',
                'label' => __('ui.under_review'),
                'completed' => true,
                'active' => $application->status === 'under_review',
                'date' => $application->reviewed_at ?? now(),
            ];
        }

        if ($application->status === 'approved') {
            $timeline[] = [
                'status' => 'approved',
                'label' => __('ui.approved'),
                'completed' => true,
                'active' => true,
                'date' => $application->reviewed_at,
            ];

            if (!$application->isFeesPaid()) {
                $timeline[] = [
                    'status' => 'fees_pending',
                    'label' => __('ui.fees_payment_pending'),
                    'completed' => false,
                    'active' => true,
                    'date' => null,
                ];
            } else {
                $timeline[] = [
                    'status' => 'fees_paid',
                    'label' => __('ui.fees_paid'),
                    'completed' => true,
                    'active' => false,
                    'date' => $application->fees_paid_at,
                ];

                $timeline[] = [
                    'status' => 'diploma_ready',
                    'label' => __('ui.diploma_ready'),
                    'completed' => true,
                    'active' => true,
                    'date' => $application->fees_paid_at,
                ];
            }
        }

        if ($application->status === 'rejected') {
            $timeline[] = [
                'status' => 'rejected',
                'label' => __('ui.rejected'),
                'completed' => true,
                'active' => true,
                'date' => $application->reviewed_at,
            ];
        }

        return $timeline;
    }
}
