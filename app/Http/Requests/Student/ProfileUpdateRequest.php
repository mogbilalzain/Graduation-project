<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only authenticated students can update their profile
        return auth()->check() && auth()->user()->hasRole('student');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $student = auth()->user()->student;

        return [
            // Personal Information (mostly read-only, except photo)
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            
            // Contact Information (editable)
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore(auth()->id()),
            ],
            'mobile_phone' => [
                'required',
                'regex:/^(05|5)[0-9]{8}$/',
                Rule::unique('applicants', 'phone')->ignore($student->id),
            ],
            'alternative_phone' => 'nullable|regex:/^(05|5)[0-9]{8}$/',
            'current_address' => 'required|string|max:500',
            'permanent_address' => 'nullable|string|max:500',
            
            // Emergency Contact (editable)
            'emergency_contact_name' => 'required|string|max:100',
            'emergency_contact_relationship' => 'required|string|max:50',
            'emergency_contact_phone' => 'required|regex:/^(05|5)[0-9]{8}$/',
            'emergency_contact_email' => 'nullable|email|max:255',
            
            // Preferences
            'preferred_language' => 'required|in:ar,en',
            'notification_preferences' => 'nullable|array',
            'notification_preferences.email_notifications' => 'boolean',
            'notification_preferences.sms_notifications' => 'boolean',
            'notification_preferences.registration_reminders' => 'boolean',
            'notification_preferences.grade_alerts' => 'boolean',
            'notification_preferences.announcements' => 'boolean',
            'notification_preferences.deadline_reminders' => 'boolean',
            
            // Documents (optional updates)
            'id_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'photo.image' => __('validation.photo_must_be_image'),
            'photo.mimes' => __('validation.photo_format'),
            'photo.max' => __('validation.photo_max_2mb'),
            
            'email.email' => __('validation.email_format'),
            'email.unique' => __('validation.email_taken'),
            
            'mobile_phone.required' => __('validation.phone_required'),
            'mobile_phone.regex' => __('validation.phone_format'),
            'mobile_phone.unique' => __('validation.phone_taken'),
            
            'alternative_phone.regex' => __('validation.phone_format'),
            
            'current_address.required' => __('validation.address_required'),
            'current_address.max' => __('validation.address_max'),
            
            'emergency_contact_name.required' => __('validation.emergency_name_required'),
            'emergency_contact_phone.required' => __('validation.emergency_phone_required'),
            'emergency_contact_phone.regex' => __('validation.phone_format'),
            'emergency_contact_email.email' => __('validation.email_format'),
            
            'preferred_language.required' => __('validation.language_required'),
            'preferred_language.in' => __('validation.language_invalid'),
            
            'id_document.mimes' => __('validation.document_format'),
            'id_document.max' => __('validation.file_max_5mb'),
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'photo' => __('attributes.photo'),
            'email' => __('attributes.email'),
            'mobile_phone' => __('attributes.mobile_phone'),
            'alternative_phone' => __('attributes.alternative_phone'),
            'current_address' => __('attributes.current_address'),
            'permanent_address' => __('attributes.permanent_address'),
            'emergency_contact_name' => __('attributes.emergency_contact_name'),
            'emergency_contact_relationship' => __('attributes.emergency_contact_relationship'),
            'emergency_contact_phone' => __('attributes.emergency_contact_phone'),
            'emergency_contact_email' => __('attributes.emergency_contact_email'),
            'preferred_language' => __('attributes.preferred_language'),
            'id_document' => __('attributes.id_document'),
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Clean phone numbers
        if ($this->mobile_phone) {
            $this->merge([
                'mobile_phone' => preg_replace('/[^0-9]/', '', $this->mobile_phone),
            ]);
        }

        if ($this->alternative_phone) {
            $this->merge([
                'alternative_phone' => preg_replace('/[^0-9]/', '', $this->alternative_phone),
            ]);
        }

        if ($this->emergency_contact_phone) {
            $this->merge([
                'emergency_contact_phone' => preg_replace('/[^0-9]/', '', $this->emergency_contact_phone),
            ]);
        }

        // Ensure notification_preferences is an array
        if (!$this->has('notification_preferences')) {
            $this->merge([
                'notification_preferences' => [],
            ]);
        }
    }
}
