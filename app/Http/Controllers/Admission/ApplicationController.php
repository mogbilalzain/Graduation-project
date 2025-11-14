<?php

namespace App\Http\Controllers\Admission;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admission\ApplicationSubmitRequest;
use App\Models\Applicant;
use App\Models\ApplicationDraft;
use App\Models\Program;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    /**
     * Show the multi-step application form
     */
    public function create(Request $request)
    {
        $programs = Program::with('department')
            ->where('is_active', true)
            ->get();
        
        $currentTerm = Term::where('is_active', true)->first();
        
        // Load draft if email provided
        $draft = null;
        if ($request->has('email')) {
            $draft = ApplicationDraft::byEmail($request->email)
                ->active()
                ->first();
        }

        return view('admission.application-form', compact('programs', 'currentTerm', 'draft'));
    }

    /**
     * Save draft (auto-save functionality)
     */
    public function saveDraft(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'current_step' => 'required|integer|min:1|max:4',
        ]);

        $draft = ApplicationDraft::updateOrCreate(
            ['email' => $request->email],
            [
                'form_data' => $request->except(['email', 'current_step', '_token']),
                'current_step' => $request->current_step,
                'expires_at' => now()->addDays(30),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => __('admission.draft_saved'),
            'draft_id' => $draft->id,
            'expires_at' => $draft->expires_at->diffForHumans(),
        ]);
    }

    /**
     * Submit final application
     */
    public function submit(ApplicationSubmitRequest $request)
    {
        try {
            // Store uploaded documents
            $documentPaths = $this->storeDocuments($request);

            // Get current active term
            $currentTerm = Term::where('is_active', true)->first();

            // Create applicant
            $applicant = Applicant::create([
                'term_id' => $currentTerm?->id,
                'program_id' => $request->program_id,
                'application_number' => $this->generateApplicationNumber(),
                'application_date' => now(),
                
                // Personal Information
                'first_name' => $request->first_name_ar,
                'last_name' => $request->last_name_ar,
                'first_name_en' => $request->first_name_en,
                'last_name_en' => $request->last_name_en,
                'national_id' => $request->national_id,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'nationality' => $request->nationality,
                'place_of_birth' => $request->place_of_birth,
                'marital_status' => $request->marital_status,
                
                // Academic Background
                'high_school_name' => $request->high_school_name,
                'high_school_country' => $request->high_school_country,
                'high_school_graduation_year' => $request->high_school_graduation_year,
                'high_school_gpa' => $request->high_school_gpa,
                'certificate_type' => $request->certificate_type,
                'high_school_certificate' => $documentPaths['high_school_certificate'],
                'transcript' => $documentPaths['transcript'],
                'previous_university' => $request->previous_university,
                'transfer_credits' => $request->transfer_credits,
                
                // Contact Information
                'email' => $request->email,
                'phone' => $request->mobile_phone,
                'alternative_phone' => $request->alternative_phone,
                'address' => $request->current_address,
                'permanent_address' => $request->permanent_address,
                
                // Emergency Contact
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_relationship' => $request->emergency_contact_relationship,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                
                // Documents
                'national_id_copy' => $documentPaths['national_id_front'] . '|' . $documentPaths['national_id_back'],
                'personal_photo' => $documentPaths['personal_photo'],
                
                // Status
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            // Calculate ranking score
            $applicant->ranking_score = $this->calculateRankingScore($applicant);
            $applicant->save();

            // Delete draft if exists
            ApplicationDraft::where('email', $request->email)->delete();

            // Send confirmation email
            // Mail::to($applicant->email)->send(new ApplicationSubmitted($applicant));

            return redirect()->route('applicant.status', $applicant->application_number)
                ->with('success', __('admission.application_submitted_successfully'));

        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('admission.submission_error')])->withInput();
        }
    }

    /**
     * Show application status
     */
    public function status($applicationNumber)
    {
        $applicant = Applicant::with(['program', 'term', 'reviewer'])
            ->where('application_number', $applicationNumber)
            ->firstOrFail();

        // Get status timeline
        $timeline = $this->getStatusTimeline($applicant);

        return view('admission.status', compact('applicant', 'timeline'));
    }

    /**
     * Upload document (AJAX)
     */
    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document' => 'required|file|max:5120',
            'document_type' => 'required|string',
        ]);

        try {
            $file = $request->file('document');
            $path = $file->store('applicant-documents', 'private');

            return response()->json([
                'success' => true,
                'path' => $path,
                'filename' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('admission.upload_error'),
            ], 500);
        }
    }

    /**
     * Store all uploaded documents
     */
    protected function storeDocuments(Request $request): array
    {
        $paths = [];

        $documents = [
            'high_school_certificate',
            'transcript',
            'national_id_front',
            'national_id_back',
            'personal_photo',
        ];

        foreach ($documents as $doc) {
            if ($request->hasFile($doc)) {
                $paths[$doc] = $request->file($doc)->store('applicant-documents', 'private');
            }
        }

        return $paths;
    }

    /**
     * Generate unique application number
     */
    protected function generateApplicationNumber(): string
    {
        $year = now()->year;
        $lastApp = Applicant::where('application_number', 'like', "APP-{$year}-%")
            ->orderBy('application_number', 'desc')
            ->first();

        if ($lastApp) {
            $lastNumber = (int) substr($lastApp->application_number, -5);
            $newNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '00001';
        }

        return "APP-{$year}-{$newNumber}";
    }

    /**
     * Calculate ranking score for applicant
     */
    protected function calculateRankingScore(Applicant $applicant): float
    {
        $score = 0;

        // GPA (60%)
        $score += ($applicant->high_school_gpa / 100) * 60;

        // Documents Completeness (20%)
        $docsScore = 0;
        $requiredDocs = ['high_school_certificate', 'transcript', 'national_id_copy', 'personal_photo'];
        foreach ($requiredDocs as $doc) {
            if (!empty($applicant->$doc)) {
                $docsScore += 5; // 5 points per document (4 docs = 20%)
            }
        }
        $score += $docsScore;

        // Application Completeness (10%)
        $completeness = $this->calculateCompleteness($applicant);
        $score += $completeness * 10;

        // Early Application Bonus (10%)
        $term = $applicant->term;
        if ($term) {
            $registrationDuration = $term->registration_start->diffInDays($term->registration_end);
            $daysFromStart = $term->registration_start->diffInDays($applicant->application_date);
            
            if ($daysFromStart <= ($registrationDuration * 0.25)) {
                $score += 10; // Applied in first 25% of registration period
            } elseif ($daysFromStart <= ($registrationDuration * 0.50)) {
                $score += 7; // Applied in first 50% of registration period
            } elseif ($daysFromStart <= ($registrationDuration * 0.75)) {
                $score += 4; // Applied in first 75% of registration period
            }
        }

        return round($score, 2);
    }

    /**
     * Calculate application completeness (0-1)
     */
    protected function calculateCompleteness(Applicant $applicant): float
    {
        $fields = [
            'first_name', 'last_name', 'national_id', 'date_of_birth', 'gender',
            'high_school_name', 'high_school_gpa', 'email', 'phone', 'address',
        ];

        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($applicant->$field)) {
                $filled++;
            }
        }

        return $filled / count($fields);
    }

    /**
     * Get status timeline for display
     */
    protected function getStatusTimeline(Applicant $applicant): array
    {
        $timeline = [
            [
                'status' => 'submitted',
                'label' => __('admission.status_submitted'),
                'date' => $applicant->submitted_at,
                'completed' => true,
                'active' => $applicant->status === 'submitted',
            ],
        ];

        if (in_array($applicant->status, ['under_review', 'pending_documents', 'accepted', 'rejected'])) {
            $timeline[] = [
                'status' => 'under_review',
                'label' => __('admission.status_under_review'),
                'date' => $applicant->reviewed_at ?? now(),
                'completed' => true,
                'active' => $applicant->status === 'under_review',
            ];
        }

        if ($applicant->status === 'pending_documents') {
            $timeline[] = [
                'status' => 'pending_documents',
                'label' => __('admission.status_pending_documents'),
                'date' => now(),
                'completed' => false,
                'active' => true,
            ];
        }

        if (in_array($applicant->status, ['accepted', 'rejected'])) {
            $timeline[] = [
                'status' => $applicant->status,
                'label' => __('admission.status_' . $applicant->status),
                'date' => $applicant->reviewed_at,
                'completed' => true,
                'active' => true,
            ];
        }

        return $timeline;
    }
}
