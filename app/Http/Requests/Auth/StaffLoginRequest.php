<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class StaffLoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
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
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => __('auth.staff.email_required'),
            'email.email' => __('auth.staff.email_invalid'),
            'password.required' => __('auth.staff.password_required'),
            'password.min' => __('auth.staff.password_min'),
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'email' => __('auth.staff.email_field'),
            'password' => __('auth.staff.password_field'),
        ];
    }

    /**
     * Handle a passed validation attempt.
     * Apply rate limiting after validation passes.
     */
    protected function passedValidation(): void
    {
        $this->ensureIsNotRateLimited();
    }

    /**
     * Ensure the login request is not rate limited.
     * Limits to 5 attempts per minute per IP address.
     *
     * @throws ValidationException
     */
    protected function ensureIsNotRateLimited(): void
    {
        $key = $this->throttleKey();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'email' => __('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }
        
        RateLimiter::hit($key, 60);
    }

    /**
     * Get the rate limiting throttle key for the request.
     *
     * @return string
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower($this->string('email')) . '|' . $this->ip()
        );
    }
}

