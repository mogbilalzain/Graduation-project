<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Program;
use App\Models\Term;
use App\Services\StudentAccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationReviewController extends Controller
{
    protected $studentAccountService;

    public function __construct(StudentAccountService $studentAccountService)
    {
        $this->studentAccountService = $studentAccountService;
    }

    /**
     * Display list of applications
     */
    public function index(Request $request)
    {
        $query = Applicant::with(['program', 'term', 'reviewer']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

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

        // Filter by GPA range
        if ($request->filled('gpa_min')) {
            $query->where('high_school_gpa', '>=', $request->gpa_min);
        }
        if ($request->filled('gpa_max')) {
            $query->where('high_school_gpa', '<=', $request->gpa_max);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('application_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('application_date', '<=', $request->date_to);
        }

        // Filter by documents completion
        if ($request->filled('documents')) {
            if ($request->documents === 'complete') {
                $query->where(function ($q) {
                    $q->whereNotNull('high_school_certificate')
                      ->whereNotNull('transcript')
                      ->whereNotNull('national_id_copy')
                      ->whereNotNull('personal_photo');
                });
            } elseif ($request->documents === 'incomplete') {
                $query->where(function ($q) {
                    $q->whereNull('high_school_certificate')
                      ->orWhereNull('transcript')
                      ->orWhereNull('national_id_copy')
                      ->orWhereNull('personal_photo');
                });
            }
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $applicants = $query->paginate(20)->withQueryString();

        // Get statistics
        $stats = [
            'total' => Applicant::count(),
            'submitted' => Applicant::where('status', 'submitted')->count(),
            'under_review' => Applicant::where('status', 'under_review')->count(),
            'accepted' => Applicant::where('status', 'accepted')->count(),
            'rejected' => Applicant::where('status', 'rejected')->count(),
            'pending_documents' => Applicant::where('status', 'pending_documents')->count(),
        ];

        // Get filter options
        $programs = Program::where('status', 'active')->get();
        $terms = Term::orderBy('start_date', 'desc')->take(5)->get();

        return view('registrar.applications.index', compact('applicants', 'stats', 'programs', 'terms'));
    }

    /**
     * Show application details
     */
    public function show($id)
    {
        $applicant = Applicant::with(['program.department', 'term', 'reviewer', 'student'])
            ->findOrFail($id);

        // Get document status
        $documents = [
            'high_school_certificate' => !empty($applicant->high_school_certificate),
            'transcript' => !empty($applicant->transcript),
            'national_id' => !empty($applicant->national_id_copy),
            'personal_photo' => !empty($applicant->personal_photo),
        ];

        // Calculate documents completion percentage
        $completionPercentage = (count(array_filter($documents)) / count($documents)) * 100;

        // Get comparison with admission criteria
        $program = $applicant->program;
        $meetsGPA = $applicant->high_school_gpa >= ($program->minimum_gpa ?? 70);

        return view('registrar.applications.show', compact(
            'applicant',
            'documents',
            'completionPercentage',
            'meetsGPA'
        ));
    }

    /**
     * Accept application and create student account
     */
    public function accept(Request $request, $id)
    {
        $applicant = Applicant::findOrFail($id);

        // Verify not already processed
        if ($applicant->status === 'accepted') {
            return back()->with('warning', __('admission.already_accepted'));
        }

        try {
            DB::beginTransaction();

            // Create student account
            $student = $this->studentAccountService->createFromApplication($applicant);

            // Setup default preferences
            $this->studentAccountService->setupDefaultPreferences($student);

            // Update applicant status
            $applicant->update([
                'status' => 'accepted',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'review_notes' => $request->notes,
            ]);

            // Log action
            activity()
                ->performedOn($applicant)
                ->causedBy(auth()->user())
                ->withProperties(['student_id' => $student->id])
                ->log('applicant_accepted');

            // Send welcome email
            // $temporaryPassword = '...'; // Get from service
            // Mail::to($student->user->email)->send(new WelcomeEmail($student, $temporaryPassword));

            DB::commit();

            return redirect()->route('registrar.applications.show', $id)
                ->with('success', __('admission.applicant_accepted_successfully'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('admission.acceptance_error') . ': ' . $e->getMessage());
        }
    }

    /**
     * Reject application
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $applicant = Applicant::findOrFail($id);

        // Verify not already processed
        if (in_array($applicant->status, ['accepted', 'rejected'])) {
            return back()->with('warning', __('admission.already_processed'));
        }

        try {
            DB::beginTransaction();

            $applicant->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'review_notes' => $request->notes,
            ]);

            // Log action
            activity()
                ->performedOn($applicant)
                ->causedBy(auth()->user())
                ->withProperties(['reason' => $request->rejection_reason])
                ->log('applicant_rejected');

            // Send rejection email (professional and helpful)
            // Mail::to($applicant->email)->send(new ApplicationRejected($applicant));

            DB::commit();

            return redirect()->route('registrar.applications.show', $id)
                ->with('success', __('admission.applicant_rejected_successfully'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('admission.rejection_error'));
        }
    }

    /**
     * Request additional documents
     */
    public function requestDocuments(Request $request, $id)
    {
        $request->validate([
            'required_documents' => 'required|array',
            'required_documents.*' => 'string',
            'message' => 'nullable|string|max:1000',
        ]);

        $applicant = Applicant::findOrFail($id);

        $applicant->update([
            'status' => 'pending_documents',
            'required_documents' => $request->required_documents,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // Send email requesting documents
        // Mail::to($applicant->email)->send(new DocumentsRequested($applicant, $request->required_documents));

        return back()->with('success', __('admission.documents_requested_successfully'));
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:under_review,export',
            'applicant_ids' => 'required|array',
            'applicant_ids.*' => 'exists:applicants,id',
        ]);

        $applicants = Applicant::whereIn('id', $request->applicant_ids)->get();

        switch ($request->action) {
            case 'under_review':
                foreach ($applicants as $applicant) {
                    if ($applicant->status === 'submitted') {
                        $applicant->update(['status' => 'under_review']);
                    }
                }
                return back()->with('success', __('admission.bulk_updated_successfully'));

            case 'export':
                return $this->exportApplications($applicants);

            default:
                return back()->with('error', __('admission.invalid_action'));
        }
    }

    /**
     * Download document
     */
    public function downloadDocument($id, $documentType)
    {
        $applicant = Applicant::findOrFail($id);

        $documentPath = match ($documentType) {
            'certificate' => $applicant->high_school_certificate,
            'transcript' => $applicant->transcript,
            'national_id' => explode('|', $applicant->national_id_copy)[0] ?? null,
            'photo' => $applicant->personal_photo,
            default => null,
        };

        if (!$documentPath || !Storage::disk('private')->exists($documentPath)) {
            return back()->with('error', __('admission.document_not_found'));
        }

        return Storage::disk('private')->download($documentPath);
    }

    /**
     * Export applications to Excel/CSV
     */
    protected function exportApplications($applicants)
    {
        $filename = 'applications_' . now()->format('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($applicants) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'Application Number',
                'Name',
                'Email',
                'National ID',
                'Program',
                'GPA',
                'Status',
                'Application Date',
                'Ranking Score',
            ]);

            // Data rows
            foreach ($applicants as $app) {
                fputcsv($file, [
                    $app->application_number,
                    $app->full_name,
                    $app->email,
                    $app->national_id,
                    $app->program->name_ar ?? $app->program->name_en,
                    $app->high_school_gpa,
                    $app->status,
                    $app->application_date->format('Y-m-d'),
                    $app->ranking_score,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
