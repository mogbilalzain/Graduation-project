<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display student profile
     */
    public function show()
    {
        $student = auth()->user()->student->load(['program.department', 'admissionTerm', 'user']);
        
        // Calculate academic standing details
        $standingDetails = $this->getAcademicStandingDetails($student);
        
        // Get document list
        $documents = $this->getDocuments($student);

        return view('student.profile.show', compact('student', 'standingDetails', 'documents'));
    }

    /**
     * Show edit form
     */
    public function edit()
    {
        $student = auth()->user()->student->load(['program', 'user']);
        
        return view('student.profile.edit', compact('student'));
    }

    /**
     * Update profile
     */
    public function update(ProfileUpdateRequest $request)
    {
        $student = auth()->user()->student;
        $user = auth()->user();

        try {
            // Update user email if changed
            if ($request->filled('email') && $request->email !== $user->email) {
                $user->update([
                    'email' => $request->email,
                    'email_verified_at' => null, // Will need to verify new email
                ]);
                
                // Send verification email
                // $user->sendEmailVerificationNotification();
            }

            // Update student information
            $student->update([
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_relationship' => $request->emergency_contact_relationship,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'emergency_contact_email' => $request->emergency_contact_email,
                'preferred_language' => $request->preferred_language,
                'notification_preferences' => $request->notification_preferences ?? [],
            ]);

            // Log activity (commented out - activity log package not installed)
            // activity()
            //     ->performedOn($student)
            //     ->causedBy(auth()->user())
            //     ->log('profile_updated');

            return redirect()->route('student.profile.show')
                ->with('success', __('ui.profile_updated_successfully'));

        } catch (\Exception $e) {
            return back()->with('error', __('ui.profile_update_error'))->withInput();
        }
    }

    /**
     * Update profile photo
     */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $student = auth()->user()->student;

        try {
            // Delete old photo if exists
            if ($student->photo_path && Storage::disk('public')->exists($student->photo_path)) {
                Storage::disk('public')->delete($student->photo_path);
            }

            // Store new photo
            $path = $request->file('photo')->store('student-photos', 'public');

            $student->update(['photo_path' => $path]);

            // Log activity (commented out - activity log package not installed)
            // activity()
            //     ->performedOn($student)
            //     ->causedBy(auth()->user())
            //     ->log('photo_updated');

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => __('ui.photo_updated_successfully'),
                    'photo_url' => Storage::url($path),
                ]);
            }

            return back()->with('success', __('ui.photo_updated_successfully'));

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => __('ui.photo_update_error'),
                ], 500);
            }

            return back()->with('error', __('ui.photo_update_error'));
        }
    }

    /**
     * Update document
     */
    public function updateDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|in:id_document',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $student = auth()->user()->student;

        try {
            // Delete old document if exists
            $fieldName = $request->document_type . '_path';
            if ($student->$fieldName && Storage::disk('private')->exists($student->$fieldName)) {
                Storage::disk('private')->delete($student->$fieldName);
            }

            // Store new document
            $path = $request->file('document')->store('student-documents', 'private');

            $student->update([$fieldName => $path]);

            // Log activity (commented out - activity log package not installed)
            // activity()
            //     ->performedOn($student)
            //     ->causedBy(auth()->user())
            //     ->withProperties(['document_type' => $request->document_type])
            //     ->log('document_updated');

            return back()->with('success', __('ui.document_updated_successfully'));

        } catch (\Exception $e) {
            return back()->with('error', __('ui.document_update_error'));
        }
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed|different:current_password',
        ]);

        $user = auth()->user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => __('ui.current_password_incorrect')]);
        }

        try {
            // Note: Don't use Hash::make() - User model has 'password' => 'hashed' cast
            $user->update([
                'password' => $request->password, // Will be auto-hashed by model cast
            ]);

            // Log activity (commented out - activity log package not installed)
            // activity()
            //     ->performedOn($user)
            //     ->causedBy($user)
            //     ->log('password_changed');

            return back()->with('success', __('ui.password_changed_successfully'));

        } catch (\Exception $e) {
            return back()->with('error', __('ui.password_change_error'));
        }
    }

    /**
     * Download document
     */
    public function downloadDocument($type)
    {
        $student = auth()->user()->student;

        $documentPath = match ($type) {
            'id' => $student->id_document_path,
            'photo' => $student->photo_path,
            default => null,
        };

        if (!$documentPath) {
            return back()->with('error', __('ui.document_not_found'));
        }

        $disk = $type === 'photo' ? 'public' : 'private';

        if (!Storage::disk($disk)->exists($documentPath)) {
            return back()->with('error', __('ui.document_not_found'));
        }

        return Storage::disk($disk)->download($documentPath);
    }

    /**
     * Get academic standing details
     */
    protected function getAcademicStandingDetails($student): array
    {
        $standingLabels = [
            'deans_list' => [
                'label' => __('ui.deans_list'),
                'color' => 'green',
                'icon' => '🌟',
                'description' => __('ui.deans_list_desc'),
            ],
            'good_standing' => [
                'label' => __('ui.good_standing'),
                'color' => 'blue',
                'icon' => '✅',
                'description' => __('ui.good_standing_desc'),
            ],
            'acceptable' => [
                'label' => __('ui.acceptable'),
                'color' => 'yellow',
                'icon' => '⚠️',
                'description' => __('ui.acceptable_desc'),
            ],
            'probation' => [
                'label' => __('ui.probation'),
                'color' => 'orange',
                'icon' => '⚠️',
                'description' => __('ui.probation_desc'),
            ],
            'suspension' => [
                'label' => __('ui.suspension'),
                'color' => 'red',
                'icon' => '❌',
                'description' => __('ui.suspension_desc'),
            ],
        ];

        return $standingLabels[$student->academic_standing] ?? $standingLabels['good_standing'];
    }

    /**
     * Get list of student documents
     */
    protected function getDocuments($student): array
    {
        return [
            [
                'type' => 'national_id',
                'name' => __('ui.national_id'),
                'file_name' => 'national_id.pdf',
                'path' => $student->id_document_path,
                'uploaded_at' => $student->created_at,
                'size' => $student->id_document_path ? Storage::disk('private')->size($student->id_document_path) : 0,
                'status' => $student->id_document_path ? 'approved' : 'missing',
            ],
            [
                'type' => 'photo',
                'name' => __('ui.personal_photo'),
                'file_name' => 'photo.jpg',
                'path' => $student->photo_path,
                'uploaded_at' => $student->created_at,
                'size' => $student->photo_path ? Storage::disk('public')->size($student->photo_path) : 0,
                'status' => $student->photo_path ? 'approved' : 'missing',
            ],
        ];
    }
}
