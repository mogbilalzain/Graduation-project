<?php

namespace App\Http\Requests\Admission;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationSubmitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Public form, no authentication required
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Step 1: Program Selection
            'program_id' => 'required|exists:programs,id',
            
            // Step 2: Personal Information
            'first_name_ar' => 'required|string|max:100',
            'last_name_ar' => 'required|string|max:100',
            'first_name_en' => 'required|string|max:100',
            'last_name_en' => 'required|string|max:100',
            'national_id' => 'required|digits:10|unique:applicants,national_id',
            'date_of_birth' => 'required|date|before:today|after:' . now()->subYears(60)->format('Y-m-d'),
            'gender' => 'required|in:male,female',
            'nationality' => 'required|string|max:100',
            'place_of_birth' => 'nullable|string|max:200',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            
            // Step 3: Academic Background
            'high_school_name' => 'required|string|max:200',
            'high_school_country' => 'required|string|max:100',
            'high_school_graduation_year' => 'required|integer|min:2000|max:' . date('Y'),
            'high_school_gpa' => 'required|numeric|min:0|max:100',
            'certificate_type' => 'required|in:scientific,literary,commercial,industrial',
            'high_school_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB
            'transcript' => 'required|file|mimes:pdf|max:5120',
            'previous_university' => 'nullable|string|max:200',
            'transfer_credits' => 'nullable|integer|min:0|max:120',
            
            // Step 4: Contact & Documents
            'email' => 'required|email|max:255|unique:applicants,email',
            'email_confirmation' => 'required|same:email',
            'mobile_phone' => 'required|regex:/^(05|5)[0-9]{8}$/|unique:applicants,phone', // Saudi format
            'alternative_phone' => 'nullable|regex:/^(05|5)[0-9]{8}$/',
            'current_address' => 'required|string|max:500',
            'permanent_address' => 'nullable|string|max:500',
            'same_address' => 'nullable|boolean',
            'emergency_contact_name' => 'required|string|max:100',
            'emergency_contact_relationship' => 'required|string|max:50',
            'emergency_contact_phone' => 'required|regex:/^(05|5)[0-9]{8}$/',
            'national_id_front' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'national_id_back' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'personal_photo' => 'required|image|max:2048',
            
            // Terms acceptance
            'terms_accepted' => 'required|accepted',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            // Program
            'program_id.required' => __('validation.program_required'),
            'program_id.exists' => __('validation.program_invalid'),
            
            // Personal Info
            'first_name_ar.required' => __('validation.first_name_ar_required'),
            'last_name_ar.required' => __('validation.last_name_ar_required'),
            'first_name_en.required' => __('validation.first_name_en_required'),
            'last_name_en.required' => __('validation.last_name_en_required'),
            'national_id.required' => __('validation.national_id_required'),
            'national_id.digits' => __('validation.national_id_digits'),
            'national_id.unique' => __('validation.national_id_exists'),
            'date_of_birth.required' => __('validation.dob_required'),
            'date_of_birth.before' => __('validation.dob_past'),
            'date_of_birth.after' => __('validation.dob_min_age'),
            'gender.required' => __('validation.gender_required'),
            'nationality.required' => __('validation.nationality_required'),
            
            // Academic
            'high_school_name.required' => __('validation.high_school_name_required'),
            'high_school_gpa.required' => __('validation.gpa_required'),
            'high_school_gpa.min' => __('validation.gpa_min'),
            'high_school_gpa.max' => __('validation.gpa_max'),
            'high_school_certificate.required' => __('validation.certificate_required'),
            'high_school_certificate.mimes' => __('validation.certificate_format'),
            'high_school_certificate.max' => __('validation.file_max_5mb'),
            'transcript.required' => __('validation.transcript_required'),
            'transcript.mimes' => __('validation.transcript_pdf'),
            'transcript.max' => __('validation.file_max_5mb'),
            
            // Contact
            'email.required' => __('validation.email_required'),
            'email.email' => __('validation.email_format'),
            'email.unique' => __('validation.email_exists'),
            'email_confirmation.same' => __('validation.email_confirmation'),
            'mobile_phone.required' => __('validation.phone_required'),
            'mobile_phone.regex' => __('validation.phone_format'),
            'mobile_phone.unique' => __('validation.phone_exists'),
            'current_address.required' => __('validation.address_required'),
            'emergency_contact_name.required' => __('validation.emergency_name_required'),
            'emergency_contact_phone.required' => __('validation.emergency_phone_required'),
            
            // Documents
            'national_id_front.required' => __('validation.national_id_front_required'),
            'national_id_front.mimes' => __('validation.document_format'),
            'national_id_back.required' => __('validation.national_id_back_required'),
            'personal_photo.required' => __('validation.photo_required'),
            'personal_photo.image' => __('validation.photo_format'),
            
            // Terms
            'terms_accepted.accepted' => __('validation.terms_required'),
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'program_id' => __('attributes.program'),
            'first_name_ar' => __('attributes.first_name_ar'),
            'last_name_ar' => __('attributes.last_name_ar'),
            'first_name_en' => __('attributes.first_name_en'),
            'last_name_en' => __('attributes.last_name_en'),
            'national_id' => __('attributes.national_id'),
            'date_of_birth' => __('attributes.date_of_birth'),
            'gender' => __('attributes.gender'),
            'nationality' => __('attributes.nationality'),
            'high_school_name' => __('attributes.high_school_name'),
            'high_school_gpa' => __('attributes.gpa'),
            'email' => __('attributes.email'),
            'mobile_phone' => __('attributes.mobile_phone'),
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // If same_address is checked, copy current_address to permanent_address
        if ($this->same_address) {
            $this->merge([
                'permanent_address' => $this->current_address,
            ]);
        }

        // Clean phone numbers (remove spaces and dashes)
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
    }
}
