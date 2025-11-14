<?php

namespace App\Http\Requests\Student;

use App\Services\GraduationService;
use Illuminate\Foundation\Http\FormRequest;

class GraduationApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if (!auth()->check() || !auth()->user()->hasRole('student')) {
        return false;
        }

        $student = auth()->user()->student;
        
        // Check if student is eligible for graduation
        $graduationService = new GraduationService(new \App\Services\DegreeAuditService());
        $eligibility = $graduationService->checkEligibility($student);
        
        return $eligibility['eligible'];
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Ceremony Preferences
            'ceremony_attendance' => 'required|in:yes,no,undecided',
            'number_of_guests' => 'required_if:ceremony_attendance,yes|integer|min:0|max:4',
            'cap_gown_size' => 'required_if:ceremony_attendance,yes|string|in:XS,S,M,L,XL,XXL,XXXL',
            'special_accommodations' => 'nullable|string|max:500',
            'photography_package' => 'nullable|boolean',
            
            // Post-Graduation Plans
            'employment_status' => 'required|in:employed,seeking,continuing_education,other',
            'company_name' => 'required_if:employment_status,employed|nullable|string|max:200',
            'position' => 'required_if:employment_status,employed|nullable|string|max:100',
            'employment_start_date' => 'nullable|date',
            'continuing_institution' => 'required_if:employment_status,continuing_education|nullable|string|max:200',
            'continuing_program' => 'required_if:employment_status,continuing_education|nullable|string|max:200',
            
            // Alumni Information
            'preferred_email' => 'nullable|email|max:255',
            'preferred_phone' => 'nullable|regex:/^(05|5)[0-9]{8}$/',
            'linkedin_profile' => 'nullable|url|max:255',
            'join_alumni_association' => 'nullable|boolean',
            'volunteer_mentorship' => 'nullable|boolean',
            
            // Exit Survey (required questions)
            'exit_survey.overall_satisfaction' => 'required|integer|min:1|max:5',
            'exit_survey.program_quality' => 'required|integer|min:1|max:5',
            'exit_survey.faculty_support' => 'required|integer|min:1|max:5',
            'exit_survey.facilities' => 'required|integer|min:1|max:5',
            'exit_survey.career_preparation' => 'required|integer|min:1|max:5',
            'exit_survey.would_recommend' => 'required|boolean',
            'exit_survey.comments' => 'nullable|string|max:1000',
            'exit_survey.suggestions' => 'nullable|string|max:1000',
            
            // Terms & Conditions
            'terms_accepted' => 'required|accepted',
            'data_accuracy_confirmed' => 'required|accepted',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'ceremony_attendance.required' => __('validation.ceremony_attendance_required'),
            'ceremony_attendance.in' => __('validation.ceremony_attendance_invalid'),
            
            'number_of_guests.required_if' => __('validation.guests_required_if_attending'),
            'number_of_guests.max' => __('validation.guests_max_4'),
            
            'cap_gown_size.required_if' => __('validation.cap_gown_required_if_attending'),
            'cap_gown_size.in' => __('validation.cap_gown_invalid'),
            
            'photography_package.boolean' => __('validation.photography_boolean'),
            
            'employment_status.required' => __('validation.employment_status_required'),
            'employment_status.in' => __('validation.employment_status_invalid'),
            
            'company_name.required_if' => __('validation.company_required_if_employed'),
            'position.required_if' => __('validation.position_required_if_employed'),
            
            'continuing_institution.required_if' => __('validation.institution_required_if_continuing'),
            'continuing_program.required_if' => __('validation.program_required_if_continuing'),
            
            'preferred_email.email' => __('validation.email_format'),
            'preferred_phone.regex' => __('validation.phone_format'),
            'linkedin_profile.url' => __('validation.url_format'),
            
            // Exit Survey
            'exit_survey.overall_satisfaction.required' => __('validation.survey_satisfaction_required'),
            'exit_survey.overall_satisfaction.min' => __('validation.survey_rating_range'),
            'exit_survey.overall_satisfaction.max' => __('validation.survey_rating_range'),
            
            'exit_survey.program_quality.required' => __('validation.survey_program_quality_required'),
            'exit_survey.faculty_support.required' => __('validation.survey_faculty_support_required'),
            'exit_survey.facilities.required' => __('validation.survey_facilities_required'),
            'exit_survey.career_preparation.required' => __('validation.survey_career_prep_required'),
            'exit_survey.would_recommend.required' => __('validation.survey_recommend_required'),
            
            'terms_accepted.accepted' => __('validation.terms_must_be_accepted'),
            'data_accuracy_confirmed.accepted' => __('validation.data_accuracy_must_be_confirmed'),
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'ceremony_attendance' => __('attributes.ceremony_attendance'),
            'number_of_guests' => __('attributes.number_of_guests'),
            'cap_gown_size' => __('attributes.cap_gown_size'),
            'special_accommodations' => __('attributes.special_accommodations'),
            'photography_package' => __('attributes.photography_package'),
            'employment_status' => __('attributes.employment_status'),
            'company_name' => __('attributes.company_name'),
            'position' => __('attributes.position'),
            'employment_start_date' => __('attributes.employment_start_date'),
            'continuing_institution' => __('attributes.continuing_institution'),
            'continuing_program' => __('attributes.continuing_program'),
            'preferred_email' => __('attributes.preferred_email'),
            'preferred_phone' => __('attributes.preferred_phone'),
            'linkedin_profile' => __('attributes.linkedin_profile'),
            'join_alumni_association' => __('attributes.join_alumni'),
            'volunteer_mentorship' => __('attributes.volunteer_mentorship'),
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Clean phone number
        if ($this->preferred_phone) {
            $this->merge([
                'preferred_phone' => preg_replace('/[^0-9]/', '', $this->preferred_phone),
            ]);
        }

        // Ensure booleans
        $this->merge([
            'photography_package' => $this->boolean('photography_package'),
            'join_alumni_association' => $this->boolean('join_alumni_association'),
            'volunteer_mentorship' => $this->boolean('volunteer_mentorship'),
            'terms_accepted' => $this->boolean('terms_accepted'),
            'data_accuracy_confirmed' => $this->boolean('data_accuracy_confirmed'),
        ]);

        // Ensure exit_survey is array
        if (!$this->has('exit_survey')) {
            $this->merge([
                'exit_survey' => [],
            ]);
        }
    }

    /**
     * Get the error messages for the defined validation rules (customized for authorization)
     */
    protected function failedAuthorization()
    {
        $student = auth()->user()->student;
        $graduationService = new GraduationService(new \App\Services\DegreeAuditService());
        $eligibility = $graduationService->checkEligibility($student);

        $message = __('validation.not_eligible_for_graduation') . "\n\n";
        $message .= __('validation.missing_requirements') . ":\n";

        foreach ($eligibility['requirements'] as $key => $requirement) {
            if (!$requirement['met']) {
                $message .= "• " . __('validation.requirement_' . $key) . "\n";
            }
        }

        throw new \Illuminate\Auth\Access\AuthorizationException($message);
    }
}
