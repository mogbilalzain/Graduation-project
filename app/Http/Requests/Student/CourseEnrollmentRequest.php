<?php

namespace App\Http\Requests\Student;

use App\Models\CourseSection;
use App\Services\CourseRegistrationService;
use Illuminate\Foundation\Http\FormRequest;

class CourseEnrollmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('student');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'course_section_id' => [
                'required',
                'exists:course_sections,id',
                function ($attribute, $value, $fail) {
                    $this->validateEnrollment($value, $fail);
                },
            ],
        ];
    }

    /**
     * Validate enrollment eligibility
     */
    protected function validateEnrollment($sectionId, $fail): void
    {
        $student = auth()->user()->student;
        $section = CourseSection::find($sectionId);

        if (!$section) {
            $fail(__('validation.course_section_not_found'));
            return;
        }

        // Check if course is open for registration
        if ($section->status !== 'open') {
            $fail(__('validation.course_section_closed'));
            return;
        }

        // Check registration window
        $term = $section->term;
        if (!$term || !$term->isRegistrationOpen()) {
            $fail(__('validation.registration_window_closed'));
            return;
        }

        // Check if already enrolled
        $existingEnrollment = $student->enrollments()
            ->where('course_section_id', $sectionId)
            ->whereIn('status', ['registered', 'completed'])
            ->exists();

        if ($existingEnrollment) {
            $fail(__('validation.already_enrolled'));
            return;
        }

        // Check if already passed this course
        $passed = $student->completedEnrollments()
            ->whereHas('courseSection', function ($query) use ($section) {
                $query->where('course_id', $section->course_id);
            })
            ->where('grade_points', '>=', 1.0)
            ->exists();

        if ($passed) {
            $fail(__('validation.course_already_passed'));
            return;
        }

        // Use CourseRegistrationService for complex validation
        $registrationService = new CourseRegistrationService();
        
        // Check prerequisites
        if (!$registrationService->checkPrerequisites($student->id, $section->course_id)) {
            $fail(__('validation.prerequisites_not_met'));
            return;
        }

        // Check time conflicts
        if ($registrationService->checkTimeConflict($student->id, $sectionId)) {
            $fail(__('validation.time_conflict'));
            return;
        }

        // Check credit limit
        $currentCredits = $student->currentEnrollments()
            ->with('courseSection.course')
            ->get()
            ->sum(function ($enrollment) {
                return $enrollment->courseSection->course->credits;
            });

        $newCredits = $section->course->credits;
        $maxCredits = $student->getMaxAllowedCredits();

        if (($currentCredits + $newCredits) > $maxCredits) {
            $fail(__('validation.credit_limit_exceeded', [
                'current' => $currentCredits,
                'new' => $newCredits,
                'max' => $maxCredits,
            ]));
            return;
        }

        // Check capacity (if full, they can join waitlist separately)
        if ($section->current_enrollment >= $section->max_capacity) {
            $fail(__('validation.course_full'));
            return;
        }

        // Check academic standing
        if (!$student->canRegister()) {
            $fail(__('validation.academic_standing_issue'));
            return;
        }
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'course_section_id.required' => __('validation.course_section_required'),
            'course_section_id.exists' => __('validation.course_section_invalid'),
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'course_section_id' => __('attributes.course_section'),
        ];
    }
}
