<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\FormTemplate;
use App\Models\Applicant;
use App\Models\Program;
use App\Models\Term;
use App\Mail\ApplicationSubmittedMail;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ApplicationController extends Controller
{
    /**
     * Show the application form
     */
    public function show(string $slug): View
    {
        $formTemplate = FormTemplate::where('slug', $slug)->firstOrFail();

        // Check if form is available
        if (!$formTemplate->isAvailable()) {
            return view('public.application-closed', compact('formTemplate'));
        }

        // Get available programs and terms
        $programs = Program::where('is_active', true)->orderBy('name')->get();
        $terms = Term::where('is_active', true)
            ->orWhere('start_date', '>', now())
            ->orderBy('year', 'desc')
            ->orderBy('type', 'desc')
            ->get();

        return view('public.application-form', compact('formTemplate', 'programs', 'terms'));
    }

    /**
     * Store the application
     */
    public function store(Request $request, string $slug): RedirectResponse
    {
        $formTemplate = FormTemplate::where('slug', $slug)->firstOrFail();

        // Check if form is still available
        if (!$formTemplate->isAvailable()) {
            return redirect()->route('form.show', $slug)
                ->with('error', 'عذراً، الاستمارة غير متاحة حالياً');
        }

        // Validate the form data
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:applicants,email',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'nationality' => 'required|string|max:100',
            'address' => 'required|string',
            'program_id' => 'required|exists:programs,id',
            'term_id' => 'required|exists:terms,id',
            'high_school_name' => 'required|string|max:255',
            'high_school_gpa' => 'required|numeric|min:0|max:4',
            'high_school_graduation_year' => 'required|integer|min:1950|max:' . (date('Y') + 1),
            'previous_education' => 'nullable|string',
            'personal_statement' => 'required|string|min:100|max:5000',
            
            // Optional documents
            'transcript' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'id_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Add form_template_id
        $validated['form_template_id'] = $formTemplate->id;
        $validated['status'] = 'pending';
        $validated['submitted_at'] = now();

        // Handle file uploads
        if ($request->hasFile('transcript')) {
            $validated['transcript_path'] = $request->file('transcript')->store('applicant-documents', 'public');
        }
        if ($request->hasFile('id_document')) {
            $validated['id_document_path'] = $request->file('id_document')->store('applicant-documents', 'public');
        }
        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('applicant-photos', 'public');
        }
        if ($request->hasFile('certificate')) {
            $validated['certificate_path'] = $request->file('certificate')->store('applicant-documents', 'public');
        }

        // Create the applicant
        $applicant = Applicant::create($validated);

        // Send confirmation email
        try {
            Mail::to($applicant->email)->send(new ApplicationSubmittedMail($applicant));
        } catch (\Exception $e) {
            // Log error but don't fail the application
            Log::error('Failed to send application confirmation email: ' . $e->getMessage());
        }

        return redirect()->route('form.thanks', ['slug' => $slug, 'id' => $applicant->id])
            ->with('success', 'تم إرسال طلبك بنجاح! سيتم مراجعته قريباً.');
    }

    /**
     * Show thank you page after submission
     */
    public function thanks(string $slug, ?int $id = null): View
    {
        $formTemplate = FormTemplate::where('slug', $slug)->firstOrFail();
        
        $applicant = null;
        if ($id) {
            $applicant = Applicant::find($id);
        }

        return view('public.application-thanks', compact('formTemplate', 'applicant'));
    }
}
