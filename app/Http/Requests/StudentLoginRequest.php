<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validate student login form input
 * Accepts email or student_number as login identifier
 */
class StudentLoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow all guest users to attempt login
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'login' => [
                'required',
                'string',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
                'min:6',
            ],
            'remember' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'login.required' => __('auth.student.login_required'),
            'login.string' => __('auth.student.login_invalid'),
            'login.max' => __('auth.student.login_too_long'),
            'password.required' => __('auth.student.password_required'),
            'password.string' => __('auth.student.password_invalid'),
            'password.min' => __('auth.student.password_min'),
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'login' => __('auth.student.login_field'),
            'password' => __('auth.student.password_field'),
            'remember' => __('auth.student.remember_field'),
        ];
    }
}

