<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\Rules\File;

/**
 * Handle student profile management
 * View and edit personal information, upload documents
 */
class StudentProfileController extends Controller
{
    /**
     * Display the student profile
     */
    public function show(): View
    {
        $user = Auth::user();
        $student = $user->student;

        return view('student.profile.show', compact('user', 'student'));
    }

    /**
     * Show the profile edit form
     */
    public function edit(): View
    {
        $user = Auth::user();
        $student = $user->student;

        return view('student.profile.edit', compact('user', 'student'));
    }

    /**
     * Update the student profile
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $student = $user->student;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $changes = [];

        // Update user information
        if ($user->name !== $validated['name']) {
            $changes['name'] = ['old' => $user->name, 'new' => $validated['name']];
            $user->name = $validated['name'];
        }

        if ($request->filled('phone') && $user->phone !== $validated['phone']) {
            $changes['phone'] = ['old' => $user->phone, 'new' => $validated['phone']];
            $user->phone = $validated['phone'];
        }

        if ($request->filled('address') && $user->address !== $validated['address']) {
            $changes['address'] = ['old' => $user->address, 'new' => $validated['address']];
            $user->address = $validated['address'];
        }

        if ($request->filled('date_of_birth') && $user->date_of_birth?->format('Y-m-d') !== $validated['date_of_birth']) {
            $changes['date_of_birth'] = ['old' => $user->date_of_birth, 'new' => $validated['date_of_birth']];
            $user->date_of_birth = $validated['date_of_birth'];
        }

        if ($user->gender !== $validated['gender']) {
            $changes['gender'] = ['old' => $user->gender, 'new' => $validated['gender']];
            $user->gender = $validated['gender'];
        }

        // Update password if provided
        // Note: Don't use Hash::make() - User model has 'password' => 'hashed' cast
        if ($request->filled('password')) {
            $changes['password'] = ['old' => '***', 'new' => '*** (changed)'];
            $user->password = $validated['password']; // Will be auto-hashed by model cast
        }

        $user->save();

        // Log the changes
        if (!empty($changes)) {
            $this->logAudit($user, 'profile_updated', $changes);
        }

        return redirect()->route('student.profile.show')
            ->with('success', __('Profile updated successfully.'));
    }

    /**
     * Upload profile photo
     */
    public function uploadPhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'], // 2MB max
        ]);

        $user = Auth::user();
        $student = $user->student;

        // Delete old photo if exists
        if ($student->photo_path && Storage::disk('private')->exists($student->photo_path)) {
            Storage::disk('private')->delete($student->photo_path);
        }

        // Store new photo
        $path = $request->file('photo')->store('student-photos', 'private');
        
        $student->update(['photo_path' => $path]);

        $this->logAudit($user, 'photo_uploaded', ['path' => $path]);

        return redirect()->route('student.profile.show')
            ->with('success', __('Photo uploaded successfully.'));
    }

    /**
     * Upload ID document
     */
    public function uploadId(Request $request): RedirectResponse
    {
        $request->validate([
            'id_document' => ['required', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'], // 5MB max
        ]);

        $user = Auth::user();
        $student = $user->student;

        // Delete old ID document if exists
        if ($student->id_document_path && Storage::disk('private')->exists($student->id_document_path)) {
            Storage::disk('private')->delete($student->id_document_path);
        }

        // Store new ID document
        $path = $request->file('id_document')->store('student-ids', 'private');
        
        $student->update(['id_document_path' => $path]);

        $this->logAudit($user, 'id_document_uploaded', ['path' => $path]);

        return redirect()->route('student.profile.show')
            ->with('success', __('ID document uploaded successfully.'));
    }

    /**
     * Download profile photo
     */
    public function downloadPhoto()
    {
        $student = Auth::user()->student;

        if (!$student->photo_path || !Storage::disk('private')->exists($student->photo_path)) {
            abort(404, 'Photo not found');
        }

        return Storage::disk('private')->download($student->photo_path);
    }

    /**
     * Download ID document
     */
    public function downloadId()
    {
        $student = Auth::user()->student;

        if (!$student->id_document_path || !Storage::disk('private')->exists($student->id_document_path)) {
            abort(404, 'ID document not found');
        }

        return Storage::disk('private')->download($student->id_document_path);
    }

    /**
     * Log audit trail for profile changes
     */
    private function logAudit($user, string $action, array $data): void
    {
        AuditLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'model_type' => get_class($user),
            'model_id' => $user->id,
            'changes' => json_encode($data),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}

