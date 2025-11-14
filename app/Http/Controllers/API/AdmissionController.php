<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * @OA\Tag(name="Admissions", description="Admission application endpoints")
 */
class AdmissionController extends Controller
{
    /**
     * List all applicants (for admin/registrar)
     */
    public function index(Request $request)
    {
        $query = Applicant::with(['program', 'term', 'documents', 'reviewer']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by term
        if ($request->has('term_id')) {
            $query->where('term_id', $request->term_id);
        }

        // Filter by program
        if ($request->has('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        $applicants = $query->paginate($request->get('per_page', 15));

        return response()->json($applicants);
    }

    /**
     * Submit a new application
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:applicants,email',
            'phone' => 'required|string',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'nationality' => 'required|string',
            'address' => 'required|string',
            'program_id' => 'required|exists:programs,id',
            'term_id' => 'required|exists:terms,id',
            'high_school_name' => 'required|string',
            'high_school_gpa' => 'required|numeric|min:0|max:4',
            'high_school_graduation_year' => 'required|integer|min:1950',
            'previous_education' => 'nullable|string',
            'personal_statement' => 'required|string|min:100',
        ]);

        $applicant = Applicant::create($validated);

        return response()->json($applicant, 201);
    }

    /**
     * Show applicant details
     */
    public function show(Applicant $applicant)
    {
        return response()->json($applicant->load(['program', 'term', 'documents', 'reviewer']));
    }

    /**
     * Update applicant (before submission)
     */
    public function update(Request $request, Applicant $applicant)
    {
        // Only allow updates if not yet submitted or still pending
        if (!in_array($applicant->status, ['pending', null])) {
            return response()->json(['message' => 'Cannot update submitted application'], 403);
        }

        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string',
            'address' => 'sometimes|string',
            'high_school_name' => 'sometimes|string',
            'high_school_gpa' => 'sometimes|numeric|min:0|max:4',
            'high_school_graduation_year' => 'sometimes|integer|min:1950',
            'previous_education' => 'nullable|string',
            'personal_statement' => 'sometimes|string|min:100',
        ]);

        $applicant->update($validated);

        return response()->json($applicant);
    }

    /**
     * Submit application for review
     */
    public function submit(Applicant $applicant)
    {
        if ($applicant->status !== 'pending') {
            return response()->json(['message' => 'Application already submitted'], 400);
        }

        // Check if required documents are uploaded
        $requiredDocuments = ['transcript', 'id_copy', 'photo'];
        $uploadedDocTypes = $applicant->documents()->pluck('document_type')->toArray();
        
        $missing = array_diff($requiredDocuments, $uploadedDocTypes);
        
        if (!empty($missing)) {
            return response()->json([
                'message' => 'Missing required documents',
                'missing_documents' => $missing
            ], 400);
        }

        $applicant->submit();

        return response()->json([
            'message' => 'Application submitted successfully',
            'applicant' => $applicant
        ]);
    }

    /**
     * Upload document for applicant
     */
    public function uploadDocument(Request $request, Applicant $applicant)
    {
        $validated = $request->validate([
            'document_type' => 'required|in:transcript,id_copy,photo,certificate,recommendation_letter,other',
            'file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png', // Max 5MB
        ]);

        $file = $request->file('file');
        $path = $file->store('applicant-documents/' . $applicant->id, 'public');

        $document = Document::create([
            'applicant_id' => $applicant->id,
            'document_type' => $validated['document_type'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'verification_status' => 'pending',
        ]);

        return response()->json($document, 201);
    }

    /**
     * Review application (accept/reject)
     */
    public function review(Request $request, Applicant $applicant)
    {
        $validated = $request->validate([
            'action' => 'required|in:accept,reject,waitlist',
            'notes' => 'nullable|string',
        ]);

        $reviewer = $request->user();

        switch ($validated['action']) {
            case 'accept':
                $applicant->accept($reviewer->id, $validated['notes'] ?? null);
                $message = 'Applicant accepted';
                break;
            case 'reject':
                $applicant->reject($reviewer->id, $validated['notes'] ?? null);
                $message = 'Applicant rejected';
                break;
            case 'waitlist':
                $applicant->status = 'waitlisted';
                $applicant->reviewed_by = $reviewer->id;
                $applicant->reviewer_notes = $validated['notes'] ?? null;
                $applicant->reviewed_at = now();
                $applicant->save();
                $message = 'Applicant waitlisted';
                break;
        }

        return response()->json([
            'message' => $message,
            'applicant' => $applicant
        ]);
    }

    /**
     * Verify/reject document
     */
    public function verifyDocument(Request $request, Document $document)
    {
        $validated = $request->validate([
            'action' => 'required|in:verify,reject',
            'notes' => 'nullable|string',
        ]);

        $verifier = $request->user();

        if ($validated['action'] === 'verify') {
            $document->verify($verifier->id, $validated['notes'] ?? null);
            $message = 'Document verified';
        } else {
            $document->rejectVerification($verifier->id, $validated['notes'] ?? null);
            $message = 'Document rejected';
        }

        return response()->json([
            'message' => $message,
            'document' => $document
        ]);
    }

    /**
     * Delete applicant
     */
    public function destroy(Applicant $applicant)
    {
        // Delete associated documents from storage
        foreach ($applicant->documents as $document) {
            Storage::disk('public')->delete($document->file_path);
            $document->delete();
        }

        $applicant->delete();

        return response()->json(null, 204);
    }
}

